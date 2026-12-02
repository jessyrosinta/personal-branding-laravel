<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortfolioRequest;
use App\Models\Portfolio;
use App\Models\Technology;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/** Pengelolaan portofolio (CRUD) di area admin. */
class PortfolioController extends Controller
{
    private const IMAGE_DIR = 'portfolios';

    public function index(Request $request): View
    {
        $portfolios = Portfolio::with('technologies')
            ->search($request->query('q'))
            ->sortedBy($request->query('sort'), $request->query('direction'))
            ->paginate(10)
            ->withQueryString();

        return view('admin.portfolios.index', ['portfolios' => $portfolios]);
    }

    public function create(): View
    {
        $portfolio = new Portfolio([
            'type' => 'study',
            'status' => 'Konsep',
            'project_date' => now(),
        ]);

        return view('admin.portfolios.create', [
            'portfolio' => $portfolio,
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        $technologyIds = $this->technologyIds($request);
        $data = $request->safe()->except(['technologies', 'new_technologies', 'image']);
        $imagePath = null;

        try {
            $imagePath = ImageStorage::store($request->file('image'), self::IMAGE_DIR);

            $portfolio = DB::transaction(function () use ($data, $imagePath, $technologyIds): Portfolio {
                $portfolio = Portfolio::create($data + ['image' => $imagePath]);
                $portfolio->technologies()->sync($technologyIds);

                return $portfolio;
            });
        } catch (Throwable $e) {
            report($e);
            ImageStorage::delete($imagePath);

            return back()->withInput()->with('error', 'Proyek gagal disimpan. Data tidak berubah, silakan coba lagi.');
        }

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek "'.$portfolio->title.'" berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.edit', [
            'portfolio' => $portfolio->load('technologies'),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $technologyIds = $this->technologyIds($request);
        $data = $request->safe()->except(['technologies', 'new_technologies', 'image']);
        $oldImage = $portfolio->image;
        $newImage = null;

        try {
            $newImage = ImageStorage::store($request->file('image'), self::IMAGE_DIR);

            // Tanpa unggahan baru, kolom image tidak disentuh sehingga gambar lama tetap dipakai.
            DB::transaction(function () use ($portfolio, $data, $newImage, $technologyIds): void {
                $portfolio->update($newImage ? $data + ['image' => $newImage] : $data);
                $portfolio->technologies()->sync($technologyIds);
            });
        } catch (Throwable $e) {
            report($e);
            ImageStorage::delete($newImage);

            return back()->withInput()->with('error', 'Perubahan gagal disimpan. Data tidak berubah, silakan coba lagi.');
        }

        // Gambar lama baru dihapus setelah data baru berhasil tersimpan.
        if ($newImage) {
            ImageStorage::delete($oldImage);
        }

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek "'.$portfolio->title.'" berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $title = $portfolio->title;
        $image = $portfolio->image;

        try {
            DB::transaction(function () use ($portfolio): void {
                $portfolio->technologies()->detach();
                $portfolio->delete();
            });
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.portfolios.index')
                ->with('error', 'Proyek "'.$title.'" gagal dihapus. Silakan coba lagi.');
        }

        ImageStorage::delete($image);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek "'.$title.'" berhasil dihapus.');
    }

    /**
     * Gabungkan teknologi yang dicentang dengan teknologi baru yang diketik (dipisah koma).
     * Teknologi baru langsung dibuat di tabel technologies bila belum ada.
     *
     * @return array<int, int>
     */
    private function technologyIds(PortfolioRequest $request): array
    {
        $checked = collect($request->validated('technologies', []))->map(fn ($id) => (int) $id);

        $names = collect(explode(',', (string) $request->validated('new_technologies')))
            ->map(fn (string $name) => Str::limit(trim($name), 80, ''))
            ->filter()
            ->unique();

        $ids = $checked->merge(
            $names->map(fn (string $name) => Technology::firstOrCreate(['name' => $name])->id)
        )->unique()->values();

        if ($ids->isEmpty()) {
            throw ValidationException::withMessages([
                'technologies' => 'Pilih minimal satu teknologi, atau tulis teknologi baru.',
            ]);
        }

        return $ids->all();
    }
}
