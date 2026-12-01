<?php

declare(strict_types=1);

namespace App\Filament\Resources\References;

use App\Filament\Resources\References\Pages\CreateReference;
use App\Filament\Resources\References\Pages\EditReference;
use App\Filament\Resources\References\Pages\ListReferences;
use App\Filament\Support\Translatable;
use App\Models\Reference;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ReferenceResource extends Resource
{
    protected static ?string $model = Reference::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Author')
                ->columns(3)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('name')->required()->maxLength(120),
                    TextInput::make('role')->maxLength(120),
                    TextInput::make('company')->maxLength(120),
                    Toggle::make('is_published')->label('Published')->default(true),
                ]),
            Translatable::tabs(fn (string $locale, bool $source): array => [
                Textarea::make("quote.{$locale}")
                    ->label('Quote')
                    ->required($source)
                    ->rows(4)
                    ->maxLength(600),
            ], 'Quote'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('name')->searchable()->description(fn (Reference $record): string => trim($record->role.', '.$record->company, ', ')),
                TextColumn::make('quote')
                    ->state(fn (Reference $record): string => Str::limit($record->getTranslation('quote', 'en'), 80))
                    ->wrap(),
                ToggleColumn::make('is_published')->label('Published'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReferences::route('/'),
            'create' => CreateReference::route('/create'),
            'edit' => EditReference::route('/{record}/edit'),
        ];
    }
}
