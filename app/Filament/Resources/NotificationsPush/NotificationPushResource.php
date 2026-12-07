<?php

namespace App\Filament\Resources\NotificationsPush;

use App\Filament\Resources\NotificationsPush\Pages\ManageNotificationsPush;
use App\Jobs\EnvoyerNotificationPush;
use App\Models\AbonnementPush;
use App\Models\NotificationPush;
use App\Services\NotificationsNavigateur;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Short messages that appear on the phones of visitors who accepted notifications. */
class NotificationPushResource extends Resource
{
    protected static ?string $model = NotificationPush::class;

    protected static ?string $slug = 'notifications';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static string|\UnitEnum|null $navigationGroup = 'Communication';

    protected static ?string $navigationLabel = 'Notifications';

    protected static ?string $modelLabel = 'notification';

    protected static ?string $pluralModelLabel = 'Notifications aux visiteurs';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) AbonnementPush::count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Appareils abonnés';
    }

    /** Pages of the site the notification can open. */
    private static function liens(): array
    {
        $liens = [
            url('/') => 'Accueil',
            route('inscription') => 'Inscription',
            route('programme') => 'Programme',
            route('actualites') => 'Actualités',
            route('galerie') => 'Galerie',
        ];
        foreach (\App\Models\Actualite::query()->latest('id')->take(10)->get() as $a) {
            $liens[route('actualites.show', $a->slug)] = 'Article : '.$a->titre;
        }

        return $liens;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('titre')->label('Titre')->required()->maxLength(60)
                ->placeholder('Les inscriptions sont ouvertes !')
                ->helperText('Court : il s\'affiche en gras sur le téléphone.'),
            Textarea::make('message')->label('Message')->required()->maxLength(160)->rows(3)
                ->placeholder('Inscrivez-vous en moins d\'une minute pour la prochaine édition.'),
            Select::make('lien')->label('Page ouverte au toucher')->options(fn () => self::liens())
                ->default(url('/'))->searchable()->native(false),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Aucune notification')
            ->emptyStateDescription('Écrivez un message court, puis envoyez-le : il arrive sur les appareils abonnés.')
            ->columns([
                TextColumn::make('titre')->label('Titre')->weight('bold')
                    ->description(fn (NotificationPush $n) => $n->message)->wrap(),
                TextColumn::make('envoyee_at')->label('Envoyée')->since()->placeholder('Brouillon')
                    ->tooltip(fn (NotificationPush $n) => $n->envoyee_at?->format('d/m/Y H:i')),
                TextColumn::make('nb_recus')->label('Reçue par')
                    ->formatStateUsing(fn ($state, NotificationPush $n) => $n->envoyee_at ? $state.' appareil(s)' : '—'),
            ])
            ->recordActions([
                Action::make('envoyer')
                    ->label(fn (NotificationPush $n) => $n->envoyee_at ? 'Renvoyer' : 'Envoyer')
                    ->icon(Heroicon::OutlinedPaperAirplane)->color('primary')->button()
                    ->requiresConfirmation()
                    ->modalHeading(fn (NotificationPush $n) => 'Envoyer « '.$n->titre.' » ?')
                    ->modalDescription(fn () => AbonnementPush::count().' appareil(s) la recevront.')
                    ->action(function (NotificationPush $n) {
                        if (! NotificationsNavigateur::estConfigure()) {
                            Notification::make()->danger()->title('Notifications non configurées')
                                ->body('Les clés de notification manquent dans la configuration du serveur.')->send();

                            return;
                        }
                        EnvoyerNotificationPush::dispatch($n);
                        Notification::make()->success()->title('Envoi en cours')
                            ->body('La notification part dans la minute.')->send();
                    }),
                EditAction::make()->hidden(fn (NotificationPush $n) => (bool) $n->envoyee_at),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageNotificationsPush::route('/')];
    }
}
