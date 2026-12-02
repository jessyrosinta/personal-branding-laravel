<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\Category;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

/** Pengelolaan artikel blog (CRUD) di area admin. */
class BlogController extends Controller
{
    private const IMAGE_DIR = 'blogs';

    public function index(Request $request): View
    {
        $blogs = Blog::with('category')
            ->withCount('comments')
            ->inCategory($request->query('category'))
            ->search($request->query('q'))
            ->sortedBy($request->query('sort'), $request->query('direction'))
            ->paginate(10)
            ->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.create', [
            'blog' => new Blog(['published_at' => now()]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(BlogRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('cover_image');
        $imagePath = null;

        try {
            $imagePath = ImageStorage::store($request->file('cover_image'), self::IMAGE_DIR);
            $blog = Blog::create($data + ['cover_image' => $imagePath]);
        } catch (Throwable $e) {
            report($e);
            ImageStorage::delete($imagePath);

            return back()->withInput()->with('error', 'Artikel gagal disimpan. Data tidak berubah, silakan coba lagi.');
        }

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Artikel "'.$blog->title.'" berhasil ditambahkan.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.edit', [
            'blog' => $blog,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(BlogRequest $request, Blog $blog): RedirectResponse
    {
        $data = $request->safe()->except('cover_image');
        $oldImage = $blog->cover_image;
        $newImage = null;

        try {
            $newImage = ImageStorage::store($request->file('cover_image'), self::IMAGE_DIR);

            // Tanpa unggahan baru, sampul lama tetap dipakai.
            $blog->update($newImage ? $data + ['cover_image' => $newImage] : $data);
        } catch (Throwable $e) {
            report($e);
            ImageStorage::delete($newImage);

            return back()->withInput()->with('error', 'Perubahan gagal disimpan. Data tidak berubah, silakan coba lagi.');
        }

        if ($newImage) {
            ImageStorage::delete($oldImage);
        }

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Artikel "'.$blog->title.'" berhasil diperbarui.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $title = $blog->title;
        $image = $blog->cover_image;

        try {
            // Komentar ikut terhapus lewat foreign key ON DELETE CASCADE.
            $blog->delete();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.blogs.index')
                ->with('error', 'Artikel "'.$title.'" gagal dihapus. Silakan coba lagi.');
        }

        ImageStorage::delete($image);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Artikel "'.$title.'" berhasil dihapus.');
    }
}
