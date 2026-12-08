<?php

namespace App\Filament\Pages;

use App\Models\ParametreSite;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

use BackedEnum;

class ParametresSite extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Paramètres du site';
    protected static ?string $title = 'Paramètres du site';
    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';
    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.parametres-site';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(ParametreSite::current()->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identité')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nom_plateforme')
                            ->label('Nom de la plateforme')
                            ->required(),
                        Textarea::make('description')
                            ->label('Description, histoire et mission du COFFACI')
                            ->helperText('Aussi utilisée comme résumé dans Google quand une page n\'en a pas.')
                            ->rows(6)
                            ->columnSpanFull(),
                        FileUpload::make('logo')->image()->disk('public')->directory('site')->imageEditor()->imageEditorAspectRatios([null, '1:1']),
                        FileUpload::make('favicon')->label('Icône d\'onglet')->image()->disk('public')->directory('site')->imageEditor()->imageEditorAspectRatios(['1:1']),
                        FileUpload::make('image_couverture')
                            ->label('Image de couverture COFFACI')
                            ->helperText('Utilisée aussi pour les partages sur les réseaux sociaux. Format paysage conseillé.')
                            ->image()->disk('public')->directory('site')->imageEditor()->imageEditorAspectRatios(['16:9', '1.91:1', null])
                            ->columnSpanFull(),
                    ]),
                Section::make('Contact')
                    ->columns(2)
                    ->schema([
                        TextInput::make('telephone_contact')->label('Téléphone')->tel(),
                        TextInput::make('whatsapp_contact')->label('WhatsApp')->tel(),
                        TextInput::make('email_contact')->label('E-mail de contact')->email(),
                        TextInput::make('adresse_postale')->label('Adresse postale'),
                    ]),
                Section::make('Réseaux sociaux et groupe WhatsApp')
                    ->description('Seuls les liens remplis apparaissent en bas de chaque page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('whatsapp_groupe_url')->label('Lien du groupe WhatsApp d\'information')->url()->columnSpanFull(),
                        TextInput::make('facebook')->label('Facebook')->url(),
                        TextInput::make('instagram')->label('Instagram')->url(),
                        TextInput::make('youtube')->label('YouTube')->url(),
                        TextInput::make('tiktok')->label('TikTok')->url(),
                        TextInput::make('x_twitter')->label('X (Twitter)')->url(),
                        TextInput::make('linkedin')->label('LinkedIn')->url(),
                    ]),
                Section::make('Informations légales')
                    ->description('Affichées dans les mentions légales.')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('responsable_publication')->label('Responsable de la publication'),
                        Textarea::make('hebergeur')->label('Hébergeur du site (nom, adresse, téléphone)')->rows(3),
                    ]),
                Section::make('Google')
                    ->collapsed()
                    ->schema([
                        TextInput::make('google_site_verification')
                            ->label('Code de validation Google Search Console')
                            ->helperText('Dans Search Console, choisissez la méthode « Balise HTML » et collez uniquement la valeur de content="…".'),
                    ]),
            ])
            ->statePath('data')
            ;
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Enregistrer')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $parametre = ParametreSite::current();
        $parametre->fill($this->form->getState());
        $parametre->save();

        Notification::make()
            ->title('Paramètres enregistrés')
            ->success()
            ->send();
    }
}
