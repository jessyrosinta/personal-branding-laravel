<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogComment>
 */
class BlogCommentFactory extends Factory
{
    protected $model = BlogComment::class;

    private const BODIES = [
        'Terima kasih, tulisannya membantu. Kami di kantor sedang mengalami hal yang sama.',
        'Penjelasannya runtut dan mudah diikuti. Ditunggu tulisan berikutnya.',
        'Boleh minta contoh formatnya? Rasanya akan berguna untuk tim kami.',
        'Setuju, hal kecil seperti ini sering terlewat padahal dampaknya besar.',
        'Kami baru mencoba cara ini bulan lalu dan hasilnya memang lebih rapi.',
        'Menarik. Bagaimana kalau jumlah penggunanya bertambah banyak?',
        'Catatan yang jujur dan praktis. Saya simpan untuk bahan diskusi tim.',
        'Bagian terakhirnya paling berkesan, karena memang di situ sering bermasalah.',
        'Apakah ada rencana menulis bagian lanjutannya? Saya penasaran dengan tahap berikutnya.',
        'Sederhana tetapi tepat sasaran. Terima kasih sudah berbagi.',
    ];

    public function definition(): array
    {
        return [
            'blog_id' => Blog::factory(),
            'name' => fake()->name(),
            'email' => fake()->boolean(60) ? fake()->safeEmail() : null,
            'body' => fake()->randomElement(self::BODIES),
            'created_at' => fake()->dateTimeBetween('2026-07-01', '2026-12-01'),
        ];
    }
}
