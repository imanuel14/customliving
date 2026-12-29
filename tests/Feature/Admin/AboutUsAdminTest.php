<?php

namespace Tests\Feature\Admin;

use App\Filament\Pages\TentangKami;
use App\Models\Pengaturan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AboutUsAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_about_us_editor(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/tentang-kami')
            ->assertOk()
            ->assertSee('Konten About Us');
    }

    public function test_guest_cannot_open_about_us_editor(): void
    {
        $this->get('/admin/tentang-kami')
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_admin_can_update_about_text_statistics_cards_and_images(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(TentangKami::class)
            ->fillForm([
                'about_eyebrow' => 'Cerita Kami',
                'about_judul' => "Dibuat dengan sepenuh hati\nuntuk rumah Anda",
                'about_paragraf' => 'Kisah dan keahlian pengrajin Jepara.',
                'about_stats' => [
                    ['angka' => '20+', 'label' => 'Tahun berkarya'],
                ],
                'about_cards' => [
                    [
                        'title' => 'Furniture Pilihan',
                        'description' => "Furniture dibuat di Jepara.\n<script>alert('x')</script>",
                        'image' => [UploadedFile::fake()->image('furniture.jpg', 1000, 1200)],
                    ],
                    [
                        'title' => 'Pencahayaan',
                        'description' => 'Lampu dengan detail buatan tangan.',
                        'image' => [UploadedFile::fake()->image('lighting.jpg', 1000, 1200)],
                    ],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $cards = json_decode(Pengaturan::where('key', 'about_cards')->value('value'), true);
        $statistics = json_decode(Pengaturan::where('key', 'about_stats')->value('value'), true);

        $this->assertSame('Cerita Kami', Pengaturan::where('key', 'about_eyebrow')->value('value'));
        $this->assertSame("Dibuat dengan sepenuh hati\nuntuk rumah Anda", Pengaturan::where('key', 'about_judul')->value('value'));
        $this->assertSame('Furniture Pilihan', $cards[0]['title']);
        $this->assertSame('20+', $statistics[0]['angka']);
        Storage::disk('public')->assertExists($cards[0]['image']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cerita Kami')
            ->assertSee('Dibuat dengan sepenuh hati')
            ->assertSee('Furniture Pilihan')
            ->assertSee('&lt;script&gt;alert(&#039;x&#039;)&lt;/script&gt;', false)
            ->assertDontSee("<script>alert('x')</script>", false)
            ->assertSee('20+');

        $this->assertStringContainsString('storage/'.$cards[0]['image'], $this->get('/')->getContent());
    }

    public function test_admin_can_remove_a_card_image_without_deleting_unrelated_files(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('about/cards/removed.jpg', 'old image');
        Storage::disk('public')->put('hero/keep.jpg', 'unrelated image');
        $this->actingAs(User::factory()->create());

        Pengaturan::create(['key' => 'about_cards', 'value' => json_encode([
            [
                'title' => 'Furniture',
                'description' => 'Made to order.',
                'image' => 'about/cards/removed.jpg',
            ],
        ])]);

        Livewire::test(TentangKami::class)
            ->fillForm([
                'about_eyebrow' => 'About Us',
                'about_judul' => 'Crafted in Jepara',
                'about_paragraf' => 'Furniture crafted by hand.',
                'about_stats' => [['angka' => '3 Gen', 'label' => 'Atelier']],
                'about_cards' => [[
                    'title' => 'Furniture',
                    'description' => 'Made to order.',
                    'image' => null,
                ]],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        Storage::disk('public')->assertMissing('about/cards/removed.jpg');
        Storage::disk('public')->assertExists('hero/keep.jpg');
    }

    public function test_about_us_editor_rejects_non_image_card_uploads(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        Livewire::test(TentangKami::class)
            ->fillForm([
                'about_eyebrow' => 'About Us',
                'about_judul' => 'Crafted in Jepara',
                'about_paragraf' => 'Furniture crafted by hand.',
                'about_stats' => [['angka' => '3 Gen', 'label' => 'Atelier']],
                'about_cards' => [[
                    'title' => 'Furniture',
                    'description' => 'Made to order.',
                    'image' => [UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain')],
                ]],
            ])
            ->call('save')
            ->assertHasFormErrors(['about_cards.0.image']);

        $this->assertDatabaseMissing('pengaturan', ['key' => 'about_cards']);
    }
}
