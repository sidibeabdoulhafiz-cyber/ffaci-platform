<?php

namespace App\Filament\Resources\Galeries\RelationManagers;

use App\Models\Photo;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Table;

class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    protected static ?string $title = 'Photos de l\'album';

    protected static ?string $modelLabel = 'photo';

    protected static ?string $pluralModelLabel = 'photos';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('images')
                ->label('Photos')
                ->helperText('Glissez-déposez plusieurs photos d\'un coup (ou touchez pour choisir sur le téléphone). Elles sont réduites automatiquement : pas besoin de les retoucher.')
                ->image()
                ->multiple()
                ->maxFiles(60)
                ->maxParallelUploads(4)
                ->maxSize(20480)
                ->panelLayout('grid')
                ->imageResizeMode('contain')
                ->imageResizeTargetWidth('2000')
                ->imageResizeTargetHeight('2000')
                ->imageResizeUpscale(false)
                ->disk('public')
                ->directory('galeries/photos')
                ->required()
                ->columnSpanFull(),
            TextInput::make('legende')
                ->label('Légende commune (facultative)')
                ->helperText('Vous pourrez modifier la légende de chaque photo ensuite.')
                ->maxLength(255),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->description('Glissez les photos pour changer l\'ordre. Touchez une légende pour la modifier.')
            ->reorderable('ordre')
            ->defaultSort('ordre')
            ->paginated([24, 48, 96])
            ->contentGrid(['default' => 2, 'md' => 3, 'xl' => 4])
            ->columns([
                Stack::make([
                    ImageColumn::make('miniature')->label('')
                        ->disk('public')
                        ->state(fn (Photo $r) => $r->miniature ?: $r->image)
                        ->imageHeight(150)->width('100%')
                        ->extraImgAttributes(['class' => 'w-full object-cover rounded-lg', 'loading' => 'lazy']),
                    TextInputColumn::make('legende')->label('Légende')->placeholder('Légende…'),
                ])->space(2),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Ajouter des photos')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->modalHeading('Ajouter des photos')
                    ->modalSubmitActionLabel('Ajouter à l\'album')
                    ->createAnother(false)
                    ->using(function (array $data, $livewire) {
                        $derniere = null;
                        foreach ($data['images'] as $chemin) {
                            $derniere = $livewire->getRelationship()->create([
                                'image' => $chemin,
                                'legende' => $data['legende'] ?? null,
                            ]);
                        }

                        return $derniere;
                    })
                    ->successNotificationTitle('Photos ajoutées'),
            ])
            ->recordActions([
                Action::make('couverture')->label('Couverture')->icon('heroicon-o-star')->color('gray')
                    ->tooltip('Utiliser comme couverture de l\'album')
                    ->action(function (Photo $record) {
                        $record->galerie->update(['couverture' => $record->image]);
                        Notification::make()->title('Couverture mise à jour')->success()->send();
                    }),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->emptyStateHeading('Aucune photo')
            ->emptyStateDescription('Cliquez sur « Ajouter des photos » et déposez-les toutes en une fois.');
    }
}
