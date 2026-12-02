<?php

namespace App\Providers;

use App\Models\Portfolio;
use App\Support\ContentRepository;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tanggal ditampilkan dengan nama bulan bahasa Indonesia (misalnya "12 November 2026"),
        // mengikuti APP_LOCALE di file .env.
        Carbon::setLocale(config('app.locale'));

        // Tampilan paginasi memakai gaya website ini, bukan bawaan Laravel.
        Paginator::defaultView('pagination.site');
        Paginator::defaultSimpleView('pagination.site');

        // Profil (nama, peran, dan lain-lain) berasal dari file JSON, bukan database.
        View::share('profile', app(ContentRepository::class)->profile());

        // Daftar sistem yang sudah online dibutuhkan beranda, halaman kontak, dan footer. Query dijalankan
        // lewat view composer, yaitu hanya ketika view-nya dirender, sehingga perintah
        // seperti "php artisan migrate" tetap bisa berjalan sebelum tabelnya ada.
        View::composer(['pages.home', 'pages.contact', 'components.footer'], function (ViewContract $view): void {
            $view->with('liveProjects', rescue(
                fn () => Portfolio::where('type', 'live')->orderBy('project_date')->get(),
                collect(),
                false
            ));
        });
    }
}
