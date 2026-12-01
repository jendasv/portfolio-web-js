{{ __('contact.mail.intro') }}

Name:     {{ $contactMessage->name }}
Email:    {{ $contactMessage->email }}
Company:  {{ $contactMessage->company ?: '—' }}
Topic:    {{ $contactMessage->topic->getLabel() }}
Language: {{ strtoupper($contactMessage->locale) }}

{{ $contactMessage->message }}

{{ __('contact.mail.open') }}: {{ $adminUrl }}
