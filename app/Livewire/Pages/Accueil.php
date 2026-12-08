<?php

namespace App\Livewire\Pages;

use App\Models\Actualite;
use App\Models\Diapositive;
use App\Models\Edition;
use App\Models\ParametreSite;
use App\Models\Partenaire;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Accueil extends Component
{
    public function getEditionProperty(): ?Edition
    {
        return Edition::courante();
    }

    /** An edition is set as current and its race day is not over yet. */
    public function getEvenementEnCoursProperty(): bool
    {
        return $this->edition && ! $this->edition->estTerminee();
    }

    public function getInscriptionsOuvertesProperty(): bool
    {
        return (bool) $this->edition?->inscriptionsSontOuvertes();
    }

    public function getDiapositivesProperty()
    {
        // Admin slides, then the articles marked "Dans le carrousel".
        $articles = Actualite::publiees()->where('dans_carrousel', true)->latest('published_at')->take(5)->get()
            ->map(fn (Actualite $a) => new Diapositive([
                'image' => $a->image,
                'titre' => $a->titre,
                'sous_titre' => \Illuminate\Support\Str::limit((string) $a->resume, 140),
                'bouton_libelle' => 'Lire l’article',
                'bouton_lien' => route('actualites.show', $a->slug),
            ]));

        return Diapositive::pourAccueil($this->evenementEnCours)->concat($articles)->filter(fn ($d) => $d->image)->values();
    }

    public function getParcoursProperty()
    {
        return $this->edition
            ? $this->edition->parcours()->where('actif', true)->orderBy('ordre')->get()
            : collect();
    }

    public function getPartenairesProperty()
    {
        if (! $this->edition) {
            return collect();
        }

        return Partenaire::where('edition_id', $this->edition->id)
            ->where('actif', true)
            ->orderBy('ordre_affichage')
            ->get();
    }

    public function getParametreProperty(): ParametreSite
    {
        return ParametreSite::current();
    }

    public function getActualitesPharesProperty()
    {
        return Actualite::publiees()
            ->parImportance()
            ->take(3)
            ->get();
    }

    /** Built from the edition's own data: name, date, place and course distances. */
    private function descriptionEdition(): string
    {
        $e = $this->edition;
        $phrase = trim(($e->nom ? $e->nom.' édition des ' : '').Seo::SOUS_TITRE)
            .($e->date_debut ? ', le '.$e->date_debut->translatedFormat('j F Y') : '')
            .($e->lieu ? ' à '.$e->lieu : '').'.';

        $distances = $this->parcours->map(fn ($p) => $p->distanceAffichee())->filter()->values()->all();
        if ($distances) {
            $liste = count($distances) > 1
                ? implode(', ', array_slice($distances, 0, -1)).' et '.end($distances)
                : $distances[0];
            $phrase .= ' Parcours de '.$liste.'.';
        }

        return $phrase.($this->inscriptionsOuvertes ? ' Inscriptions ouvertes en ligne.' : '');
    }

    public function render()
    {
        $seo = Seo::page('accueil', Seo::SOUS_TITRE.' | '.$this->parametre->nom_plateforme);
        $seo->titreComplet = true;

        if ($this->edition) {
            $seo->schemas[] = Seo::evenement($this->edition, $this->parametre);
            $seo->description ??= $this->descriptionEdition();
        } else {
            $seo->description ??= "Le COFFACI organise les Foulées des Forces Armées de Côte d'Ivoire, une course et une marche qui mettent le sport au service du lien Armée-Nation.";
        }

        return view('livewire.pages.accueil')->layoutData(['seo' => $seo]);
    }
}
