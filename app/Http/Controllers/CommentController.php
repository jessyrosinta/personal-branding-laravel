<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Throwable;

/** Menyimpan komentar pengunjung pada sebuah artikel. */
class CommentController extends Controller
{
    public function store(CommentRequest $request, Blog $blog): RedirectResponse
    {
        try {
            $blog->comments()->create($request->validated());
        } catch (Throwable $e) {
            report($e);

            return redirect()->to(route('blog.show', $blog).'#komentar')
                ->withInput()
                ->with('error', 'Komentar gagal dikirim. Silakan coba lagi.');
        }

        return redirect()->to(route('blog.show', $blog).'#komentar')
            ->with('success', 'Terima kasih, komentar Anda sudah terkirim.');
    }
}
