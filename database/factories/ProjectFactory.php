<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = implode(' ', (array) $this->faker->unique()->words(3));

        return [
            'slug' => Str::slug($title),
            'kind' => ['en' => 'Web application'],
            'title' => ['en' => Str::title($title)],
            'summary' => ['en' => $this->faker->sentence(12)],
            'points' => ['en' => [$this->faker->sentence(5), $this->faker->sentence(6)]],
            'stack' => 'PHP · Laravel · PostgreSQL',
            'url' => null,
            'is_featured' => false,
            'is_published' => true,
            'sort' => $this->faker->numberBetween(0, 100),
        ];
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }

    public function external(string $url = 'https://example.com'): static
    {
        return $this->state(['url' => $url]);
    }
}
