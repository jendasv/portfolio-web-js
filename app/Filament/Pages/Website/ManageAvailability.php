<?php

declare(strict_types=1);

namespace App\Filament\Pages\Website;

use App\Enums\AvailabilityStatus;
use App\Settings\AvailabilitySettings;
use BackedEnum;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageAvailability extends SettingsPage
{
    use ManagesSettings;

    protected static string $settings = AvailabilitySettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSignal;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Availability';

    protected static ?string $title = 'Availability';

    protected static ?int $navigationSort = 1;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Availability badge')
                ->description('Shown in the hero, on Services and on the contact page.')
                ->columnSpanFull()
                ->schema([
                    Radio::make('status')
                        ->options(AvailabilityStatus::class)
                        ->required()
                        ->live(),
                    Section::make('Until')
                        ->description('Free text per language, e.g. "February 2027" / "Februar 2027" / "únor 2027".')
                        ->compact()
                        ->columns(3)
                        ->visible(fn (Get $get): bool => $get('status') !== AvailabilityStatus::Available
                            && $get('status') !== AvailabilityStatus::Available->value)
                        ->schema([
                            TextInput::make('until.en')->label('EN')->maxLength(60),
                            TextInput::make('until.de')->label('DE')->maxLength(60),
                            TextInput::make('until.cs')->label('CS')->maxLength(60),
                        ]),
                ]),
        ]);
    }
}
