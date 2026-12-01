<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\ContactMessageData;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Settings\ContactSettings;
use Illuminate\Support\Facades\Mail;

/**
 * Stores a contact form message and queues the notification e-mail to the site owner.
 * No e-mail is ever sent to the sender (the address is unverified).
 */
final readonly class SubmitContactMessage
{
    public function __construct(private ContactSettings $settings) {}

    public function handle(ContactMessageData $data): ContactMessage
    {
        $message = ContactMessage::query()->create([
            'name' => $data->name,
            'email' => $data->email,
            'company' => $data->company,
            'topic' => $data->topic,
            'message' => $data->message,
            'locale' => $data->locale,
        ]);

        Mail::to($this->settings->email)->queue(new ContactMessageReceived($message));

        return $message;
    }
}
