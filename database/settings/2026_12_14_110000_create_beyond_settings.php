<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Texts moved here from lang/{locale}/experience.php (beyond.text, beyond.hobbies).
        $this->migrator->add('beyond.text', [
            'en' => 'The life is not just working, right? Everyone needs relaxation.',
            'de' => 'Das Leben ist nicht nur Arbeit, oder? Jeder braucht Erholung.',
            'cs' => 'Život není jen práce, ne? Každý potřebuje odpočinek.',
        ]);

        $this->migrator->add('beyond.hobbies', [
            [
                'title' => ['en' => 'Wandering with family', 'de' => 'Wandern mit der Familie', 'cs' => 'Toulky s rodinou'],
                'text' => [
                    'en' => 'Because we are still a part of nature.',
                    'de' => 'Denn wir sind immer noch ein Teil der Natur.',
                    'cs' => 'Protože jsme pořád součástí přírody.',
                ],
            ],
            [
                'title' => ['en' => 'Sport', 'de' => 'Sport', 'cs' => 'Sport'],
                'text' => ['en' => 'To stay fit!', 'de' => 'Um fit zu bleiben!', 'cs' => 'Pro dobrou kondici!'],
            ],
            [
                'title' => ['en' => 'Beer brewing', 'de' => 'Bierbrauen', 'cs' => 'Vaření piva'],
                'text' => [
                    'en' => 'As Czech I love beer. But I am also a beer brewer.',
                    'de' => 'Bier gehört zu Tschechien einfach dazu – und ich braue es auch selbst.',
                    'cs' => 'Pivo k Česku neodmyslitelně patří – a já ho i vařím.',
                ],
            ],
        ]);
    }
};
