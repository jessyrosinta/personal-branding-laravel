<?php

use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Middleware\AdminAccess;
use Illuminate\Support\Facades\Route;

// Halaman untuk pengunjung ----------------------------------------------------------

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{portfolio:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{blog:slug}/comments', [CommentController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('blog.comments.store');

// Area pengelolaan (CRUD) -------------------------------------------------------------
// index, create, store, edit, update, destroy untuk portfolios dan blogs.
// Parameter {portfolio} dan {blog} juga diikat lewat slug.

Route::prefix('admin')->name('admin.')->middleware(AdminAccess::class)->group(function () {
    Route::redirect('/', '/admin/portfolios')->name('home');
    Route::resource('portfolios', AdminPortfolioController::class)->except('show');
    Route::resource('blogs', AdminBlogController::class)->except('show');
});
