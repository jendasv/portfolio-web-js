<?php

declare(strict_types=1);

return [
    'meta_title' => 'Kontakt — sprechen wir über Ihr Projekt',
    'meta_description' => 'Schreiben Sie ein paar Zeilen zu Ihrem Projekt oder Ihrer Stelle — Sie sprechen direkt mit dem Entwickler, der den Code schreibt.',

    'eyebrow' => 'Kontakt',
    'title' => 'Sprechen wir über Ihr Projekt',
    'lead' => 'Eine neue Anwendung, das Upgrade einer bestehenden oder eine Stelle in Ihrem Team — schreiben Sie mir ein paar Zeilen, ich melde mich bei Ihnen.',
    'direct_strong' => 'Sie sprechen direkt mit mir.',
    'direct' => 'Keine Agentur, kein Account Manager — wer Ihnen antwortet, schreibt auch den Code.',

    'facts' => [
        'name' => 'Name',
        'role' => 'Rolle',
        'based' => 'Standort',
        'languages' => 'Sprachen',
        'languages_value' => 'Tschechisch (Muttersprache) · Englisch (B2) · Deutsch (B1)',
        'reply' => 'Antwortzeit',
        'reply_value' => '[in der Regel innerhalb von 2 Werktagen]',
    ],

    'form' => [
        'title' => 'Nachricht schreiben',
        'name' => 'Name',
        'name_placeholder' => 'Ihr Name',
        'email' => 'E-Mail',
        'email_placeholder' => 'name@firma.at',
        'company' => 'Unternehmen',
        'company_placeholder' => 'Name des Unternehmens',
        'optional' => '(optional)',
        'required' => 'Pflichtfeld',
        'topic' => 'Thema',
        'message' => 'Nachricht',
        'message_placeholder' => 'Woran arbeiten Sie, und wie kann ich helfen?',
        'consent' => 'Ich habe die :link gelesen. Meine Angaben werden nur zur Beantwortung dieser Anfrage verwendet.',
        'consent_link' => 'Datenschutzerklärung',
        'submit' => 'Nachricht senden',
        'sending' => 'Wird gesendet …',
        'errors_summary' => 'Bitte prüfen Sie die markierten Felder.',
    ],

    'errors' => [
        'name' => 'Bitte geben Sie Ihren Namen ein.',
        'email' => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',
        'message' => 'Bitte schreiben Sie eine kurze Nachricht.',
        'consent' => 'Bitte bestätigen Sie, dass Sie die Datenschutzerklärung gelesen haben.',
        'too_long' => 'Dieser Text ist zu lang.',
        'rate_limited' => 'Zu viele Nachrichten von Ihrer Verbindung. Bitte versuchen Sie es in :minutes Minuten erneut oder schreiben Sie eine E-Mail.',
    ],

    'sent' => [
        'title' => 'Danke, die Nachricht wurde gesendet.',
        'text' => 'Ich antworte so bald wie möglich an die angegebene Adresse.',
        'again' => 'Weitere Nachricht senden',
    ],

    'topics' => [
        'project' => 'Neue Webanwendung / Onlineshop',
        'upgrade' => 'Upgrade / Refactoring von Legacy-PHP',
        'integration' => 'Schnittstelle / API',
        'maintenance' => 'Wartung & Support',
        'job' => 'Stellenangebot',
        'other' => 'Etwas anderes',
    ],

    'mail' => [
        'subject' => 'Neue Nachricht von :name (:topic)',
        'intro' => 'Über das Kontaktformular ist eine neue Nachricht eingegangen.',
        'open' => 'Im Admin öffnen',
        'reply' => 'Per E-Mail antworten',
    ],
];
