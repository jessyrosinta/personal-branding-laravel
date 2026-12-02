<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Semua urusan berkas gambar di satu tempat: simpan, ganti, dan hapus.
 * Gambar disimpan di disk "public" (storage/app/public), sedangkan database hanya
 * menyimpan path-nya, misalnya "portfolios/abc123.jpg".
 */
class ImageStorage
{
    public const DISK = 'public';

    /** Simpan berkas unggahan; mengembalikan path, atau null jika tidak ada berkas. */
    public static function store(?UploadedFile $file, string $directory): ?string
    {
        if ($file === null) {
            return null;
        }

        $path = $file->store($directory, self::DISK);

        return $path === false ? null : $path;
    }

    /** Hapus berkas lama bila ada. Aman dipanggil dengan null. */
    public static function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
