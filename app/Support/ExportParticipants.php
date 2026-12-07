<?php

namespace App\Support;

use App\Models\Participant;
use Illuminate\Database\Eloquent\Builder;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Immediate participant export (Excel or CSV) with the columns the admin picks.
 */
class ExportParticipants
{
    /** key => [header, value] */
    public static function colonnes(): array
    {
        return [
            'numero_inscription' => ['N° inscription', fn (Participant $p) => $p->numero_inscription],
            'nom' => ['Nom', fn (Participant $p) => $p->nom],
            'prenom' => ['Prénom', fn (Participant $p) => $p->prenom],
            'whatsapp' => ['Téléphone (WhatsApp)', fn (Participant $p) => $p->whatsapp],
            'email' => ['E-mail', fn (Participant $p) => $p->email],
            'sexe' => ['Sexe', fn (Participant $p) => $p->sexe?->getLabel()],
            'date_naissance' => ['Date de naissance', fn (Participant $p) => $p->date_naissance?->format('d/m/Y')],
            'age' => ['Âge', fn (Participant $p) => $p->date_naissance?->age],
            'parcours' => ['Parcours', fn (Participant $p) => $p->parcours?->nom],
            'pays' => ['Pays', fn (Participant $p) => $p->pays?->nom],
            'numero_cni' => ['N° CNI', fn (Participant $p) => $p->numero_cni],
            'edition' => ['Édition', fn (Participant $p) => $p->edition?->annee],
            'accepte_communications' => ['Accepte les annonces', fn (Participant $p) => $p->accepte_communications === false ? 'Non' : 'Oui'],
            'recu_envoye_at' => ['Reçu envoyé le', fn (Participant $p) => $p->recu_envoye_at?->format('d/m/Y H:i')],
            'created_at' => ['Inscrit le', fn (Participant $p) => $p->created_at?->format('d/m/Y H:i')],
        ];
    }

    /** Ready-made column sets offered in the export window. */
    public const MODELES = [
        'complet' => ['Liste complète', null],
        'noms' => ['Noms et prénoms', ['numero_inscription', 'nom', 'prenom', 'parcours']],
        'telephones' => ['Noms et téléphones', ['nom', 'prenom', 'whatsapp']],
        'emails' => ['Noms et e-mails', ['nom', 'prenom', 'email']],
        'languettes' => ['Retrait des languettes', ['numero_inscription', 'nom', 'prenom', 'sexe', 'parcours', 'whatsapp']],
    ];

    public static function colonnesDuModele(string $modele): array
    {
        return self::MODELES[$modele][1] ?? array_keys(self::colonnes());
    }

    public static function telecharger(Builder $requete, array $cles, string $format, string $nomFichier): StreamedResponse
    {
        $definitions = array_intersect_key(self::colonnes(), array_flip($cles));
        // Keep the order of the definitions, not of the clicks.
        $definitions = array_filter(self::colonnes(), fn ($k) => isset($definitions[$k]), ARRAY_FILTER_USE_KEY);
        $extension = $format === 'csv' ? 'csv' : 'xlsx';

        return response()->streamDownload(function () use ($requete, $definitions, $format) {
            $writer = $format === 'csv' ? new CsvWriter : new XlsxWriter;
            $writer->openToFile('php://output');
            $writer->addRow(Row::fromValues(
                array_column($definitions, 0),
                $format === 'csv' ? null : (new Style)->setFontBold()->setFontColor('FFFFFF')->setBackgroundColor('4B2E83')
            ));

            $requete->with(['parcours', 'pays', 'edition'])->orderBy('nom')->orderBy('prenom')
                ->chunk(500, function ($participants) use ($writer, $definitions) {
                    foreach ($participants as $p) {
                        $writer->addRow(Row::fromValues(array_map(fn ($d) => $d[1]($p), array_values($definitions))));
                    }
                });

            $writer->close();
        }, $nomFichier.'.'.$extension, [
            'Content-Type' => $extension === 'csv' ? 'text/csv; charset=UTF-8' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
