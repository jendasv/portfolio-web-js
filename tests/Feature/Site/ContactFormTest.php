<?php

declare(strict_types=1);

use App\Enums\ContactTopic;
use App\Http\Middleware\SetLocale;
use App\Livewire\ContactForm;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Settings\ContactSettings;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

use function Pest\Livewire\livewire;

beforeEach(function (): void {
    Mail::fake();
    RateLimiter::clear('contact-form:'.hash('sha256', '127.0.0.1'));
    URL::defaults(['locale' => 'en']);
    app()->setLocale('en');

    $settings = app(ContactSettings::class);
    $settings->email = 'owner@example.at';
    $settings->save();
});

function validContactForm(): Testable
{
    $component = livewire(ContactForm::class);
    test()->travel(5)->seconds(); // honeypot: humans need a moment to fill the form

    return $component
        ->set('name', 'Anna Huber')
        ->set('email', 'anna@example.com')
        ->set('company', 'ACME GmbH')
        ->set('topic', ContactTopic::Integration->value)
        ->set('message', 'We need an API integration.')
        ->set('consent', true);
}

it('renders the contact page with the form', function (string $locale): void {
    $this->get("/{$locale}/contact")
        ->assertOk()
        ->assertSeeLivewire(ContactForm::class)
        ->assertSee('id="cf-email"', false)
        ->assertSee('class="honeypot"', false);
})->with(['de', 'en', 'cs']);

it('validates the required fields', function (): void {
    livewire(ContactForm::class)
        ->set('email', 'not-an-email')
        ->call('submit')
        ->assertHasErrors(['name' => 'required', 'email' => 'email', 'message' => 'required', 'consent' => 'accepted'])
        ->assertSee('Please enter a valid email address.')
        ->assertSee('Please confirm that you have read the privacy policy.');

    expect(ContactMessage::query()->count())->toBe(0);
});

it('stores the message and queues the notification e-mail', function (): void {
    validContactForm()
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('sent', true)
        ->assertSee('Thanks, message sent.');

    $message = ContactMessage::query()->sole();

    expect($message->name)->toBe('Anna Huber')
        ->and($message->topic)->toBe(ContactTopic::Integration)
        ->and($message->company)->toBe('ACME GmbH')
        ->and($message->locale)->toBe('en')
        ->and($message->read_at)->toBeNull();

    Mail::assertQueued(ContactMessageReceived::class, fn (ContactMessageReceived $mail): bool => $mail->hasTo('owner@example.at')
        && $mail->hasReplyTo('anna@example.com'));
    Mail::assertQueuedCount(1); // nothing is sent to the sender
});

it('does not store any IP address', function (): void {
    expect(Schema::getColumnListing('contact_messages'))->not->toContain('ip', 'ip_address');
});

it('silently drops spam caught by the honeypot', function (): void {
    validContactForm()
        ->set('extraFields.my_name', 'I am a bot')
        ->call('submit')
        ->assertSet('sent', true);

    expect(ContactMessage::query()->count())->toBe(0);
    Mail::assertNothingQueued();
});

it('drops submissions that are too fast', function (): void {
    $this->freezeTime(); // no real time may pass between rendering and submitting, even on a slow run

    livewire(ContactForm::class)
        ->set('name', 'Bot')
        ->set('email', 'bot@example.com')
        ->set('message', 'Spam')
        ->set('consent', true)
        ->call('submit')
        ->assertSet('sent', true);

    expect(ContactMessage::query()->count())->toBe(0);
});

it('limits submissions to five per hour and IP', function (): void {
    for ($i = 0; $i < ContactForm::MAX_PER_HOUR; $i++) {
        validContactForm()->call('submit')->assertHasNoErrors();
    }

    validContactForm()->call('submit')->assertHasErrors('form')->assertSet('sent', false);

    expect(ContactMessage::query()->count())->toBe(ContactForm::MAX_PER_HOUR);
});

it('resets the form for another message', function (): void {
    validContactForm()
        ->call('submit')
        ->call('resetForm')
        ->assertSet('sent', false)
        ->assertSet('name', '')
        ->assertSee('Send message');
});

it('renders the notification e-mail with escaped content', function (): void {
    $message = ContactMessage::factory()->create(['message' => '<b>Hi</b> [link](https://evil.example)']);

    $html = (new ContactMessageReceived($message))->render();

    expect($html)->toContain('&lt;b&gt;Hi&lt;/b&gt;')
        ->and($html)->not->toContain('href="https://evil.example"')
        ->and($html)->toContain('/admin/contact-messages/'.$message->id);
});

it('keeps the page language in Livewire requests', function (): void {
    expect(Livewire::getPersistentMiddleware())->toContain(SetLocale::class);
});
