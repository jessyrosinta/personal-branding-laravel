<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Contracts\View\View;

/**
 * Halaman statis: beranda, tentang, dan kontak.
 *
 * Variabel $profile (dan $liveProjects untuk beranda serta footer) tersedia di View
 * lewat AppServiceProvider, jadi Controller hanya mengirim data khusus halamannya.
 */
class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'latestArticles' => Blog::with('category')->latest('published_at')->latest('id')->limit(2)->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
