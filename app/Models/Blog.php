<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Blog extends Model
{
    use GeneratesSlug;
    use HasFactory;

    /** Kolom yang boleh dipakai untuk mengurutkan: nama di URL => kolom di database. */
    public const SORTABLE = ['date' => 'published_at', 'title' => 'title'];

    protected $fillable = ['category_id', 'title', 'slug', 'content', 'cover_image', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'date'];
    }

    /** URL artikel memakai slug, bukan id. */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Relasi ---------------------------------------------------------------

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class)->latest();
    }

    // Pencarian dan pengurutan -----------------------------------------------

    /** Cari di judul, isi, dan nama kategori. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(function (Builder $q) use ($like): void {
            $q->where('title', 'like', $like)
                ->orWhere('content', 'like', $like)
                ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', $like));
        });
    }

    public function scopeInCategory(Builder $query, ?string $categorySlug): Builder
    {
        if (blank($categorySlug)) {
            return $query;
        }

        return $query->whereHas('category', fn (Builder $c) => $c->where('slug', $categorySlug));
    }

    /** Urutkan berdasarkan judul atau tanggal; nilai di luar daftar diabaikan. */
    public function scopeSortedBy(Builder $query, ?string $sort, ?string $direction): Builder
    {
        $column = self::SORTABLE[$sort] ?? self::SORTABLE['date'];
        $direction = strtolower((string) $direction) === 'asc' ? 'asc' : 'desc';

        // Urutan kedua menjaga halaman paginasi tetap stabil bila nilainya sama.
        return $query->orderBy($column, $direction)->orderBy('id', 'desc');
    }

    // Atribut turunan --------------------------------------------------------

    /** Gambar sampul; bila belum ada, dipakai ilustrasi bawaan sesuai kategori. */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/'.$this->cover_image);
        }

        return asset('assets/img/blog-'.($this->category?->slug ?? 'umum').'.svg');
    }

    /** Isi artikel dipecah per paragraf (dipisahkan baris kosong). */
    public function getParagraphsAttribute(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R{2,}/', (string) $this->content) ?: []),
            fn (string $paragraph): bool => $paragraph !== ''
        ));
    }

    public function getExcerptAttribute(): string
    {
        $paragraphs = $this->paragraphs;

        return Str::limit($paragraphs[0] ?? '', 170);
    }

    public function getReadingTimeAttribute(): int
    {
        $words = count(preg_split('/\s+/u', trim((string) $this->content), -1, PREG_SPLIT_NO_EMPTY) ?: []);

        return max(1, (int) ceil($words / 200));
    }
}
