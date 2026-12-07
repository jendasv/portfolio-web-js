<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\User;
use App\Settings\MaintenanceSettings;
use BackedEnum;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class ManageMaintenance extends SettingsPage
{
    protected static string $settings = MaintenanceSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Maintenance';

    protected static ?string $title = 'Maintenance';

    protected static ?int $navigationSort = 5;

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->can('settings.manage');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Maintenance mode')
                ->description('Take the website offline while you rework it. The admin keeps working.')
                ->columnSpanFull()
                ->schema([
                    Toggle::make('enabled')
                        ->label('Maintenance mode')
                        ->helperText('Visitors get an "unavailable" page (HTTP 503, search engines keep the index).')
                        ->live(),
                    Toggle::make('admin_preview')
                        ->label('Show me the website while I am logged in')
                        ->helperText('Admins see the website as usual, with a notice that maintenance mode is on.')
                        ->visible(fn (Get $get): bool => (bool) $get('enabled')),
                ]),
        ]);
    }
}
