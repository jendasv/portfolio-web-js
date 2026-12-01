<?php

declare(strict_types=1);

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Gate;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Opening a message marks it as read.
        $message = $this->getRecord();

        if ($message instanceof ContactMessage && Gate::allows('update', $message)) {
            $message->markAsRead();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            ContactMessageResource::toggleReadAction(),
            DeleteAction::make(),
        ];
    }
}
