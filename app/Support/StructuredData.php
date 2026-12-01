<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\Locale;
use App\Settings\ContactSettings;

/**
 * schema.org JSON-LD graph (Person + ProfessionalService) shared by all public pages.
 */
final readonly class StructuredData
{
    public function __construct(private ContactSettings $contact) {}

    /**
     * @return array<string, mixed>
     */
    public function graph(): array
    {
        $home = route('home', ['locale' => Locale::current()->value]);
        $personId = url('/').'/#person';

        $address = array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $this->contact->street,
            'postalCode' => $this->contact->postal_code,
            'addressLocality' => $this->contact->city,
            'addressCountry' => 'AT',
        ]);

        $sameAs = array_values(array_filter([$this->contact->github_url, $this->contact->linkedin_url]));

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                array_filter([
                    '@type' => 'Person',
                    '@id' => $personId,
                    'name' => 'Jan Svoboda',
                    'honorificPrefix' => 'Ing.',
                    'jobTitle' => 'PHP Full-Stack Developer',
                    'url' => $home,
                    'image' => asset('images/og-image.png'),
                    'email' => $this->contact->email,
                    'address' => $address,
                    'sameAs' => $sameAs,
                    'knowsLanguage' => ['cs', 'en', 'de'],
                    'knowsAbout' => ['PHP', 'Laravel', 'Symfony', 'Vue.js', 'PostgreSQL', 'RabbitMQ', 'Docker'],
                ]),
                [
                    '@type' => 'ProfessionalService',
                    '@id' => url('/').'/#business',
                    'name' => 'Ing. Jan Svoboda — PHP Development',
                    'url' => $home,
                    'image' => asset('images/og-image.png'),
                    'email' => $this->contact->email,
                    'address' => $address,
                    'areaServed' => ['AT', 'DE', 'CZ'],
                    'founder' => ['@id' => $personId],
                ],
            ],
        ];
    }

    public function toJson(): string
    {
        return (string) json_encode($this->graph(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
