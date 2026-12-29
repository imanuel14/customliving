<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\CustomProjects\CustomProjectResource;
use App\Filament\Resources\CustomProjects\Pages\CreateCustomProject;
use App\Filament\Resources\CustomProjects\Pages\EditCustomProject;
use App\Filament\Resources\CustomProjects\Pages\ListCustomProjects;
use App\Models\CustomProject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CustomProjectAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_create_a_custom_project_for_the_public_portfolio(): void
    {
        Storage::fake('public');

        Livewire::test(CreateCustomProject::class)
            ->fillForm([
                'judul' => 'Villa Kemuning',
                'slug' => 'villa-kemuning',
                'ringkasan' => 'A welcoming family residence',
                'deskripsi' => 'Crafted teak interiors',
                'category' => 'residential',
                'location' => 'Bali, Indonesia',
                'scope' => 'Custom furniture and interior joinery',
                'materials' => [['name' => 'Solid teak']],
                'deliverables' => [['name' => 'Dining table']],
                'pieces' => [[
                    'title' => 'Dining table',
                    'dimensions' => '240 × 100 × 76 cm',
                    'finish' => 'Natural oil',
                ]],
                'gambar_sampul' => UploadedFile::fake()->image('villa.jpg', 1200, 800),
                'aktif' => true,
                'urutan' => 1,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $project = CustomProject::where('slug', 'villa-kemuning')->firstOrFail();

        $this->assertDatabaseHas('custom_projects', [
            'id' => $project->id,
            'aktif' => true,
        ]);
        $this->assertSame('residential', $project->category);
        $this->assertSame('Bali, Indonesia', $project->location);
        $this->assertSame('Solid teak', $project->materials[0]['name']);
        $this->assertSame('Dining table', $project->deliverables[0]['name']);
        $this->assertSame('240 × 100 × 76 cm', $project->pieces[0]['dimensions']);
        Storage::disk('public')->assertExists($project->gambar_sampul);
        $this->get(route('custom-project'))
            ->assertOk()
            ->assertSee('Villa Kemuning');
    }

    public function test_admin_can_open_custom_project_crud_pages(): void
    {
        $this->get(CustomProjectResource::getUrl('index'))->assertOk();
        $this->get(CustomProjectResource::getUrl('create'))->assertOk();
    }

    public function test_admin_can_edit_a_custom_project_record(): void
    {
        $project = $this->createProject('villa-kemuning');

        Livewire::test(EditCustomProject::class, ['record' => $project->getRouteKey()])
            ->fillForm([
                'judul' => 'Villa Kemuning Residence',
                'ringkasan' => 'An updated project summary',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('custom_projects', [
            'id' => $project->id,
            'judul' => 'Villa Kemuning Residence',
            'ringkasan' => 'An updated project summary',
        ]);
    }

    public function test_admin_can_delete_a_custom_project_and_its_uploaded_photos(): void
    {
        Storage::fake('public');
        $project = $this->createProject('villa-kemuning');
        Storage::disk('public')->put($project->gambar_sampul, 'cover image');
        Storage::disk('public')->put('custom-projects/gallery/villa-1.jpg', 'gallery image');
        Storage::disk('public')->put('hero/keep.jpg', 'unrelated image');
        $project->update(['galeri' => ['custom-projects/gallery/villa-1.jpg', 'hero/keep.jpg']]);

        Livewire::test(ListCustomProjects::class)
            ->callTableAction('delete', $project)
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseMissing('custom_projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($project->gambar_sampul);
        Storage::disk('public')->assertMissing('custom-projects/gallery/villa-1.jpg');
        Storage::disk('public')->assertExists('hero/keep.jpg');
    }

    public function test_custom_project_slug_must_be_unique(): void
    {
        CustomProject::create([
            'judul' => 'Existing Project',
            'slug' => 'existing-project',
            'ringkasan' => 'A project summary',
            'deskripsi' => 'Project story',
            'gambar_sampul' => 'custom-projects/existing.jpg',
        ]);

        Livewire::test(CreateCustomProject::class)
            ->fillForm([
                'judul' => 'Another Project',
                'slug' => 'existing-project',
                'ringkasan' => 'Another project summary',
                'deskripsi' => 'Another project story',
                'gambar_sampul' => UploadedFile::fake()->image('another.jpg'),
            ])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);

        $this->assertDatabaseCount('custom_projects', 1);
    }

    private function createProject(string $slug): CustomProject
    {
        return CustomProject::create([
            'judul' => 'Villa Kemuning',
            'slug' => $slug,
            'ringkasan' => 'A welcoming family residence',
            'deskripsi' => 'Crafted teak interiors',
            'gambar_sampul' => 'custom-projects/'.$slug.'.jpg',
        ]);
    }
}
