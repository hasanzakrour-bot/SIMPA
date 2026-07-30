<?php

declare(strict_types=1);

namespace Modules\Categories\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Categories\Models\StartupCategory;

final class StartupCategoryFactory extends Factory
{
    protected $model = StartupCategory::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name_ar' => 'مجال '.fake()->unique()->numberBetween(1000, 999999),
            'name_en' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 999999),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
