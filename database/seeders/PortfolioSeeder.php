<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PortfolioSeeder extends Seeder
{
    /** Jumlah proyek contoh (dari factory) di luar proyek nyata. 4 nyata + 11 contoh = 15. */
    private const SAMPLE_COUNT = 11;

    public function run(): void
    {
        $this->seedRealProjects();
        $this->seedSampleProjects();
    }

    /**
     * Empat proyek dari AFL-1 (TARA, Garuda Bersinar, InsightBoard, StudioDesk).
     * Dibuat dengan Portfolio::create(), bukan factory, supaya judulnya tepat.
     */
    private function seedRealProjects(): void
    {
        foreach (require __DIR__.'/data/portfolios.php' as $item) {
            $technologyNames = $item['technologies'];
            $imageFile = $item['image'];
            unset($item['technologies'], $item['image']);

            $portfolio = Portfolio::create($item + ['image' => $this->copyIllustration($imageFile)]);

            $ids = collect($technologyNames)
                ->map(fn (string $name) => Technology::firstOrCreate(['name' => $name])->id)
                ->all();

            $portfolio->technologies()->sync($ids);
        }
    }

    /** Proyek contoh dari factory; tiap proyek mendapat 1 sampai 4 teknologi acak. */
    private function seedSampleProjects(): void
    {
        $technologyIds = Technology::pluck('id');

        Portfolio::factory()
            ->count(self::SAMPLE_COUNT)
            ->create()
            ->each(function (Portfolio $portfolio) use ($technologyIds): void {
                $portfolio->technologies()->attach(
                    $technologyIds->random(min(random_int(1, 4), $technologyIds->count()))->all()
                );
            });
    }

    /**
     * Menyalin ilustrasi dari public/assets/img ke disk "public" supaya proyek seed
     * diperlakukan sama seperti gambar yang diunggah lewat halaman admin.
     */
    private function copyIllustration(string $file): ?string
    {
        $source = public_path('assets/img/'.$file);

        if (! is_file($source)) {
            return null;
        }

        $path = 'portfolios/'.$file;
        Storage::disk('public')->put($path, file_get_contents($source));

        return $path;
    }
}
