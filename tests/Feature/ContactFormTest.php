<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

// P14: form kontak + job notifikasi (Queue::fake agar job tidak dijalankan).
class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_message_is_saved_and_job_is_dispatched(): void
    {
        Queue::fake();

        $this->post('/contact', [
            'name' => 'Ardra',
            'email' => 'ardra@example.com',
            'subject' => 'Halo',
            'message' => 'Pesan percobaan untuk portofolio.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', ['email' => 'ardra@example.com']);
        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_message_is_rejected(): void
    {
        Queue::fake();

        $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => '',
        ])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
        Queue::assertNothingPushed();
    }
}