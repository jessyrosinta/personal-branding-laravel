<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Mengisi kolom "slug" secara otomatis dari judul (atau nama) dan menjaganya tetap unik.
 *
 * - Slug dibuat saat data pertama kali disimpan jika belum diisi.
 * - Slug dibuat ulang jika judulnya diubah.
 * - Bila slug sudah dipakai, ditambahkan akhiran -2, -3, dan seterusnya.
 */
trait GeneratesSlug
{
    protected static function bootGeneratesSlug(): void
    {
        static::saving(function ($model): void {
            $source = static::slugSource();

            $needsSlug = blank($model->slug)
                || ($model->isDirty($source) && ! $model->isDirty('slug'));

            if ($needsSlug) {
                $model->slug = static::uniqueSlug((string) $model->{$source}, $model->getKey());
            }
        });
    }

    /**
     * Kolom yang menjadi bahan slug. Model boleh menimpanya (misalnya Category memakai "name").
     */
    public static function slugSource(): string
    {
        return 'title';
    }

    public static function uniqueSlug(string $text, int|string|null $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($text, 120, '')) ?: 'tanpa-judul';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
