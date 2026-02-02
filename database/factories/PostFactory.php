<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "title_uz"=>face()->name(),
            "title_uz"=>face()->name(),
            "email" => fake()->unique()->safeEmail(),
            "is_special"=>Str::random(5),
            "body_uz"=>fake()->paragraph(),
            "body_ru"=>fake()->paragraph(),
            "slug"=>face()->name(),
            "meta_title"=>fake()->name(),
            "meta_description"=>fake()->name(),
            "meta_keywords"=>fake()->name(),
            "view"=>face()->name(),
            "category_id"=>face()->name(),
        ];
    }
}
