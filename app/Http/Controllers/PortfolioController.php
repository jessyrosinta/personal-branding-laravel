<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** Halaman portofolio untuk pengunjung: daftar (cari, urut, filter, paginasi) dan detail. */
class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Portfolio::with('technologies')
            ->ofType($request->query('type'))
            ->search($request->query('q'))
            ->sortedBy($request->query('sort'), $request->query('direction'))
            ->paginate(6)
            ->withQueryString();

        return view('pages.portfolio', [
            'projects' => $projects,
            'counts' => [
                'all' => Portfolio::count(),
                'live' => Portfolio::where('type', 'live')->count(),
                'study' => Portfolio::where('type', 'study')->count(),
            ],
        ]);
    }

    /** Route model binding memakai slug; slug yang tidak ada otomatis menghasilkan 404. */
    public function show(Portfolio $portfolio): View
    {
        return view('pages.project', [
            'project' => $portfolio->load('technologies'),
        ]);
    }
}
