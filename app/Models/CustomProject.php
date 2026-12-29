<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CustomProject extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'deskripsi',
        'category',
        'location',
        'scope',
        'gambar_sampul',
        'galeri',
        'materials',
        'deliverables',
        'workshop_image',
        'pieces',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'galeri' => 'array',
            'materials' => 'array',
            'deliverables' => 'array',
            'pieces' => 'array',
            'aktif' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (CustomProject $customProject): void {
            $gambar = array_filter([
                $customProject->gambar_sampul,
                $customProject->workshop_image,
                ...($customProject->galeri ?? []),
                ...collect($customProject->pieces ?? [])->pluck('image')->all(),
            ], fn (mixed $path): bool => is_string($path)
                && str_starts_with($path, 'custom-projects/')
                && ! str_contains($path, '..'));

            foreach ($gambar as $path) {
                Storage::disk('public')->delete($path);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
