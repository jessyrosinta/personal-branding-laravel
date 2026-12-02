<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi keenam tabel. Urutannya penting karena ada foreign key:
     * technologies dan categories dulu, baru portfolios dan blogs beserta turunannya.
     *
     * Catatan: jangan memakai trait WithoutModelEvents di sini, sebab slug dibuat
     * otomatis lewat event "saving" pada model.
     */
    public function run(): void
    {
        $this->call([
            TechnologySeeder::class,
            CategorySeeder::class,
            PortfolioSeeder::class,
            BlogSeeder::class,
        ]);
    }
}
