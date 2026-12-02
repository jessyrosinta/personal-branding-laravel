<?php

namespace Database\Factories;

use App\Models\Technology;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Technology>
 */
class TechnologyFactory extends Factory
{
    protected $model = Technology::class;

    public function definition(): array
    {
        return [
            // unique() mencegah nama kembar karena kolom name bersifat unik.
            'name' => ucfirst(fake()->unique()->words(2, true)),
        ];
    }
}
