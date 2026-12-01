<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Actions\SubmitContactMessage;
use App\Data\ContactMessageData;
use App\Enums\ContactTopic;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Spatie\Honeypot\Exceptions\SpamException;
use Spatie\Honeypot\Http\Livewire\Concerns\HoneypotData;
use Spatie\Honeypot\SpamProtection;

class ContactForm extends Component
{
    /** Successful submissions per IP and hour. The IP is only used as a hashed cache key. */
    public const int MAX_PER_HOUR = 5;

    public string $name = '';

    public string $email = '';

    public string $company = '';

    public string $topic = 'project';

    public string $message = '';

    public bool $consent = false;

    public bool $sent = false;

    public HoneypotData $extraFields;

    public function mount(): void
    {
        $this->extraFields = new HoneypotData;

        $topic = request()->query('topic');

        if (is_string($topic) && ContactTopic::tryFrom($topic) !== null) {
            $this->topic = $topic;
        }
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'company' => ['nullable', 'string', 'max:160'],
            'topic' => ['required', Rule::enum(ContactTopic::class)],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'name.required' => __('contact.errors.name'),
            'email.required' => __('contact.errors.email'),
            'email.email' => __('contact.errors.email'),
            'message.required' => __('contact.errors.message'),
            'consent.accepted' => __('contact.errors.consent'),
            '*.max' => __('contact.errors.too_long'),
        ];
    }

    public function submit(SubmitContactMessage $submit): void
    {
        $data = $this->validate();

        if ($this->isSpam()) {
            // Pretend success: bots get no signal that they were caught.
            $this->finish();

            return;
        }

        $key = 'contact-form:'.hash('sha256', (string) request()->ip());

        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_HOUR)) {
            throw ValidationException::withMessages([
                'form' => __('contact.errors.rate_limited', ['minutes' => (int) ceil(RateLimiter::availableIn($key) / 60)]),
            ]);
        }

        RateLimiter::hit($key, 3600);

        $submit->handle(new ContactMessageData(
            name: trim($data['name']),
            email: trim($data['email']),
            company: filled($data['company']) ? trim($data['company']) : null,
            topic: ContactTopic::from($data['topic']),
            message: trim($data['message']),
            locale: app()->getLocale(),
        ));

        $this->finish();
    }

    public function resetForm(): void
    {
        $this->reset('name', 'email', 'company', 'topic', 'message', 'consent', 'sent');
        $this->extraFields = new HoneypotData;
        $this->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.contact-form', [
            'topics' => ContactTopic::cases(),
        ]);
    }

    private function isSpam(): bool
    {
        try {
            app(SpamProtection::class)->check($this->extraFields->toArray());
        } catch (SpamException) {
            return true;
        }

        return false;
    }

    private function finish(): void
    {
        $this->reset('name', 'email', 'company', 'topic', 'message', 'consent');
        $this->sent = true;
    }
}
