<?php

namespace App\Services;

use App\Mail\RecuInscriptionMail;
use App\Models\Envoi;
use App\Models\EnvoiDestinataire;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends registration receipts and records, for every participant and channel,
 * what happened: sent, failed, or no channel available. The admin follow-up
 * page drives the sending a few messages at a time, so it works on hosting
 * without a background worker; the scheduler finishes it if a cron exists.
 */
class EnvoiRecus
{
    public function __construct(private WhatsAppService $whatsapp) {}

    /** E-mail really leaves the server (not only written to the log). */
    public static function emailConfigure(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }

    public function whatsappConfigure(): bool
    {
        return $this->whatsapp->modeleDisponible('recu');
    }

    /** How many people each channel would reach, for the preview. */
    public function repartition(Builder $participants): array
    {
        $avecEmail = (clone $participants)->whereNotNull('email')->where('email', '!=', '')->count();
        $total = (clone $participants)->count();
        $whatsapp = $this->whatsappConfigure() ? (clone $participants)->whereNotNull('whatsapp')->count() : 0;
        $aucun = $this->whatsappConfigure()
            ? (clone $participants)->where(fn ($q) => $q->whereNull('email')->orWhere('email', ''))->whereNull('whatsapp')->count()
            : $total - $avecEmail;

        return ['total' => $total, 'email' => $avecEmail, 'whatsapp' => $whatsapp, 'aucun' => $aucun];
    }

    /** Creates the campaign and one line per participant and channel. */
    public function creer(string $libelle, Builder $participants, ?int $editionId = null): Envoi
    {
        $envoi = Envoi::create([
            'libelle' => $libelle,
            'edition_id' => $editionId,
            'user_id' => auth()->id(),
        ]);

        $total = 0;
        (clone $participants)->with('pays')->chunkById(200, function ($lot) use ($envoi, &$total) {
            foreach ($lot as $p) {
                foreach ($this->lignesPour($p) as $ligne) {
                    $envoi->destinataires()->create($ligne);
                }
                $total++;
            }
        });

        $envoi->update(['total' => $total]);

        return $envoi;
    }

    /** Sends one participant's receipt right away (after registration). */
    public function envoyerMaintenant(Participant $participant): void
    {
        foreach ($this->lignesPour($participant->loadMissing('pays')) as $ligne) {
            $this->envoyer(EnvoiDestinataire::create($ligne));
        }
    }

    /**
     * Sends up to $max waiting messages of the campaign. Returns how many were handled.
     */
    public function avancer(Envoi $envoi, int $max = 5): int
    {
        // A message stuck "in progress" (closed tab, timeout) goes back to the queue.
        $envoi->destinataires()->where('statut', EnvoiDestinataire::EN_COURS)
            ->where('updated_at', '<', now()->subMinutes(5))
            ->update(['statut' => EnvoiDestinataire::EN_ATTENTE]);

        $traites = 0;
        $ids = $envoi->destinataires()->where('statut', EnvoiDestinataire::EN_ATTENTE)->orderBy('id')->limit($max)->pluck('id');

        foreach ($ids as $id) {
            // Claim the line so two open pages never send the same message twice.
            $pris = EnvoiDestinataire::whereKey($id)->where('statut', EnvoiDestinataire::EN_ATTENTE)
                ->update(['statut' => EnvoiDestinataire::EN_COURS, 'updated_at' => now()]);
            if ($pris) {
                $this->envoyer(EnvoiDestinataire::find($id));
                $traites++;
            }
        }

        if (! $envoi->termine_at && ! $envoi->destinataires()->whereIn('statut', [EnvoiDestinataire::EN_ATTENTE, EnvoiDestinataire::EN_COURS])->exists()) {
            $envoi->update(['termine_at' => now()]);
        }

        return $traites;
    }

    /** @return array<int, array<string, mixed>> */
    private function lignesPour(Participant $p): array
    {
        $base = ['participant_id' => $p->id, 'statut' => EnvoiDestinataire::EN_ATTENTE];
        $lignes = [];

        if ($p->email && filter_var($p->email, FILTER_VALIDATE_EMAIL)) {
            $lignes[] = ['canal' => 'email', 'adresse' => $p->email] + $base;
        }

        $numero = WhatsAppService::numeroParticipant($p);
        if ($numero && $this->whatsappConfigure()) {
            $lignes[] = ['canal' => 'whatsapp', 'adresse' => $numero] + $base;
        }

        if (! $lignes) {
            $lignes[] = [
                'canal' => 'aucun',
                'statut' => EnvoiDestinataire::IMPOSSIBLE,
                'erreur' => $numero ? 'Pas d\'e-mail, et WhatsApp n\'est pas encore connecté' : 'Ni e-mail ni numéro WhatsApp',
            ] + $base;
        }

        return $lignes;
    }

    private function envoyer(EnvoiDestinataire $ligne): void
    {
        $p = $ligne->participant?->loadMissing(['edition', 'parcours', 'pays']);

        if (! $p || $ligne->statut === EnvoiDestinataire::IMPOSSIBLE) {
            if (! $p) {
                $ligne->forceFill(['statut' => EnvoiDestinataire::ECHEC, 'erreur' => 'Participant supprimé'])->save();
            }

            return;
        }

        try {
            if ($ligne->canal === 'email') {
                if (! self::emailConfigure()) {
                    throw new \RuntimeException('L\'envoi d\'e-mails n\'est pas configuré sur le site');
                }
                $message = Mail::to($ligne->adresse)->sendNow(new RecuInscriptionMail($p, $ligne->id));
                $ligne->message_id = $message?->getMessageId();
            } else {
                $ok = $this->whatsapp->envoyerModele($ligne->adresse, 'recu', [
                    $p->prenom, $p->numero_inscription, $p->parcours?->nom ?? '', $p->urlRecu(),
                ]);
                if (! $ok) {
                    throw new \RuntimeException('WhatsApp a refusé le message');
                }
            }

            $ligne->forceFill(['statut' => EnvoiDestinataire::ENVOYE, 'erreur' => null, 'envoye_at' => now()])->save();
            $p->forceFill(['recu_envoye_at' => now()])->saveQuietly();
        } catch (Throwable $e) {
            report($e);
            $ligne->forceFill(['statut' => EnvoiDestinataire::ECHEC, 'erreur' => mb_strimwidth($e->getMessage(), 0, 250)])->save();
        }
    }
}
