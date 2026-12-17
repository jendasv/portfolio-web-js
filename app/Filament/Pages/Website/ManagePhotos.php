<?php

declare(strict_types=1);

namespace App\Filament\Pages\Website;

use App\Jobs\BuildPhotoVariantsJob;
use App\Settings\PhotoSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\ImageEntry;
use Filament\Notifications\Notification;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

/**
 * One card per photo slot on the public site. Saving queues BuildPhotoVariantsJob,
 * which only rebuilds slots whose file changed.
 */
class ManagePhotos extends SettingsPage
{
    use ManagesSettings;

    /** preset => [card title, where it is used] */
    private const array SLOTS = [
        'portrait' => ['Portrait', 'Home page hero. The round avatar is cut from it unless you upload one below.'],
        'avatar' => ['Avatar (optional)', 'Round photo on the home and contact pages. Leave empty to cut it from the portrait.'],
        'whiteboard' => ['Whiteboard', 'Services page, "Direct" section.'],
        'at-work' => ['At work', 'Experience page, story section.'],
        'hobby-1' => ['Hobby 1', 'Experience page, "Beyond the code".'],
        'hobby-2' => ['Hobby 2', 'Experience page, "Beyond the code".'],
        'hobby-3' => ['Hobby 3', 'Experience page, "Beyond the code".'],
        'projects' => ['Projects collage', 'Projects page, next to the intro text.'],
    ];

    protected static string $settings = PhotoSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Photos';

    protected static ?string $title = 'Photos';

    protected static ?int $navigationSort = 4;

    public function form(Schema $schema): Schema
    {
        $cards = [];

        foreach (self::SLOTS as $preset => [$title, $description]) {
            $cards[] = Section::make($title)
                ->description($description)
                ->columnSpanFull()
                ->collapsible()
                ->schema([
                    Grid::make(['default' => 1, 'md' => 3])->schema([
                        ImageEntry::make("preview_{$preset}")
                            ->label('Now on the website')
                            ->state(fn (): string => $this->previewUrl($preset))
                            ->imageHeight(160),
                        FileUpload::make("sources.{$preset}")
                            ->label('Upload a new photo')
                            ->helperText("Crop is locked to {$this->ratio($preset)}. Remove the file to go back to the default photo.")
                            ->disk(PhotoSettings::SOURCE_DISK)
                            ->directory(PhotoSettings::SOURCE_DIRECTORY)
                            ->visibility('private')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(15360)
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions([$this->ratio($preset)])
                            ->imageAspectRatio($this->ratio($preset))
                            ->automaticallyCropImagesToAspectRatio()
                            ->columnSpan(['md' => 2]),
                    ]),
                    Grid::make(['default' => 1, 'md' => 3])->schema([
                        TextInput::make("alts.{$preset}.en")->label('Alt text EN')->required()->maxLength(160),
                        TextInput::make("alts.{$preset}.de")->label('Alt text DE')->maxLength(160),
                        TextInput::make("alts.{$preset}.cs")->label('Alt text CS')->maxLength(160),
                    ]),
                ]);
        }

        return $schema->components($cards);
    }

    protected function afterSave(): void
    {
        // After commit: the job reads the saved settings.
        BuildPhotoVariantsJob::dispatch()->afterCommit();

        Notification::make()
            ->title('New photos are being optimized, they appear on the website in a few seconds.')
            ->info()
            ->send();
    }

    private function ratio(string $preset): string
    {
        /** @var array{int, int} $ratio */
        $ratio = config("images.presets.{$preset}.ratio");

        return "{$ratio[0]}:{$ratio[1]}";
    }

    private function previewUrl(string $preset): string
    {
        $version = app(PhotoSettings::class)->versionFor($preset);
        /** @var int $width */
        $width = config("images.presets.{$preset}.widths.0");

        return $version === null
            ? asset("images/{$preset}-{$width}.jpg")
            : Storage::disk(PhotoSettings::VARIANT_DISK)->url(PhotoSettings::variantPath($preset, $width, $version, 'jpg'));
    }
}
