<?php

namespace App\Filament\Resources\Annonces;

use App\Filament\Resources\Annonces\Pages\CreateAnnonce;
use App\Filament\Resources\Annonces\Pages\EditAnnonce;
use App\Filament\Resources\Annonces\Pages\ListAnnonces;
use App\Mail\AnnonceMail;
use App\Models\Annonce;
use App\Services\WhatsAppService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class AnnonceResource extends Resource
{
    protected static ?string $model = Annonce::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|\UnitEnum|null $navigationGroup = 'Communication';

    protected static ?string $navigationLabel = 'Annonces aux participants';

    protected static ?string $modelLabel = 'annonce';

    protected static ?string $pluralModelLabel = 'Annonces aux participants';

    protected static ?int $navigationSort = 1;

    public const MESSAGE_PAR_DEFAUT = "Bonjour,\n\nLes inscriptions pour la prochaine édition des Foulées des Forces Armées de Côte d'Ivoire sont ouvertes !\n\nInscrivez-vous dès maintenant en ligne, c'est gratuit et rapide, et partagez l'information autour de vous.\n\nÀ très vite sur la ligne de départ.";

    public static function form(Schema $schema): Schema
    {
        $whatsappPret = app(WhatsAppService::class)->modeleDisponible('annonce');

        return $schema->components([
            Section::make('Message')
                ->columnSpanFull()
                ->schema([
                    TextInput::make('sujet')
                        ->label('Objet de l\'e-mail')
                        ->default('Les inscriptions aux Foulées des Forces Armées de Côte d\'Ivoire sont ouvertes !')
                        ->required()
                        ->maxLength(150),
                    Textarea::make('message')
                        ->label('Texte')
                        ->helperText('Un bouton « Je m\'inscris », le lien du groupe WhatsApp et un lien de désinscription sont ajoutés automatiquement.')
                        ->default(self::MESSAGE_PAR_DEFAUT)
                        ->rows(10)
                        ->required(),
                ]),
            Section::make('Destinataires')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    Toggle::make('cible_participants')
                        ->label('Anciens participants (toutes éditions)')
                        ->helperText('Sauf ceux qui ont refusé les annonces ou se sont désinscrits.')
                        ->default(true),
                    Toggle::make('cible_abonnes')
                        ->label('Abonnés aux annonces par e-mail')
                        ->default(true),
                    Toggle::make('envoyer_whatsapp')
                        ->label('Envoyer aussi par WhatsApp')
                        ->helperText($whatsappPret
                            ? 'Un message WhatsApp sera envoyé à chaque ancien participant.'
                            : 'Disponible une fois le compte WhatsApp Business du comité relié au site. En attendant, utilisez « Exporter les numéros WhatsApp ».')
                        ->disabled(! $whatsappPret)
                        ->default(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('sujet')->label('Objet')->limit(60)->wrap(),
                TextColumn::make('envoyee_at')->label('Envoyée le')->dateTime('d/m/Y H:i')->placeholder('Brouillon')->sortable(),
                TextColumn::make('nombre_destinataires')->label('E-mails')->placeholder('—'),
                TextColumn::make('nombre_whatsapp')->label('WhatsApp')->placeholder('—'),
            ])
            ->recordActions([
                Action::make('tester')
                    ->label('M\'envoyer un test')
                    ->icon('heroicon-o-beaker')
                    ->color('gray')
                    ->action(function (Annonce $record) {
                        Mail::to(auth()->user()->email)->send(new AnnonceMail($record, auth()->user()->email));
                        Notification::make()->title('Test envoyé à '.auth()->user()->email)->success()->send();
                    }),
                Action::make('envoyer')
                    ->label('Envoyer')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->visible(fn (Annonce $record) => $record->envoyee_at === null)
                    ->requiresConfirmation()
                    ->modalHeading('Envoyer cette annonce ?')
                    ->modalDescription(fn (Annonce $record) => sprintf(
                        'Elle partira vers %d adresse(s) e-mail%s. Cette action ne peut pas être annulée.',
                        $record->destinataires()->count(),
                        $record->envoyer_whatsapp && app(WhatsAppService::class)->modeleDisponible('annonce')
                            ? ' et '.$record->numerosWhatsApp()->count().' numéro(s) WhatsApp'
                            : ''
                    ))
                    ->modalSubmitActionLabel('Oui, envoyer')
                    ->action(function (Annonce $record) {
                        $res = $record->envoyer();
                        Notification::make()
                            ->title('Annonce en cours d\'envoi')
                            ->body("{$res['emails']} e-mail(s) et {$res['whatsapp']} message(s) WhatsApp programmés.")
                            ->success()->send();
                    }),
                EditAction::make()->visible(fn (Annonce $record) => $record->envoyee_at === null),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnonces::route('/'),
            'create' => CreateAnnonce::route('/create'),
            'edit' => EditAnnonce::route('/{record}/edit'),
        ];
    }
}
