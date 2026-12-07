<?php

namespace App\Filament\Resources\MessagesContact;

use App\Filament\Resources\MessagesContact\Pages\ManageMessagesContact;
use App\Mail\ReponseContactMail;
use App\Models\MessageContact;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;

class MessageContactResource extends Resource
{
    protected static ?string $model = MessageContact::class;

    protected static ?string $slug = 'messages';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|\UnitEnum|null $navigationGroup = 'Communication';

    protected static ?string $navigationLabel = 'Messages reçus';

    protected static ?string $modelLabel = 'message';

    protected static ?string $pluralModelLabel = 'Messages reçus';

    protected static ?int $navigationSort = 0;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $n = MessageContact::nonLus()->count();

        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Messages non lus';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextEntry::make('sujet')->label('Sujet')->badge(),
                TextEntry::make('created_at')->label('Reçu le')->dateTime('d/m/Y à H:i'),
                TextEntry::make('nom')->label('Nom'),
                TextEntry::make('email')->label('E-mail')->copyable()
                    ->url(fn (MessageContact $r) => 'mailto:'.$r->email),
                TextEntry::make('telephone')->label('Téléphone')->placeholder('Non indiqué')->copyable()
                    ->url(fn (MessageContact $r) => $r->telephone ? 'tel:'.preg_replace('/[^0-9+]/', '', $r->telephone) : null),
                TextEntry::make('message')->label('Message')->columnSpanFull()
                    ->formatStateUsing(fn (string $state) => nl2br(e($state)))->html(),
            ]),
            Section::make('Réponse envoyée')
                ->visible(fn (MessageContact $r) => filled($r->reponse))
                ->schema([
                    TextEntry::make('repondu_at')->label('Le')->dateTime('d/m/Y à H:i'),
                    TextEntry::make('auteurReponse.name')->label('Par')->placeholder('—'),
                    TextEntry::make('reponse')->hiddenLabel()->columnSpanFull()
                        ->formatStateUsing(fn (?string $state) => nl2br(e((string) $state)))->html(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn (MessageContact $r) => $r->lu_at ? null : 'font-semibold')
            ->columns([
                IconColumn::make('lu_at')->label('')->width('1%')
                    ->state(fn (MessageContact $r) => (bool) $r->lu_at)
                    ->icon(fn (bool $state) => $state ? 'heroicon-o-envelope-open' : 'heroicon-s-envelope')
                    ->color(fn (bool $state) => $state ? 'gray' : 'primary')
                    ->tooltip(fn (bool $state) => $state ? 'Lu' : 'Non lu'),
                TextColumn::make('nom')->label('De')->searchable()
                    ->description(fn (MessageContact $r) => $r->email),
                TextColumn::make('sujet')->label('Sujet')->badge()->color('gray'),
                TextColumn::make('message')->label('Message')->limit(70)->wrap()->searchable()
                    ->visibleFrom('md'),
                TextColumn::make('repondu_at')->label('Réponse')
                    ->state(fn (MessageContact $r) => $r->repondu_at ? 'Répondu' : 'À traiter')
                    ->badge()->color(fn (string $state) => $state === 'Répondu' ? 'success' : 'warning'),
                TextColumn::make('created_at')->label('Reçu')->since()->sortable()
                    ->tooltip(fn (MessageContact $r) => $r->created_at->format('d/m/Y H:i')),
            ])
            ->filters([
                TernaryFilter::make('lu')->label('Lecture')
                    ->trueLabel('Lus')->falseLabel('Non lus')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNotNull('lu_at'),
                        false: fn (Builder $q) => $q->whereNull('lu_at'),
                    ),
                TernaryFilter::make('repondu')->label('Réponse')
                    ->trueLabel('Répondus')->falseLabel('À traiter')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNotNull('repondu_at'),
                        false: fn (Builder $q) => $q->whereNull('repondu_at'),
                    ),
                SelectFilter::make('sujet')->label('Sujet')
                    ->options(fn () => MessageContact::query()->whereNotNull('sujet')->distinct()->orderBy('sujet')->pluck('sujet', 'sujet')),
            ])
            ->recordActions([
                ViewAction::make()->label('Lire')
                    ->mountUsing(fn (MessageContact $record) => $record->marquerLu()),
                self::actionRepondre(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    \Filament\Actions\BulkAction::make('marquerLus')->label('Marquer comme lus')
                        ->icon('heroicon-o-envelope-open')
                        ->action(fn ($records) => $records->each->marquerLu())
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Aucun message')
            ->emptyStateDescription('Les messages envoyés depuis la page Contact apparaîtront ici.');
    }

    public static function actionRepondre(): Action
    {
        return Action::make('repondre')
            ->label('Répondre')
            ->icon('heroicon-o-paper-airplane')
            ->color('primary')
            ->modalHeading(fn (MessageContact $r) => 'Répondre à '.$r->nom)
            ->modalDescription(fn (MessageContact $r) => '« '.\Illuminate\Support\Str::limit($r->message, 300).' »')
            ->modalSubmitActionLabel('Envoyer la réponse')
            ->schema([
                Textarea::make('reponse')->label('Votre réponse')->required()->rows(8)
                    ->helperText(fn (MessageContact $r) => 'Envoyée par e-mail à '.$r->email.'. Le message d\'origine est rappelé en dessous.'),
            ])
            ->action(function (MessageContact $record, array $data) {
                $record->forceFill([
                    'reponse' => $data['reponse'],
                    'repondu_at' => now(),
                    'repondu_par' => auth()->id(),
                    'lu_at' => $record->lu_at ?? now(),
                ])->save();

                Mail::to($record->email, $record->nom)->send(new ReponseContactMail($record));

                Notification::make()->title('Réponse envoyée à '.$record->email)->success()->send();
            });
    }

    public static function getPages(): array
    {
        return ['index' => ManageMessagesContact::route('/')];
    }
}
