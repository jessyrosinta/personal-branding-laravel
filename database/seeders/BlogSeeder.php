<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $posts = require __DIR__.'/data/blog_posts.php';
        $categoryIds = Category::pluck('id', 'name');

        // Setiap artikel mendapat jumlah komentar acak yang berbeda dari artikel lain:
        // 25 angka unik diambil dari rentang 2 sampai 30.
        $commentCounts = collect(range(2, 30))->shuffle()->take(count($posts))->values();

        foreach ($posts as $index => $post) {
            $blog = Blog::factory()->create([
                'category_id' => $categoryIds[$post['category']],
                'title' => $post['title'],
                'content' => implode("\n\n", $post['paragraphs']),
                'published_at' => $post['date'],
            ]);

            // Komentar baru muncul setelah artikel terbit.
            BlogComment::factory()
                ->count($commentCounts[$index])
                ->state(fn () => [
                    'blog_id' => $blog->id,
                    'created_at' => fake()->dateTimeBetween($blog->published_at, '2026-12-02'),
                ])
                ->create();
        }
    }
}
