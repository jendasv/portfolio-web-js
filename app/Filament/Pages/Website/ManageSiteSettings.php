<?php

declare(strict_types=1);

namespace App\Filament\Pages\Website;

use App\Settings\SiteSettings;
use BackedEnum;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSiteSettings extends SettingsPage
{
    use ManagesSettings;

    protected static string $settings = SiteSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Sections';

    protected static ?string $title = 'Website sections';

    protected static ?int $navigationSort = 3;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Services page')
                ->columnSpanFull()
                ->schema([
                    Toggle::make('show_pricing')
                        ->label('Show pricing ("Ways to work together")')
                        ->helperText('Off until the rates are final.'),
                    Toggle::make('show_references')
                        ->label('Show references')
                        ->helperText('The section is hidden anyway when no reference is published.'),
                ]),
        ]);
    }
}
