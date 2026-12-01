<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FaqPage;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    public function definition(): array
    {
        return [
            'page' => FaqPage::Services,
            'question' => ['en' => rtrim($this->faker->sentence(6), '.').'?'],
            'answer' => ['en' => $this->faker->paragraph()],
            'is_published' => true,
            'sort' => 0,
        ];
    }
}
