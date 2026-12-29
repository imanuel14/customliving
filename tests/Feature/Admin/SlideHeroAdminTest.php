<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\SlideHeroes\Pages\CreateSlideHero;
use App\Filament\Resources\SlideHeroes\Pages\EditSlideHero;
use App\Filament\Resources\SlideHeroes\SlideHeroResource;
use App\Models\SlideHero;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SlideHeroAdminTest extends TestCase
{
    use RefreshDatabase;

    private function seedAndSignIn(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_create_hero_slide_and_it_appears_on_homepage(): void
    {
        Storage::fake('public');
        $this->seedAndSignIn();

        Livewire::test(CreateSlideHero::class)
            ->fillForm([
                'gambar' => UploadedFile::fake()->image('hero-baru.jpg', 1200, 800),
                'alt' => 'Ruang keluarga dengan sofa kayu',
                'urutan' => 0,
                'aktif' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $slide = SlideHero::where('alt', 'Ruang keluarga dengan sofa kayu')->firstOrFail();

        $this->assertDatabaseHas('slide_hero', [
            'id' => $slide->id,
            'urutan' => 0,
            'aktif' => true,
        ]);
        Storage::disk('public')->assertExists($slide->gambar);
        $imageSize = getimagesize(Storage::disk('public')->path($slide->gambar));
        $this->assertSame([1200, 800], array_slice($imageSize, 0, 2));

        $this->get('/')
            ->assertOk()
            ->assertSee('alt="Ruang keluarga dengan sofa kayu"', false)
            ->assertSee('src="'.e($slide->gambar_url).'"', false);
    }

    public function test_admin_can_open_the_hero_slide_list_and_create_page(): void
    {
        $this->seedAndSignIn();

        $this->get(SlideHeroResource::getUrl('index'))->assertOk();
        $this->get(SlideHeroResource::getUrl('create'))->assertOk();
    }

    public function test_admin_can_hide_a_hero_slide_from_the_homepage(): void
    {
        $this->seedAndSignIn();
        $slide = SlideHero::where('alt', 'Custom Living interior 1')->firstOrFail();

        Livewire::test(EditSlideHero::class, ['record' => $slide->getRouteKey()])
            ->fillForm(['aktif' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('slide_hero', [
            'id' => $slide->id,
            'gambar' => $slide->gambar,
            'aktif' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('alt="Custom Living interior 1"', false);
    }

    public function test_hero_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $this->seedAndSignIn();

        Livewire::test(CreateSlideHero::class)
            ->fillForm([
                'gambar' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
                'alt' => 'Invalid upload',
                'urutan' => 4,
                'aktif' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['gambar']);

        $this->assertDatabaseMissing('slide_hero', ['alt' => 'Invalid upload']);
    }

    public function test_deleting_a_hero_slide_removes_its_uploaded_image(): void
    {
        Storage::fake('public');
        $slide = SlideHero::create([
            'gambar' => 'hero/slide-delete.jpg',
            'alt' => 'Slide to delete',
            'urutan' => 4,
            'aktif' => true,
        ]);
        Storage::disk('public')->put($slide->gambar, 'image contents');

        $slide->delete();

        Storage::disk('public')->assertMissing('hero/slide-delete.jpg');
    }
}
