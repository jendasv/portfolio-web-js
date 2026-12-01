<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ContactTopic;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'company' => $this->faker->optional()->company(),
            'topic' => $this->faker->randomElement(ContactTopic::cases()),
            'message' => $this->faker->paragraph(),
            'locale' => 'en',
            'read_at' => null,
        ];
    }
}
