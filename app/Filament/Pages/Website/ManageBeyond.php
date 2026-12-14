<?php

declare(strict_types=1);

namespace App\Filament\Pages\Website;

use App\Settings\BeyondSettings;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageBeyond extends SettingsPage
{
    use ManagesSettings;

    private const array LOCALES = ['en' => 'EN', 'de' => 'DE', 'cs' => 'CS'];

    protected static string $settings = BeyondSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Beyond the code';

    protected static ?string $title = 'Beyond the code';

    protected static ?int $navigationSort = 5;

    public function form(Schema $schema): Schema
    {
        $sections = [
            Section::make('Intro')
                ->description('Experience page, "Beyond the code". DE and CS fall back to EN when empty.')
                ->columnSpanFull()
                ->columns(3)
                ->schema(self::perLocale(fn (string $locale, string $label): Textarea => Textarea::make("text.{$locale}")
                    ->label($label)
                    ->rows(3)
                    ->maxLength(400)
                    ->required($locale === 'en'))),
        ];

        for ($i = 0; $i < BeyondSettings::HOBBY_COUNT; $i++) {
            $number = $i + 1;

            $sections[] = Section::make("Hobby {$number}")
                ->description("Shown with the photo \"Hobby {$number}\" (Website → Photos).")
                ->columnSpanFull()
                ->columns(3)
                ->schema([
                    ...self::perLocale(fn (string $locale, string $label): TextInput => TextInput::make("hobbies.{$i}.title.{$locale}")
                        ->label("Title {$label}")
                        ->maxLength(60)
                        ->required($locale === 'en')),
                    ...self::perLocale(fn (string $locale, string $label): TextInput => TextInput::make("hobbies.{$i}.text.{$locale}")
                        ->label("Text {$label}")
                        ->maxLength(160)
                        ->required($locale === 'en')),
                ]);
        }

        return $schema->components($sections);
    }

    /**
     * @template TField
     *
     * @param  callable(string $locale, string $label): TField  $field
     * @return list<TField>
     */
    private static function perLocale(callable $field): array
    {
        return array_map($field, array_keys(self::LOCALES), array_values(self::LOCALES));
    }
}
