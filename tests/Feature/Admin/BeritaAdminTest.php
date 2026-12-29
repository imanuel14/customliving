<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Beritas\BeritaResource;
use App\Filament\Resources\Beritas\Pages\CreateBerita;
use App\Filament\Resources\Beritas\Pages\EditBerita;
use App\Models\Berita;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class BeritaAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_latest_news_pages(): void
    {
        $this->seedAndSignIn();

        $this->get(BeritaResource::getUrl('index'))->assertOk();
        $this->get(BeritaResource::getUrl('create'))->assertOk();
    }

    public function test_admin_can_create_news_and_it_is_rendered_safely_on_homepage(): void
    {
        Storage::fake('public');
        $this->seedAndSignIn();

        Livewire::test(CreateBerita::class)
            ->fillForm([
                'judul' => 'New collection <script>alert(1)</script>',
                'caption' => 'A new handcrafted collection',
                'gambar' => UploadedFile::fake()->image('new-collection.jpg', 1200, 675),
                'tanggal' => '2027-01-03',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $berita = Berita::where('caption', 'A new handcrafted collection')->firstOrFail();

        $this->assertModelExists($berita);
        Storage::disk('public')->assertExists($berita->gambar);

        $this->get('/')
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false)
            ->assertSee('A new handcrafted collection');
    }

    public function test_admin_can_edit_existing_news(): void
    {
        $this->seedAndSignIn();
        $berita = Berita::firstOrFail();

        Livewire::test(EditBerita::class, ['record' => $berita->getRouteKey()])
            ->fillForm(['caption' => 'Updated news caption'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('berita', [
            'id' => $berita->id,
            'caption' => 'Updated news caption',
        ]);
    }

    public function test_news_image_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $this->seedAndSignIn();

        Livewire::test(CreateBerita::class)
            ->fillForm([
                'judul' => 'Invalid news',
                'caption' => 'Invalid image upload',
                'gambar' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
                'tanggal' => '2027-01-03',
            ])
            ->call('create')
            ->assertHasFormErrors(['gambar']);

        $this->assertDatabaseMissing('berita', ['caption' => 'Invalid image upload']);
    }

    public function test_deleting_news_removes_its_uploaded_image(): void
    {
        Storage::fake('public');
        $this->seedAndSignIn();
        $berita = Berita::create([
            'judul' => 'News to delete',
            'caption' => 'Temporary news item',
            'gambar' => 'berita/news-to-delete.jpg',
            'tanggal' => '2027-01-03',
        ]);
        Storage::disk('public')->put($berita->gambar, 'image contents');

        $berita->delete();

        Storage::disk('public')->assertMissing('berita/news-to-delete.jpg');
    }

    private function seedAndSignIn(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
    }
}
