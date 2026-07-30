<?php

declare(strict_types=1);

namespace Modules\Startups\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Startups\Enums\LegalRegistrationStatus;
use Modules\Startups\Enums\OperatingScope;
use Modules\Startups\Enums\ProjectType;
use Modules\Startups\Enums\StartupStage;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Models\StartupProject;

final class StartupProjectFactory extends Factory
{
    protected $model = StartupProject::class;

    public function definition(): array
    {
        return [
            'owner_user_id' => User::factory(),
            'name_ar' => 'مشروع '.fake()->unique()->numberBetween(1000, 999999),
            'name_en' => fake()->unique()->company(),
            'short_description' => fake()->sentence(12),
            'project_type' => ProjectType::STARTUP,
            'legal_registration_status' => LegalRegistrationStatus::NOT_REGISTERED,
            'stage' => StartupStage::IDEA,
            'operating_scope' => OperatingScope::LOCAL,
            'status' => StartupStatus::DRAFT,
        ];
    }

    public function published(): self
    {
        return $this->state(fn (): array => [
            'status' => StartupStatus::PUBLISHED,
            'slug' => fake()->unique()->slug(3),
            'published_at' => now(),
            'profile_completion_score' => 100,
        ]);
    }
}
