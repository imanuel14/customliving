<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_contact_message(): void
    {
        $payload = [
            'name' => 'Alya Pratama',
            'email' => 'alya@example.com',
            'subject' => 'Custom dining table',
            'phone' => '+62 812 3456 7890',
            'message' => 'I would like to ask about a custom dining table.',
        ];

        $this->post(route('contact-messages.store'), $payload)
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_success', 'Your message has been received. We will be in touch soon.');

        $this->assertDatabaseHas('contact_messages', [
            ...$payload,
            'read_at' => null,
        ]);
    }

    public function test_invalid_contact_message_is_rejected_without_storage(): void
    {
        $this->from(route('home').'#contact')
            ->post(route('contact-messages.store'), [
                'name' => '',
                'email' => 'invalid-email',
                'subject' => '',
                'phone' => '',
                'message' => '',
            ])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'phone', 'message']);

        $this->assertDatabaseMissing('contact_messages', [
            'email' => 'invalid-email',
        ]);
    }

    public function test_homepage_renders_contact_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ask Us Anything Here')
            ->assertSee('name="message"', false)
            ->assertSee(route('contact-messages.store'), false);
    }
}
