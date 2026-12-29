<?php

namespace App\Http\Controllers;

use App\Models\CustomProject;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CustomProjectController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const CATEGORIES = [
        'residential' => 'Residential',
        'hospitality' => 'Hospitality',
        'villas' => 'Villas',
        'custom-furniture' => 'Custom Furniture',
    ];

    public function index(Request $request): View
    {
        $category = $request->query('category');
        $activeCategory = is_string($category) && array_key_exists($category, self::CATEGORIES)
            ? $category
            : null;

        $customProjects = CustomProject::query()
            ->where('aktif', true)
            ->when($activeCategory, fn ($query) => $query->where('category', $activeCategory))
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('custom-projects.index', [
            'customProjects' => $customProjects,
            'featuredProject' => $customProjects->first(),
            'gridProjects' => $customProjects->skip(1),
            'categories' => self::CATEGORIES,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function show(CustomProject $customProject): View
    {
        abort_unless($customProject->aktif, Response::HTTP_NOT_FOUND);

        return view('custom-projects.show', [
            'customProject' => $customProject,
            'categoryLabel' => self::CATEGORIES[$customProject->category] ?? 'Bespoke Commission',
        ]);
    }
}
