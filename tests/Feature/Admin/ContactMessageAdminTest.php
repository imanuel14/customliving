<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContactMessageAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_submitted_contact_messages(): void
    {
        $message = ContactMessage::factory()->create([
            'name' => 'Alya Pratama',
            'email' => 'alya@example.com',
            'subject' => 'Custom dining table',
            'message' => '<script>alert(1)</script>',
        ]);
        $this->actingAs(User::factory()->create());

        $this->get(ContactMessageResource::getUrl('index'))
            ->assertOk()
            ->assertSee($message->name)
            ->assertSee($message->subject)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);

        $this->assertSame('1', ContactMessageResource::getNavigationBadge());
    }

    public function test_admin_can_mark_contact_message_as_read(): void
    {
        $message = ContactMessage::factory()->create();
        $this->actingAs(User::factory()->create());

        Livewire::test(ListContactMessages::class)
            ->callTableAction('markAsRead', $message)
            ->assertHasNoTableActionErrors();

        $this->assertNotNull($message->fresh()->read_at);
        $this->assertNull(ContactMessageResource::getNavigationBadge());
    }

    public function test_admin_can_open_full_contact_message_details(): void
    {
        $message = ContactMessage::factory()->create([
            'message' => 'Please share the full details for my custom dining table.',
        ]);
        $this->actingAs(User::factory()->create());

        Livewire::test(ListContactMessages::class)
            ->mountTableAction('view', $message)
            ->assertSee($message->message);
    }

    public function test_guest_cannot_open_contact_message_inbox(): void
    {
        $this->get(ContactMessageResource::getUrl('index'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }
}
