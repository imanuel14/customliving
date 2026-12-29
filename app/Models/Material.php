<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Material extends Model
{
    protected $table = 'material';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'slug',
        'category',
        'deskripsi',
        'gambar',
        'finishes',
        'characteristics',
        'care_notes',
        'workshop_image',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'finishes' => 'array',
            'characteristics' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Material $material): void {
            $images = array_filter([
                $material->gambar,
                $material->workshop_image,
            ], fn (mixed $path): bool => is_string($path)
                && str_starts_with($path, 'materials/')
                && ! str_contains($path, '..'));

            foreach ($images as $path) {
                Storage::disk('public')->delete($path);
            }
        });
    }

    public function produk(): BelongsToMany
    {
        return $this->belongsToMany(Produk::class, 'produk_material', 'id_material', 'id_produk');
    }
}
