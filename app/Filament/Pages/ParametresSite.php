<?php

namespace App\Filament\Pages;

use App\Models\ParametreSite;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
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
                TextInput::make('nom_plateforme')
                    ->label('Nom de la plateforme')
                    ->required(),

                Textarea::make('description')
                    ->label('Description, histoire et mission du COFFACI')
                    ->rows(6)
                    ->columnSpanFull(),

                TextInput::make('telephone_contact')
                    ->label('Téléphone')
                    ->tel(),

                TextInput::make('whatsapp_contact')
                    ->label('WhatsApp')
                    ->tel(),

                TextInput::make('email_contact')
                    ->label('Email de contact')
                    ->email(),

                TextInput::make('facebook')
                    ->label('Lien Facebook')
                    ->url(),

                TextInput::make('youtube')
                    ->label('Lien YouTube')
                    ->url(),

                FileUpload::make('logo')
                    ->image()
                    ->disk('public')
                    ->directory('site')
                    ->imageEditor(),

                FileUpload::make('favicon')
                    ->image()
                    ->disk('public')
                    ->directory('site'),
                FileUpload::make('image_couverture')
                    ->label('Image de couverture COFFACI')
                    ->image()
                    ->disk('public')
                    ->directory('site')
                    ->imageEditor()
                    ->columnSpanFull(),
            ])
            ->statePath('data')
            ->columns(2);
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
