<?php

declare(strict_types=1);

return [
    'meta_title' => 'Contact — let’s talk about your project',
    'meta_description' => 'Send a few lines about your project or role — you will be talking directly to the developer who writes the code.',

    'eyebrow' => 'Contact',
    'title' => 'Let’s talk about your project',
    'lead' => 'A new application, an upgrade of an existing one, or a role in your team — send me a few lines and I’ll get back to you.',
    'direct_strong' => 'You’ll be talking to me directly.',
    'direct' => 'No agency, no account manager — the person who answers is the person who writes the code.',

    'facts' => [
        'name' => 'Name',
        'role' => 'Role',
        'based' => 'Based in',
        'languages' => 'Languages',
        'languages_value' => 'Czech (native) · English (B2) · German (B1)',
        'reply' => 'Reply time',
        'reply_value' => '[usually within 2 working days]',
    ],

    'form' => [
        'title' => 'Write me a message',
        'name' => 'Name',
        'name_placeholder' => 'Your name',
        'email' => 'Email',
        'email_placeholder' => 'name@company.com',
        'company' => 'Company',
        'company_placeholder' => 'Company name',
        'optional' => '(optional)',
        'required' => 'required',
        'topic' => 'Topic',
        'message' => 'Message',
        'message_placeholder' => 'What are you building, and how can I help?',
        'consent' => 'I have read the :link. My details are used only to answer this request.',
        'consent_link' => 'privacy policy',
        'submit' => 'Send message',
        'sending' => 'Sending…',
        'errors_summary' => 'Please check the highlighted fields.',
    ],

    'errors' => [
        'name' => 'Please enter your name.',
        'email' => 'Please enter a valid email address.',
        'message' => 'Please write a short message.',
        'consent' => 'Please confirm that you have read the privacy policy.',
        'too_long' => 'This text is too long.',
        'rate_limited' => 'Too many messages from your connection. Please try again in :minutes minutes or write an email.',
    ],

    'sent' => [
        'title' => 'Thanks, message sent.',
        'text' => 'I’ll reply to the address you entered as soon as I can.',
        'again' => 'Send another message',
    ],

    'topics' => [
        'project' => 'New web application / e-shop',
        'upgrade' => 'Legacy PHP upgrade / refactoring',
        'integration' => 'Integration / API',
        'maintenance' => 'Maintenance & support',
        'job' => 'Job opportunity',
        'other' => 'Something else',
    ],

    'mail' => [
        'subject' => 'New message from :name (:topic)',
        'intro' => 'A new message arrived through the contact form.',
        'open' => 'Open in admin',
        'reply' => 'Reply via email',
    ],
];
