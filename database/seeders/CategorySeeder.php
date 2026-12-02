<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Pengembangan Sistem', 'Cerita dan catatan teknis dari membangun TARA dan Garuda Bersinar.'],
            ['Kebendaharaan', 'Pengalaman sehari-hari mengelola pengeluaran, pertanggungjawaban, dan rekonsiliasi.'],
            ['Data dan Analitik', 'Mengolah data pelaporan menjadi gambaran yang membantu keputusan.'],
            ['Catatan Kerja', 'Refleksi tentang bekerja dalam tim dan membuat sistem yang dipakai.'],
        ];

        foreach ($categories as [$name, $description]) {
            // Slug diisi otomatis dari nama oleh trait GeneratesSlug.
            Category::firstOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}
