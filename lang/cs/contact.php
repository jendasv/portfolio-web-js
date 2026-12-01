<?php

declare(strict_types=1);

return [
    'meta_title' => 'Kontakt — pojďme probrat váš projekt',
    'meta_description' => 'Napište pár řádků o svém projektu nebo pozici — budete mluvit přímo s vývojářem, který píše kód.',

    'eyebrow' => 'Kontakt',
    'title' => 'Pojďme probrat váš projekt',
    'lead' => 'Nová aplikace, upgrade té stávající, nebo pozice ve vašem týmu — napište mi pár řádků a ozvu se vám.',
    'direct_strong' => 'Budete mluvit přímo se mnou.',
    'direct' => 'Žádná agentura, žádný account manager — kdo vám odpovídá, ten i píše kód.',

    'facts' => [
        'name' => 'Jméno',
        'role' => 'Role',
        'based' => 'Sídlo',
        'languages' => 'Jazyky',
        'languages_value' => 'čeština (rodilý mluvčí) · angličtina (B2) · němčina (B1)',
        'reply' => 'Doba odpovědi',
        'reply_value' => '[obvykle do 2 pracovních dnů]',
    ],

    'form' => [
        'title' => 'Napište mi zprávu',
        'name' => 'Jméno',
        'name_placeholder' => 'Vaše jméno',
        'email' => 'E-mail',
        'email_placeholder' => 'jmeno@firma.cz',
        'company' => 'Firma',
        'company_placeholder' => 'Název firmy',
        'optional' => '(nepovinné)',
        'required' => 'povinné',
        'topic' => 'Téma',
        'message' => 'Zpráva',
        'message_placeholder' => 'Na čem pracujete a jak vám můžu pomoct?',
        'consent' => 'Přečetl(a) jsem si :link. Mé údaje budou použity jen k odpovědi na tento dotaz.',
        'consent_link' => 'zásady ochrany osobních údajů',
        'submit' => 'Odeslat zprávu',
        'sending' => 'Odesílám…',
        'errors_summary' => 'Zkontrolujte prosím označená pole.',
    ],

    'errors' => [
        'name' => 'Vyplňte prosím své jméno.',
        'email' => 'Zadejte prosím platnou e-mailovou adresu.',
        'message' => 'Napište prosím krátkou zprávu.',
        'consent' => 'Potvrďte prosím, že jste si přečetl(a) zásady ochrany osobních údajů.',
        'too_long' => 'Tento text je příliš dlouhý.',
        'rate_limited' => 'Z vašeho připojení přišlo příliš mnoho zpráv. Zkuste to prosím za :minutes minut, nebo mi napište e-mail.',
    ],

    'sent' => [
        'title' => 'Díky, zpráva je odeslaná.',
        'text' => 'Odpovím co nejdřív na adresu, kterou jste zadal(a).',
        'again' => 'Poslat další zprávu',
    ],

    'topics' => [
        'project' => 'Nová webová aplikace / e-shop',
        'upgrade' => 'Upgrade / refaktoring legacy PHP',
        'integration' => 'Integrace / API',
        'maintenance' => 'Údržba a podpora',
        'job' => 'Pracovní nabídka',
        'other' => 'Něco jiného',
    ],

    'mail' => [
        'subject' => 'Nová zpráva od :name (:topic)',
        'intro' => 'Přes kontaktní formulář přišla nová zpráva.',
        'open' => 'Otevřít v administraci',
        'reply' => 'Odpovědět e-mailem',
    ],
];
