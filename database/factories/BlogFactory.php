<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    protected $model = Blog::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'title' => ucfirst(fake()->unique()->words(5, true)),
            'content' => implode("\n\n", fake()->paragraphs(3)),
            'cover_image' => null,
            'published_at' => fake()->dateTimeBetween('2026-06-01', '2026-11-30')->format('Y-m-d'),
        ];
    }
}
