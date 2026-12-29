<?php

namespace Tests\Feature;

use App\Models\CustomProject;
use App\Models\Material;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CatalogPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_collection_opens_its_own_page_with_all_products(): void
    {
        $response = $this->get('/collection')->assertOk()
            ->assertViewIs('catalog')
            ->assertSee('View: Collection')
            ->assertDontSee('Featured interiors');

        $this->assertCount(6, $response->viewData('produk'));
    }

    public function test_custom_project_lists_only_published_portfolio_records(): void
    {
        $this->createProject('Villa Kemuning', 'villa-kemuning');
        $this->createProject('Private project', 'private-project', false);

        $response = $this->get('/custom-project')->assertOk()
            ->assertViewIs('custom-projects.index')
            ->assertSee('Villa Kemuning')
            ->assertDontSee('Private project')
            ->assertDontSee('Kayana 3-Seater Teak Sofa');

        $this->assertCount(1, $response->viewData('customProjects'));
    }

    public function test_custom_project_listing_filters_by_published_project_category(): void
    {
        $villa = $this->createProject('Villa Kemuning', 'villa-kemuning');
        $villa->update(['category' => 'villas', 'location' => 'Bali, Indonesia']);
        $residence = $this->createProject('House in Jepara', 'house-in-jepara');
        $residence->update(['category' => 'residential']);

        $response = $this->get('/custom-project?category=villas')->assertOk()
            ->assertSee('Villa Kemuning')
            ->assertSee('Bali, Indonesia')
            ->assertDontSee('House in Jepara');

        $this->assertCount(1, $response->viewData('customProjects'));

        $this->get('/custom-project?category=villas%27%20OR%201%3D1')
            ->assertOk()
            ->assertSee('Villa Kemuning')
            ->assertSee('House in Jepara');
    }

    public function test_custom_project_detail_uses_slug_and_hides_unpublished_records(): void
    {
        $project = $this->createProject('Villa Kemuning', 'villa-kemuning');
        $project->update([
            'category' => 'residential',
            'location' => 'Bali, Indonesia',
            'scope' => 'Bespoke furniture and lighting',
            'materials' => [['name' => 'Solid teak']],
            'deliverables' => [['name' => 'Dining table']],
            'pieces' => [[
                'title' => 'Dining table',
                'dimensions' => '240 × 100 × 76 cm',
                'finish' => 'Natural oil',
            ]],
        ]);
        $privateProject = $this->createProject('Private project', 'private-project', false);

        $this->get(route('custom-project.show', $project))
            ->assertOk()
            ->assertViewIs('custom-projects.show')
            ->assertSee('A welcoming family residence')
            ->assertSee('Crafted teak interiors')
            ->assertSee('Bespoke furniture and lighting')
            ->assertSee('Solid teak')
            ->assertSee('Dining table')
            ->assertSee('240 × 100 × 76 cm')
            ->assertSee('Natural oil');

        $this->get(route('custom-project.show', $privateProject))->assertNotFound();
        $this->get('/custom-project/unknown-project')->assertNotFound();
    }

    public function test_custom_project_detail_escapes_admin_entered_story_text(): void
    {
        $project = $this->createProject('Villa Kemuning', 'villa-kemuning');
        $project->update(['deskripsi' => '<script>alert(1)</script>']);

        $this->get(route('custom-project.show', $project))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_material_library_lists_material_records_and_product_pieces_separately(): void
    {
        $this->createProject('Villa Kemuning', 'villa-kemuning');

        $response = $this->get('/material')->assertOk()
            ->assertViewIs('materials.index')
            ->assertSee('Architectural Material Library')
            ->assertSee('The Beauty of Materials.')
            ->assertSee('MAT-01')
            ->assertSee('Solid Teak')
            ->assertSee('Natural Linen')
            ->assertDontSee('Loka Travertine Coffee Table')
            ->assertDontSee('Villa Kemuning');

        $this->assertCount(4, $response->viewData('materials'));
    }

    public function test_material_library_filters_by_category_and_search_term(): void
    {
        $stone = $this->get('/material?category=stone')->assertOk();
        $this->assertCount(1, $stone->viewData('materials'));
        $this->assertSame('travertine', $stone->viewData('materials')->first()->slug);

        $wood = $this->get('/material?q=teak')->assertOk();
        $this->assertCount(1, $wood->viewData('materials'));
        $this->assertSame('solid-teak', $wood->viewData('materials')->first()->slug);

        $invalidFilter = $this->get('/material?category=stone%27%20OR%201%3D1')->assertOk();
        $this->assertCount(4, $invalidFilter->viewData('materials'));
    }

    public function test_material_detail_shows_finishes_care_and_related_collection_pieces(): void
    {
        $material = Material::where('slug', 'solid-teak')->firstOrFail();
        $material->update([
            'finishes' => [[
                'name' => 'Natural Oil',
                'color' => '#8b5e3c',
                'feel' => 'A softly tactile surface.',
                'applications' => 'Furniture and joinery.',
            ]],
            'characteristics' => [['label' => 'Grain', 'value' => 'Natural variation']],
            'care_notes' => 'Wipe gently with a dry cloth.',
        ]);

        $this->get(route('material.show', $material->slug))
            ->assertOk()
            ->assertViewIs('materials.show')
            ->assertSee('MAT-01')
            ->assertSee('Available Finishes &amp; Tones', false)
            ->assertSee('Natural Oil')
            ->assertSee('Natural variation')
            ->assertSee('Wipe gently with a dry cloth.')
            ->assertSee('Pieces Crafted in Solid Teak')
            ->assertSee('Kayana 3-Seater Teak Sofa');
    }

    public function test_material_detail_escapes_admin_entered_content(): void
    {
        $material = Material::where('slug', 'solid-teak')->firstOrFail();
        $material->update([
            'deskripsi' => '<script>alert(1)</script>',
            'finishes' => [[
                'name' => '<script>alert(2)</script>',
                'color' => 'red; background-image: url(javascript:alert(3))',
                'feel' => 'Safe text',
                'applications' => 'Safe use',
            ]],
        ]);

        $this->get(route('material.show', $material->slug))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;script&gt;alert(2)&lt;/script&gt;', false)
            ->assertSee('--finish-color: #c9bba5', false)
            ->assertDontSee('javascript:alert(3)', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<script>alert(2)</script>', false);
    }

    public function test_material_library_still_lists_materials_without_product_relationships(): void
    {
        DB::table('produk_material')->delete();

        $this->get('/material')
            ->assertOk()
            ->assertSee('Solid Teak')
            ->assertSee('Natural Linen')
            ->assertDontSee('Kayana 3-Seater Teak Sofa');
    }

    public function test_collection_remains_the_product_catalog_and_does_not_show_project_records(): void
    {
        $this->createProject('Villa Kemuning', 'villa-kemuning');

        $this->get('/collection')
            ->assertOk()
            ->assertSee('Kayana 3-Seater Teak Sofa')
            ->assertDontSee('Villa Kemuning');
    }

    public function test_homepage_navigation_links_to_dedicated_catalog_pages(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('href="'.route('collection').'"', false)
            ->assertSee('href="'.route('custom-project').'"', false)
            ->assertSee('href="'.route('material').'"', false);
    }

    private function createProject(string $title, string $slug, bool $active = true): CustomProject
    {
        return CustomProject::create([
            'judul' => $title,
            'slug' => $slug,
            'ringkasan' => 'A welcoming family residence',
            'deskripsi' => 'Crafted teak interiors',
            'gambar_sampul' => 'custom-projects/'.$slug.'.jpg',
            'aktif' => $active,
        ]);
    }
}
