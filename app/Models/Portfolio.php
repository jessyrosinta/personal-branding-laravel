<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Portfolio extends Model
{
    use GeneratesSlug;
    use HasFactory;

    public const TYPES = ['live' => 'Sudah online', 'study' => 'Studi kasus'];

    public const STATUSES = ['Online', 'Dalam pengembangan', 'Konsep'];

    /** Kolom yang boleh dipakai untuk mengurutkan: nama di URL => kolom di database. */
    public const SORTABLE = ['date' => 'project_date', 'title' => 'title'];

    protected $fillable = [
        'title', 'slug', 'subtitle', 'description', 'type', 'status', 'role',
        'project_url', 'image', 'project_date', 'details',
    ];

    protected function casts(): array
    {
        return [
            'project_date' => 'date',
            'details' => 'array',
        ];
    }

    /** URL proyek memakai slug, bukan id. */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Relasi ---------------------------------------------------------------

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class, 'portfolio_technologies');
    }

    // Pencarian dan pengurutan -----------------------------------------------

    /** Cari di judul, deskripsi, dan nama teknologi. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(function (Builder $q) use ($like): void {
            $q->where('title', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhereHas('technologies', fn (Builder $t) => $t->where('name', 'like', $like));
        });
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return array_key_exists((string) $type, self::TYPES) ? $query->where('type', $type) : $query;
    }

    /** Urutkan berdasarkan judul atau tanggal; nilai di luar daftar diabaikan. */
    public function scopeSortedBy(Builder $query, ?string $sort, ?string $direction): Builder
    {
        $column = self::SORTABLE[$sort] ?? self::SORTABLE['date'];
        $direction = strtolower((string) $direction) === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($column, $direction)->orderBy('id', 'desc');
    }

    // Atribut turunan --------------------------------------------------------

    /** Ambil satu isian dari kolom JSON "details", misalnya detail('problem', []). */
    public function detail(string $key, mixed $default = null): mixed
    {
        return data_get($this->details, $key, $default);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/'.$this->image)
            : asset('assets/img/placeholder-portfolio.svg');
    }

    public function getYearAttribute(): string
    {
        return $this->project_date->format('Y');
    }

    public function getThemeAttribute(): string
    {
        return $this->detail('theme', 'ink');
    }

    public function getKindAttribute(): string
    {
        return $this->detail('category', $this->type === 'live' ? 'Sistem berjalan' : 'Studi kasus');
    }

    /** Alamat tanpa "https://" dan "www.", untuk teks tautan. */
    public function getUrlLabelAttribute(): ?string
    {
        if (! $this->project_url) {
            return null;
        }

        $host = parse_url($this->project_url, PHP_URL_HOST);

        return $host ? preg_replace('/^www\./', '', $host) : $this->project_url;
    }
}
