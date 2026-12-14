<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CaseStudy;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CaseStudy>
 */
class CaseStudyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => ['en' => $this->faker->sentence(6)],
            'lead' => ['en' => $this->faker->sentence(14)],
            'client' => $this->faker->company(),
            'role' => ['en' => 'Backend Developer'],
            'period' => '2022 — 2024',
            'stack' => 'PHP · RabbitMQ',
            'problem' => ['en' => $this->faker->paragraph()],
            'solution' => ['en' => $this->faker->paragraph()],
            'diagram' => ['source' => 'Shop', 'hub' => 'Exchange', 'targets' => ['queue: a', 'queue: b']],
            'diagram_caption' => ['en' => $this->faker->sentence()],
            'decisions' => ['en' => [$this->faker->sentence(), $this->faker->sentence()]],
            'result' => ['en' => $this->faker->paragraph()],
            'metrics' => [['value' => '3', 'label' => ['en' => 'queues']]],
            'takeaway' => ['en' => $this->faker->sentence()],
            'is_published' => true,
        ];
    }

    public function hidden(): static
    {
        return $this->state(['is_published' => false]);
    }
}
