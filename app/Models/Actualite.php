<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use App\Models\Concerns\SlugAutomatique;
use App\Enums\StatutActualite;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Actualite extends Model
{
    use Journalise, SlugAutomatique;

    protected string $sourceSlug = 'titre';

    protected string $libelleJournal = 'Actualité';

    protected $fillable = [
        'user_id', 'titre', 'slug', 'image',
        'resume', 'contenu', 'statut', 'published_at',
        'meta_titre', 'meta_description', 'a_la_une', 'dans_carrousel',
    ];

    protected $casts = [
        'statut' => StatutActualite::class,
        'published_at' => 'datetime',
        'vues' => 'integer',
        'a_la_une' => 'boolean',
        'dans_carrousel' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Actualite $actualite) {
            $actualite->user_id ??= auth()->id();
        });

        // Only one featured article at a time: featuring one unfeatures the others.
        static::saved(function (Actualite $actualite) {
            if ($actualite->a_la_une && ($actualite->wasChanged('a_la_une') || $actualite->wasRecentlyCreated)) {
                static::whereKeyNot($actualite->id)->where('a_la_une', true)->update(['a_la_une' => false]);
            }
        });
    }

    /** Featured article first, then the most recent. */
    public function scopeParImportance(Builder $query): Builder
    {
        return $query->orderByDesc('a_la_une')->latest('published_at');
    }

    /** Below this, the public page does not show the view count (a low number reads badly). */
    public const VUES_MIN_AFFICHEES = 20;

    /** Reading time in minutes, at about 200 words per minute. */
    public function tempsLecture(): int
    {
        $mots = count(preg_split('/\s+/u', trim(strip_tags((string) $this->contenu)), -1, PREG_SPLIT_NO_EMPTY));

        return max(1, (int) round($mots / 200));
    }

    /** Edited noticeably after publication (more than an hour later). */
    public function estMiseAJour(): bool
    {
        return $this->published_at && $this->updated_at
            && $this->updated_at->gt($this->published_at->copy()->addHour());
    }

    /**
     * Count one view per visitor session; crawlers are ignored. Uses the query
     * builder so updated_at is left alone: one small UPDATE, no slowdown.
     */
    public function compterVue(): void
    {
        $agent = (string) request()->userAgent();
        if ($agent === '' || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|preview|lighthouse/i', $agent)) {
            return;
        }

        $cle = 'actualite_vue_'.$this->id;
        if (session()->has($cle)) {
            return;
        }
        session()->put($cle, true);

        \Illuminate\Support\Facades\DB::table($this->getTable())->where('id', $this->id)->increment('vues');
        $this->vues = (int) $this->vues + 1;
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Only articles that are published and whose publication date has passed.
     */
    public function scopePubliees(Builder $query): Builder
    {
        return $query->where('statut', StatutActualite::Publie)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
