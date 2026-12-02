<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function portfolioData(array $override = []): array
    {
        return array_merge([
            'title' => 'Proyek Baru',
            'description' => 'Deskripsi proyek baru yang cukup panjang.',
            'type' => 'study',
            'status' => 'Konsep',
            'project_date' => '2026-11-01',
            'technologies' => [Technology::factory()->create()->id],
        ], $override);
    }

    // Portofolio ----------------------------------------------------------------------

    public function test_admin_pages_can_be_opened(): void
    {
        $portfolio = Portfolio::factory()->create();
        $blog = Blog::factory()->create();

        foreach ([
            '/admin', '/admin/portfolios', '/admin/portfolios/create', "/admin/portfolios/{$portfolio->slug}/edit",
            '/admin/blogs', '/admin/blogs/create', "/admin/blogs/{$blog->slug}/edit",
        ] as $url) {
            $this->followingRedirects()->get($url)->assertOk();
        }
    }

    public function test_portfolio_can_be_created_with_image_and_technologies(): void
    {
        $response = $this->post('/admin/portfolios', $this->portfolioData([
            'new_technologies' => 'Tailwind CSS, Redis',
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ]));

        $response->assertRedirect('/admin/portfolios')->assertSessionHas('success');

        $portfolio = Portfolio::where('title', 'Proyek Baru')->firstOrFail();
        $this->assertSame('proyek-baru', $portfolio->slug);
        $this->assertCount(3, $portfolio->technologies);
        $this->assertNotNull($portfolio->image);
        Storage::disk('public')->assertExists($portfolio->image);
    }

    public function test_portfolio_validation_errors_keep_old_input(): void
    {
        $this->from('/admin/portfolios/create')
            ->post('/admin/portfolios', [
                'title' => '',
                'description' => 'pendek',
                'type' => 'study',
                'status' => 'Konsep',
                'project_date' => '2026-11-01',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect('/admin/portfolios/create')
            ->assertSessionHasErrors(['title', 'description', 'technologies', 'image'])
            ->assertSessionHasInput('description', 'pendek');

        $this->assertDatabaseCount('portfolios', 0);
    }

    public function test_image_larger_than_5mb_is_rejected(): void
    {
        $this->post('/admin/portfolios', $this->portfolioData([
            'image' => UploadedFile::fake()->image('besar.jpg')->size(6000),
        ]))->assertSessionHasErrors('image');

        $this->assertDatabaseCount('portfolios', 0);
    }

    public function test_update_keeps_old_image_when_no_new_file_is_uploaded(): void
    {
        $this->post('/admin/portfolios', $this->portfolioData(['image' => UploadedFile::fake()->image('lama.jpg')]));
        $portfolio = Portfolio::firstOrFail();
        $oldImage = $portfolio->image;

        $this->put("/admin/portfolios/{$portfolio->slug}", $this->portfolioData([
            'title' => 'Judul Diperbarui',
            'technologies' => $portfolio->technologies->pluck('id')->all(),
        ]))->assertRedirect('/admin/portfolios')->assertSessionHas('success');

        $portfolio->refresh();
        $this->assertSame('Judul Diperbarui', $portfolio->title);
        $this->assertSame('judul-diperbarui', $portfolio->slug);
        $this->assertSame($oldImage, $portfolio->image);
        Storage::disk('public')->assertExists($oldImage);
    }

    public function test_update_with_new_image_replaces_and_deletes_the_old_file(): void
    {
        $this->post('/admin/portfolios', $this->portfolioData(['image' => UploadedFile::fake()->image('lama.jpg')]));
        $portfolio = Portfolio::firstOrFail();
        $oldImage = $portfolio->image;

        $this->put("/admin/portfolios/{$portfolio->slug}", $this->portfolioData([
            'technologies' => $portfolio->technologies->pluck('id')->all(),
            'image' => UploadedFile::fake()->image('baru.png'),
        ]));

        $portfolio->refresh();
        $this->assertNotSame($oldImage, $portfolio->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($portfolio->image);
    }

    public function test_deleting_a_portfolio_removes_its_image_and_technology_links(): void
    {
        $this->post('/admin/portfolios', $this->portfolioData(['image' => UploadedFile::fake()->image('x.jpg')]));
        $portfolio = Portfolio::firstOrFail();
        $image = $portfolio->image;

        $this->delete("/admin/portfolios/{$portfolio->slug}")
            ->assertRedirect('/admin/portfolios')
            ->assertSessionHas('success');

        $this->assertDatabaseCount('portfolios', 0);
        $this->assertDatabaseCount('portfolio_technologies', 0);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_missing_records_return_404_in_admin(): void
    {
        $this->get('/admin/portfolios/tidak-ada/edit')->assertNotFound();
        $this->put('/admin/portfolios/tidak-ada', [])->assertNotFound();
        $this->delete('/admin/blogs/tidak-ada')->assertNotFound();
    }

    public function test_admin_list_supports_search_sort_and_pagination(): void
    {
        Portfolio::factory()->count(12)->create();
        Portfolio::factory()->create(['title' => 'Judul Khusus Pencarian']);

        $this->get('/admin/portfolios')->assertViewHas('portfolios', fn ($p) => $p->count() === 10 && $p->total() === 13);
        $this->get('/admin/portfolios?q=Khusus Pencarian')->assertSee('Judul Khusus Pencarian')->assertViewHas('portfolios', fn ($p) => $p->total() === 1);
        $this->get('/admin/portfolios?sort=title&direction=asc')->assertOk();
    }

    // Blog ----------------------------------------------------------------------------

    public function test_blog_can_be_created_updated_and_deleted(): void
    {
        $category = Category::factory()->create();
        $content = str_repeat('Kalimat isi artikel yang cukup panjang untuk lolos validasi. ', 4);

        $this->post('/admin/blogs', [
            'category_id' => $category->id,
            'title' => 'Artikel Percobaan',
            'content' => $content,
            'published_at' => '2026-11-20',
            'cover_image' => UploadedFile::fake()->image('sampul.jpg'),
        ])->assertRedirect('/admin/blogs')->assertSessionHas('success');

        $blog = Blog::firstOrFail();
        $this->assertSame('artikel-percobaan', $blog->slug);
        Storage::disk('public')->assertExists($blog->cover_image);

        $this->put("/admin/blogs/{$blog->slug}", [
            'category_id' => $category->id,
            'title' => 'Artikel Percobaan Revisi',
            'content' => $content,
            'published_at' => '2026-11-21',
        ])->assertRedirect('/admin/blogs');

        $blog->refresh();
        $this->assertSame('Artikel Percobaan Revisi', $blog->title);
        Storage::disk('public')->assertExists($blog->cover_image); // sampul lama tetap

        $cover = $blog->cover_image;
        $this->delete("/admin/blogs/{$blog->slug}")->assertRedirect('/admin/blogs');
        $this->assertDatabaseCount('blogs', 0);
        Storage::disk('public')->assertMissing($cover);
    }

    public function test_blog_validation_rejects_bad_input(): void
    {
        $this->post('/admin/blogs', ['title' => '', 'content' => 'pendek', 'category_id' => 999, 'published_at' => 'bukan tanggal'])
            ->assertSessionHasErrors(['category_id', 'title', 'content', 'published_at']);
    }

    public function test_deleting_a_blog_deletes_its_comments(): void
    {
        $blog = Blog::factory()->hasComments(3)->create();

        $this->delete("/admin/blogs/{$blog->slug}");

        $this->assertDatabaseCount('blog_comments', 0);
    }
}
