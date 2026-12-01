<?php

declare(strict_types=1);

namespace App\Filament\Pages\Website;

use App\Settings\ContactSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageContactSettings extends SettingsPage
{
    use ManagesSettings;

    protected static string $settings = ContactSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Contact details';

    protected static ?string $title = 'Contact details';

    protected static ?int $navigationSort = 2;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Contact & address')
                ->description('Used in the Impressum, the privacy policy and as the recipient of contact form messages.')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('email')->email()->required()->maxLength(255)->columnSpanFull(),
                    TextInput::make('street')->label('Street, number / Top')->maxLength(255)->columnSpanFull(),
                    TextInput::make('postal_code')->maxLength(10),
                    TextInput::make('city')->required()->maxLength(120),
                ]),
            Section::make('Profiles & CV')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('github_url')->label('GitHub / GitLab URL')->url()->maxLength(255),
                    TextInput::make('linkedin_url')->label('LinkedIn URL')->url()->maxLength(255),
                    FileUpload::make('cv_path')
                        ->label('CV (PDF)')
                        ->disk('public')
                        ->directory('cv')
                        ->visibility('public')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(5120)
                        ->preserveFilenames()
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
