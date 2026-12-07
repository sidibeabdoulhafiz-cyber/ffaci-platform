<?php

namespace App\Models\Concerns;

use App\Models\Activite;
use Illuminate\Database\Eloquent\Model;

/**
 * Records creations, changes and deletions in the dashboard activity feed.
 * Models may define $libelleJournal (e.g. 'Participant') and
 * libelleJournal() for the item's name.
 */
trait Journalise
{
    /** Changes to these columns alone are not worth a line in the feed. */
    protected static array $champsIgnoresJournal = ['updated_at', 'vues', 'lu_at', 'recu_envoye_at', 'ordre'];

    public static function bootJournalise(): void
    {
        static::created(fn (Model $m) => $m->journaliser('ajout'));
        static::updated(function (Model $m) {
            if (array_diff(array_keys($m->getChanges()), static::$champsIgnoresJournal)) {
                $m->journaliser('modification');
            }
        });
        static::deleted(fn (Model $m) => $m->journaliser('suppression'));
    }

    protected function journaliser(string $action): void
    {
        try {
            Activite::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'sujet_type' => static::class,
                'sujet_id' => $this->getKey(),
                'libelle' => (property_exists($this, 'libelleJournal') ? $this->libelleJournal : class_basename($this))
                    .' « '.mb_strimwidth((string) $this->libelleJournal(), 0, 80, '…').' »',
            ]);
        } catch (\Throwable) {
            // Never block the real action because of the feed.
        }
    }

    public function libelleJournal(): string
    {
        return (string) ($this->titre ?? $this->nom ?? $this->getKey());
    }
}
