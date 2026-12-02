<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Laravel', 'PHP native', 'MySQL', 'Blade', 'JavaScript', 'HTML dan CSS',
            'Git dan GitHub', 'Python', 'Excel', 'Chart.js', 'Figma',
        ];

        // firstOrCreate membuat seeder aman dijalankan lebih dari sekali.
        foreach ($names as $name) {
            Technology::firstOrCreate(['name' => $name]);
        }
    }
}
