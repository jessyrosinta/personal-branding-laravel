<?php

namespace App\Support;

/**
 * Sumber data profil untuk website.
 *
 * Sejak AFL-2, portofolio dan blog dibaca dari database lewat model Eloquent
 * (App\Models\Portfolio dan App\Models\Blog). Yang tersisa di sini hanya profil pribadi
 * (nama, pendidikan, pengalaman, keahlian) yang jarang berubah dan dibaca dari
 * resources/data/profile.json.
 */
class ContentRepository
{
    /**
     * @return array<string, mixed>
     */
    public function profile(): array
    {
        $path = resource_path('data/profile.json');

        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode(file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }
}
