<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** Halaman blog untuk pengunjung: daftar (cari, urut, filter kategori, paginasi) dan detail. */
class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Blog::with('category')
            ->withCount('comments')
            ->inCategory($request->query('category'))
            ->search($request->query('q'))
            ->sortedBy($request->query('sort'), $request->query('direction'))
            ->paginate(9)
            ->withQueryString();

        return view('pages.blog', [
            'articles' => $articles,
            'categories' => Category::withCount('blogs')->orderBy('name')->get(),
        ]);
    }

    public function show(Blog $blog): View
    {
        return view('pages.article', [
            'article' => $blog->load('category'),
            'comments' => $blog->comments()->paginate(10, ['*'], 'komentar')->fragment('komentar'),
            'commentTotal' => $blog->comments()->count(),
            'otherArticles' => Blog::with('category')
                ->where('category_id', $blog->category_id)
                ->whereKeyNot($blog->id)
                ->latest('published_at')
                ->limit(2)
                ->get(),
        ]);
    }
}
