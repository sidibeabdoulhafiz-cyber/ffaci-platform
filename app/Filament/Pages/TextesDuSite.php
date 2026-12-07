<?php

namespace App\Filament\Pages;

use App\Models\Contenu;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/**
 * Every public text and image of the fixed pages, editable in one place.
 * Fields are generated from config/contenus.php.
 */
class TextesDuSite extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?string $navigationLabel = 'Textes du site';

    protected static ?string $title = 'Textes et images du site';

    protected static string|\UnitEnum|null $navigationGroup = 'Contenu du site';

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'textes-du-site';

    protected string $view = 'filament.pages.parametres-site';

    public ?array $data = [];

    /** Page opened first, e.g. ?ecran=accueil from the "Modifier cette page" button. */
    #[Url]
    public ?string $ecran = null;

    private static function champ(string $cle): string
    {
        return str_replace('.', '__', $cle);
    }

    public function mount(): void
    {
        $etat = [];
        foreach (Contenu::definitions() as $cle => [$type]) {
            $valeur = Contenu::valeur($cle);
            $etat[self::champ($cle)] = match ($type) {
                'liste' => array_map(fn ($v) => ['texte' => $v], (array) $valeur),
                default => $valeur,
            };
        }

        $this->form->fill($etat);
    }

    public function form(Schema $schema): Schema
    {
        $onglets = [];
        foreach (config('contenus') as $page) {
            $sections = [];
            foreach ($page['sections'] as $titre => $champs) {
                $sections[] = Section::make($titre)
                    ->collapsible()
                    ->schema(array_map(
                        fn ($cle) => $this->composant($cle, $champs[$cle]),
                        array_keys($champs)
                    ));
            }
            $onglets[] = Tab::make($page['libelle'])->schema($sections);
        }
        $actif = array_search($this->ecran, array_keys(config('contenus')), true);

        return $schema
            ->components([
                Tabs::make('pages')->tabs($onglets)
                    ->activeTab($actif === false ? 1 : $actif + 1)
                    ->persistTabInQueryString(),
            ])
            ->statePath('data');
    }

    private function composant(string $cle, array $definition)
    {
        [$type, $libelle] = $definition;
        $nom = self::champ($cle);

        return match ($type) {
            'oui_non' => Toggle::make($nom)->label($libelle),
            'texte' => TextInput::make($nom)->label($libelle)->maxLength(300),
            'texte_long' => Textarea::make($nom)->label($libelle)->rows(5)
                ->helperText('Laissez une ligne vide pour commencer un nouveau paragraphe.'),
            'image' => FileUpload::make($nom)->label($libelle)->image()->disk('public')->directory('site')->imageEditor(),
            'images' => FileUpload::make($nom)->label($libelle)->image()->multiple()->reorderable()->appendFiles()
                ->panelLayout('grid')->maxFiles(15)->maxSize(8192)->imageEditor()
                ->disk('public')->directory('site/photos'),
            'liste' => Repeater::make($nom)->label($libelle)
                ->schema([TextInput::make('texte')->hiddenLabel()->required()])
                ->addActionLabel('Ajouter')->reorderable()->defaultItems(0),
            'chiffres' => Repeater::make($nom)->label($libelle)
                ->schema([
                    TextInput::make('valeur')->label('Chiffre')->required()->maxLength(20),
                    TextInput::make('libelle')->label('Légende')->required()->maxLength(60),
                ])
                ->columns(2)->addActionLabel('Ajouter un chiffre')->reorderable()->defaultItems(0),
            'cartes' => Repeater::make($nom)->label($libelle)
                ->schema([
                    TextInput::make('titre')->label('Titre')->required()->maxLength(120),
                    Textarea::make('texte')->label('Texte')->rows(2)->maxLength(400),
                ])
                ->addActionLabel('Ajouter')->reorderable()->defaultItems(0)
                ->itemLabel(fn (array $state) => $state['titre'] ?? null)->collapsible(),
        };
    }

    public function save(): void
    {
        $etat = $this->form->getState();

        foreach (Contenu::definitions() as $cle => [$type, , $defaut]) {
            $valeur = $etat[self::champ($cle)] ?? null;

            $valeur = match ($type) {
                'liste' => array_values(array_filter(array_map(fn ($l) => trim($l['texte'] ?? ''), (array) $valeur))),
                'chiffres', 'cartes', 'images' => array_values(array_filter((array) $valeur)),
                'oui_non' => (bool) $valeur,
                default => is_string($valeur) ? trim($valeur) : $valeur,
            };

            // Unchanged or emptied: fall back to the default text.
            if (blank($valeur) || $valeur == $defaut) {
                Contenu::where('cle', $cle)->delete();
            } else {
                Contenu::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
            }
        }

        Notification::make()->title('Textes enregistrés')->success()->send();
    }
}
