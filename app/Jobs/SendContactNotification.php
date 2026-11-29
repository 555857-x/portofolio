<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

// P13: notifikasi pesan contact dikerjakan di belakang layar oleh worker (php artisan queue:work).
class SendContactNotification implements ShouldQueue
{
    use Queueable;

    // Dicoba 2 kali sebelum masuk tabel failed_jobs.
    public int $tries = 2;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        sleep(3);   // simulasi proses lambat (misal kirim email)
        Log::info("Pesan baru dari {$this->contact->name}", [
            'contact_id' => $this->contact->id,
        ]);
    }

    // Dipanggil setelah semua percobaan gagal.
    // Latihan 3: pesan ERROR memuat ID pesan supaya mudah dilacak di laravel.log.
    public function failed(\Throwable $e): void
    {
        Log::error('Job gagal: '.$e->getMessage(), [
            'contact_id' => $this->contact->id,
        ]);
    }
}
