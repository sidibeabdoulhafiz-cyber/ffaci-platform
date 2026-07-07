<?php

namespace App\Filament\Resources\Galeries\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('images')
                    ->label('Photos')
                    ->image()
                    ->disk('public')
                    ->multiple()
                    ->directory('galeries/photos')
                    ->reorderable()
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('legende')
                    ->label('Légende (appliquée à toutes les photos uploadées)')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('legende')
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo'),
                TextColumn::make('legende')
                    ->searchable(),
                TextColumn::make('ordre')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('ordre')
            ->headerActions([
                CreateAction::make()
                    ->using(function (array $data, $livewire) {
                        foreach ($data['images'] as $path) {
                            $livewire->getRelationship()->create([
                                'image' => $path,
                                'legende' => $data['legende'] ?? null,
                            ]);
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}