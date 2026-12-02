<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_pages_can_be_opened(): void
    {
        foreach (['/', '/about', '/contact', '/portfolio', '/blog'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_portfolio_list_and_detail_come_from_the_database(): void
    {
        $portfolio = Portfolio::factory()->create(['title' => 'Aplikasi Uji Coba']);
        $portfolio->technologies()->attach(Technology::factory()->create(['name' => 'Laravel']));

        $this->get('/portfolio')->assertOk()->assertSee('Aplikasi Uji Coba');
        $this->get('/portfolio/'.$portfolio->slug)->assertOk()->assertSee('Aplikasi Uji Coba')->assertSee('Laravel');
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/portfolio/tidak-ada')->assertNotFound();
        $this->get('/blog/tidak-ada')->assertNotFound();
    }

    public function test_portfolio_search_matches_title_description_and_technology(): void
    {
        $a = Portfolio::factory()->create(['title' => 'Pelacak Anggaran', 'description' => 'Deskripsi biasa untuk contoh pertama.']);
        $b = Portfolio::factory()->create(['title' => 'Rekap Hadir', 'description' => 'Mengolah daftar hadir kegiatan rapat harian.']);
        $c = Portfolio::factory()->create(['title' => 'Kalender Kegiatan', 'description' => 'Deskripsi biasa untuk contoh ketiga.']);
        $c->technologies()->attach(Technology::factory()->create(['name' => 'Chart.js']));

        $this->get('/portfolio?q=Anggaran')->assertSee('Pelacak Anggaran')->assertDontSee('Rekap Hadir');
        $this->get('/portfolio?q=daftar hadir')->assertSee('Rekap Hadir')->assertDontSee('Pelacak Anggaran');
        $this->get('/portfolio?q=Chart.js')->assertSee('Kalender Kegiatan')->assertDontSee('Pelacak Anggaran');
    }

    public function test_portfolio_can_be_sorted_by_title_and_paginated(): void
    {
        Portfolio::factory()->count(8)->create();

        $first = Portfolio::orderBy('title')->first();

        $this->get('/portfolio?sort=title&direction=asc')->assertOk()->assertSee($first->title);
        $this->get('/portfolio')->assertViewHas('projects', fn ($p) => $p->count() === 6 && $p->total() === 8);
        $this->get('/portfolio?page=2')->assertViewHas('projects', fn ($p) => $p->count() === 2);
    }

    public function test_invalid_sort_values_are_ignored_instead_of_breaking_the_query(): void
    {
        Portfolio::factory()->count(2)->create();

        $this->get('/portfolio?sort=password&direction=sideways')->assertOk();
        $this->get('/blog?sort=1;drop table blogs&direction=x')->assertOk();
    }

    public function test_blog_can_be_filtered_by_category_and_searched(): void
    {
        $kas = Category::factory()->create(['name' => 'Kebendaharaan']);
        $data = Category::factory()->create(['name' => 'Data']);
        Blog::factory()->create(['category_id' => $kas->id, 'title' => 'Catatan Uang Persediaan']);
        Blog::factory()->create(['category_id' => $data->id, 'title' => 'Merapikan Excel']);

        $this->get('/blog?category=kebendaharaan')->assertSee('Catatan Uang Persediaan')->assertDontSee('Merapikan Excel');
        $this->get('/blog?q=Excel')->assertSee('Merapikan Excel')->assertDontSee('Catatan Uang Persediaan');
        $this->get('/blog?q=Kebendaharaan')->assertSee('Catatan Uang Persediaan');
    }

    public function test_blog_detail_shows_comments(): void
    {
        $blog = Blog::factory()->create();
        BlogComment::factory()->count(3)->create(['blog_id' => $blog->id, 'name' => 'Pengunjung Satu']);

        $this->get('/blog/'.$blog->slug)->assertOk()->assertSee('3 komentar')->assertSee('Pengunjung Satu');
    }

    public function test_visitor_can_post_a_comment_and_validation_works(): void
    {
        $blog = Blog::factory()->create();

        $this->post('/blog/'.$blog->slug.'/comments', ['name' => 'Dina', 'body' => 'Tulisan yang bermanfaat.'])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseHas('blog_comments', ['blog_id' => $blog->id, 'name' => 'Dina']);

        $this->post('/blog/'.$blog->slug.'/comments', ['name' => '', 'body' => ''])
            ->assertSessionHasErrors(['name', 'body']);
        $this->assertDatabaseCount('blog_comments', 1);
    }

    public function test_slug_is_generated_from_title_and_kept_unique(): void
    {
        $one = Portfolio::factory()->create(['title' => 'Sistem Contoh']);
        $two = Portfolio::factory()->create(['title' => 'Sistem Contoh']);

        $this->assertSame('sistem-contoh', $one->slug);
        $this->assertSame('sistem-contoh-2', $two->slug);
    }

    public function test_unknown_page_uses_the_custom_404_view(): void
    {
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }
}
