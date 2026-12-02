<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use GeneratesSlug;
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    public static function slugSource(): string
    {
        return 'name';
    }

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }
}
