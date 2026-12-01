<div class="contact-form">
    @if ($sent)
        <div class="card card--l contact-form__sent" role="status">
            <span class="contact-form__check" aria-hidden="true"><x-icon name="check" class="icon--lg" /></span>
            <h2 class="contact-form__title">{{ __('contact.sent.title') }}</h2>
            <p class="muted">{{ __('contact.sent.text') }}</p>
            <x-button variant="ghost" wire:click="resetForm">{{ __('contact.sent.again') }}</x-button>
        </div>
    @else
        <form class="card card--l form" wire:submit="submit" novalidate>
            <h2 class="contact-form__title">{{ __('contact.form.title') }}</h2>

            @error('form')
                <p class="form__alert" role="alert"><x-icon name="alert" class="icon--md" /> {{ $message }}</p>
            @enderror

            <x-honeypot livewire-model="extraFields" />

            <div class="form__row">
                <x-form.field name="name" :label="__('contact.form.name')" :required="true">
                    <input id="cf-name" type="text" class="field__input" wire:model="name" autocomplete="name"
                           placeholder="{{ __('contact.form.name_placeholder') }}" maxlength="120" required
                           @error('name') aria-invalid="true" aria-describedby="cf-name-error" @enderror>
                </x-form.field>
                <x-form.field name="email" :label="__('contact.form.email')" :required="true">
                    <input id="cf-email" type="email" class="field__input" wire:model="email" autocomplete="email"
                           placeholder="{{ __('contact.form.email_placeholder') }}" maxlength="190" required
                           @error('email') aria-invalid="true" aria-describedby="cf-email-error" @enderror>
                </x-form.field>
            </div>

            <div class="form__row">
                <x-form.field name="company" :label="__('contact.form.company')" :hint="__('contact.form.optional')">
                    <input id="cf-company" type="text" class="field__input" wire:model="company" autocomplete="organization"
                           placeholder="{{ __('contact.form.company_placeholder') }}" maxlength="160">
                </x-form.field>
                <x-form.field name="topic" :label="__('contact.form.topic')">
                    <select id="cf-topic" class="field__input field__select" wire:model="topic">
                        @foreach ($topics as $topicOption)
                            <option value="{{ $topicOption->value }}">{{ $topicOption->label() }}</option>
                        @endforeach
                    </select>
                </x-form.field>
            </div>

            <x-form.field name="message" :label="__('contact.form.message')" :required="true">
                <textarea id="cf-message" class="field__input field__textarea" wire:model="message" rows="6" maxlength="5000" required
                          placeholder="{{ __('contact.form.message_placeholder') }}"
                          @error('message') aria-invalid="true" aria-describedby="cf-message-error" @enderror></textarea>
            </x-form.field>

            <div class="field">
                <label class="checkbox" for="cf-consent">
                    <input id="cf-consent" type="checkbox" class="checkbox__input" wire:model="consent" required
                           @error('consent') aria-invalid="true" aria-describedby="cf-consent-error" @enderror>
                    <span class="checkbox__label">{!! __('contact.form.consent', ['link' => '<a href="'.e(route('datenschutz')).'">'.e(__('contact.form.consent_link')).'</a>']) !!} <span class="field__required" aria-hidden="true">*</span></span>
                </label>
                @error('consent')
                    <p class="field__error" id="cf-consent-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn--primary btn--lg form__submit" wire:loading.attr="disabled" wire:target="submit">
                <x-icon name="spinner" class="icon--md project-list__spinner" wire:loading wire:target="submit" />
                <span wire:loading.remove wire:target="submit">{{ __('contact.form.submit') }}</span>
                <span wire:loading wire:target="submit">{{ __('contact.form.sending') }}</span>
            </button>
        </form>
    @endif
</div>
