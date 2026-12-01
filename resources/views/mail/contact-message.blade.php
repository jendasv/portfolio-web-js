{{-- User input is only ever escaped, never parsed as Markdown/HTML. --}}
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>{{ __('contact.mail.intro') }}</title></head>
<body style="margin:0;padding:24px;background:#f4f4f5;font-family:system-ui,sans-serif;color:#111827">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:8px;padding:24px">
        <p style="margin:0 0 16px;font-weight:600">{{ __('contact.mail.intro') }}</p>
        <table style="width:100%;border-collapse:collapse;font-size:14px">
            <tr><td style="padding:4px 12px 4px 0;color:#6b7280">Name</td><td>{{ $contactMessage->name }}</td></tr>
            <tr><td style="padding:4px 12px 4px 0;color:#6b7280">Email</td><td><a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a></td></tr>
            <tr><td style="padding:4px 12px 4px 0;color:#6b7280">Company</td><td>{{ $contactMessage->company ?: '—' }}</td></tr>
            <tr><td style="padding:4px 12px 4px 0;color:#6b7280">Topic</td><td>{{ $contactMessage->topic->getLabel() }}</td></tr>
            <tr><td style="padding:4px 12px 4px 0;color:#6b7280">Language</td><td>{{ strtoupper($contactMessage->locale) }}</td></tr>
        </table>
        <div style="margin:16px 0;padding:16px;background:#f9fafb;border-left:3px solid #f2b544;white-space:pre-wrap">{{ $contactMessage->message }}</div>
        <p style="margin:0"><a href="{{ $adminUrl }}">{{ __('contact.mail.open') }}</a> · {{ __('contact.mail.reply') }}</p>
    </div>
</body>
</html>
