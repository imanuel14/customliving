<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const CATEGORIES = [
        'wood' => 'Wood',
        'metal' => 'Metal',
        'stone' => 'Stone',
        'resin' => 'Resin',
        'cement' => 'Cement',
        'mixed-materials' => 'Mixed Materials',
    ];

    public function index(Request $request): View
    {
        $category = $request->query('category');
        $activeCategory = is_string($category) && array_key_exists($category, self::CATEGORIES)
            ? $category
            : null;
        $search = $request->query('q');
        $searchTerm = is_string($search) ? mb_substr(trim($search), 0, 100) : '';

        return view('materials.index', [
            'materials' => Material::query()
                ->with(['produk' => fn ($query) => $query->orderBy('id')])
                ->when($activeCategory, fn ($query) => $query->where('category', $activeCategory))
                ->when($searchTerm !== '', fn ($query) => $query->where(function ($query) use ($searchTerm): void {
                    $query->where('nama', 'like', '%'.$searchTerm.'%')
                        ->orWhere('deskripsi', 'like', '%'.$searchTerm.'%');
                }))
                ->orderBy('urutan')
                ->orderBy('id')
                ->get(),
            'categories' => self::CATEGORIES,
            'activeCategory' => $activeCategory,
            'searchTerm' => $searchTerm,
            'materialNumbers' => Material::query()
                ->orderBy('urutan')
                ->orderBy('id')
                ->pluck('id')
                ->values()
                ->mapWithKeys(fn (int $id, int $index): array => [$id => sprintf('MAT-%02d', $index + 1)]),
        ]);
    }

    public function show(Material $material): View
    {
        $material->load(['produk' => fn ($query) => $query->with('kategori')->orderBy('id')]);
        $materialIds = Material::query()->orderBy('urutan')->orderBy('id')->pluck('id');
        $position = $materialIds->search($material->id);

        return view('materials.show', [
            'material' => $material,
            'materialIndex' => sprintf('MAT-%02d', $position === false ? 0 : $position + 1),
            'categoryLabel' => self::CATEGORIES[$material->category] ?? 'Material library',
        ]);
    }
}
