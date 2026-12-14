<?php

declare(strict_types=1);

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Support\Translatable;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Project')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('slug')
                        ->required()
                        ->maxLength(120)
                        ->alphaDash()
                        ->unique(ignoreRecord: true)
                        ->helperText('English, used in the URL: /{locale}/projects/{slug}.'),
                    TextInput::make('url')
                        ->label('External URL')
                        ->url()
                        ->maxLength(255)
                        ->helperText('The tile links to this URL (new tab). Leave empty for a case study or a static tile.'),
                    TextInput::make('stack')
                        ->maxLength(255)
                        ->placeholder('PHP · Laravel · PostgreSQL')
                        ->columnSpanFull(),
                    Toggle::make('is_published')->label('Published')->default(true),
                    Toggle::make('is_featured')->label('Featured on the home page'),
                    SpatieMediaLibraryFileUpload::make('screenshot')
                        ->collection(Project::SCREENSHOT)
                        ->image()
                        ->maxSize(5120)
                        ->columnSpanFull(),
                ]),
            Translatable::tabs(fn (string $locale, bool $source): array => [
                TextInput::make("kind.{$locale}")
                    ->label('Kind')
                    ->placeholder('E-commerce · Client')
                    ->required($source)
                    ->maxLength(120),
                TextInput::make("title.{$locale}")
                    ->label('Title')
                    ->required($source)
                    ->maxLength(160),
                Textarea::make("summary.{$locale}")
                    ->label('Summary')
                    ->required($source)
                    ->rows(2)
                    ->maxLength(500),
                Repeater::make("points.{$locale}")
                    ->label('Points')
                    ->simple(TextInput::make('point')->required()->maxLength(255))
                    ->reorderable()
                    ->defaultItems(0),
            ]),
            Section::make('Case study')
                ->description('Optional. When the title is filled in, the tile links to /projects/{slug}.')
                ->relationship('caseStudy', condition: fn (?array $state): bool => filled($state['title']['en'] ?? null))
                ->collapsible()
                ->collapsed(fn (?Project $record): bool => $record?->caseStudy === null)
                ->columnSpanFull()
                ->schema([
                    Toggle::make('is_published')
                        ->label('Show the case study on the website')
                        ->helperText('Turn off to hide it while the content is unfinished. Nothing is deleted; the tile then links nowhere.')
                        ->default(true),
                    Grid::make(3)->schema([
                        TextInput::make('client')->maxLength(160),
                        TextInput::make('period')->maxLength(60)->placeholder('11/2022 — 05/2024'),
                        TextInput::make('stack')->maxLength(255),
                    ]),
                    Translatable::tabs(fn (string $locale): array => [
                        TextInput::make("title.{$locale}")->label('Title')->maxLength(200),
                        Textarea::make("lead.{$locale}")->label('Lead')->rows(2)->maxLength(500),
                        TextInput::make("role.{$locale}")->label('My role')->maxLength(120),
                        Textarea::make("problem.{$locale}")->label('01 — The problem')->rows(5)->helperText('Markdown, blank line = new paragraph.'),
                        Textarea::make("solution.{$locale}")->label('02 — The solution')->rows(5)->helperText('Markdown.'),
                        TextInput::make("diagram_caption.{$locale}")->label('Diagram caption')->maxLength(255),
                        Repeater::make("decisions.{$locale}")
                            ->label('Key decisions')
                            ->simple(Textarea::make('decision')->rows(2)->required())
                            ->helperText('Markdown, e.g. **bold** for the decision name.')
                            ->defaultItems(0),
                        Textarea::make("result.{$locale}")->label('03 — The result')->rows(4)->helperText('Markdown.'),
                        Textarea::make("takeaway.{$locale}")->label('04 — What I took away')->rows(3)->helperText('Markdown.'),
                    ], 'Case study content'),
                    Section::make('Diagram')
                        ->description('Message flow shown as HTML boxes: source → hub → targets.')
                        ->columns(2)
                        ->compact()
                        ->schema([
                            TextInput::make('diagram.source')->label('Source')->maxLength(120),
                            TextInput::make('diagram.hub')->label('Hub')->maxLength(120),
                            TagsInput::make('diagram.targets')->label('Targets')->columnSpanFull(),
                        ]),
                    Repeater::make('metrics')
                        ->columns(4)
                        ->defaultItems(0)
                        ->schema([
                            TextInput::make('value')->required()->maxLength(40),
                            TextInput::make('label.en')->label('Label EN')->required()->maxLength(120),
                            TextInput::make('label.de')->label('Label DE')->maxLength(120),
                            TextInput::make('label.cs')->label('Label CS')->maxLength(120),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('screenshot')
                    ->collection(Project::SCREENSHOT)
                    ->conversion('thumb-jpg'),
                TextColumn::make('title')
                    ->state(fn (Project $record): string => $record->getTranslation('title', 'en'))
                    ->description(fn (Project $record): string => $record->getTranslation('kind', 'en'))
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query
                        ->whereRaw("title->>'en' ilike ?", ['%'.$search.'%'])),
                TextColumn::make('link')
                    ->state(fn (Project $record): string => match (true) {
                        $record->isExternal() => (string) $record->host(),
                        $record->hasCaseStudy() => 'Case study',
                        $record->caseStudy !== null => 'Case study (hidden)',
                        default => '—',
                    })
                    ->badge()
                    ->color('gray'),
                TextColumn::make('missing')
                    ->label('Translations')
                    ->state(fn (Project $record): string => self::missingLocales($record))
                    ->badge()
                    ->color(fn (string $state): string => $state === 'complete' ? 'success' : 'warning'),
                ToggleColumn::make('is_featured')->label('Featured'),
                IconColumn::make('is_published')->label('Published')->boolean(),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['caseStudy', 'media']);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }

    private static function missingLocales(Project $record): string
    {
        $missing = array_diff(['de', 'cs'], array_keys($record->getTranslations('title')));

        return $missing === [] ? 'complete' : 'missing '.Str::upper(implode(', ', $missing));
    }
}
