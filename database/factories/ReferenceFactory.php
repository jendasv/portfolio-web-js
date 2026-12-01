<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Reference;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reference>
 */
class ReferenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quote' => ['en' => $this->faker->sentence(16)],
            'name' => $this->faker->name(),
            'role' => $this->faker->jobTitle(),
            'company' => $this->faker->company(),
            'is_published' => true,
            'sort' => 0,
        ];
    }
}
