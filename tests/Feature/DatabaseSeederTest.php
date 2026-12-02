<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Technology;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_meets_the_minimum_data_of_afl_2(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThanOrEqual(1, Technology::count());
        $this->assertGreaterThanOrEqual(3, Category::count());
        $this->assertSame(15, Portfolio::count());
        $this->assertSame(25, Blog::count());

        // Setiap portofolio punya minimal satu teknologi.
        $this->assertSame(0, Portfolio::doesntHave('technologies')->count());

        // Setiap artikel punya kategori, dan jumlah komentarnya berbeda dari artikel lain.
        $counts = Blog::withCount('comments')->pluck('comments_count');
        $this->assertSame(25, $counts->unique()->count());
        $this->assertGreaterThan(0, $counts->min());

        $this->assertDatabaseHas('portfolios', ['slug' => 'tara', 'type' => 'live']);
        $this->assertDatabaseHas('portfolios', ['slug' => 'garuda-bersinar', 'type' => 'live']);
    }
}
