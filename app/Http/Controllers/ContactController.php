<?php

namespace App\Http\Controllers;

use App\Jobs\SendContactNotification;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // GET /contact : tampilkan form.
    public function create()
    {
        return view('contact');
    }

    // POST /contact : validasi lalu simpan. Route-nya dibatasi throttle:contact.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|max:100',
            'email'   => 'required|email|max:100',
            'subject' => 'nullable|max:200',
            'message' => 'required|min:10',
        ]);

        $contact = Contact::create($validated);

        // P13: notifikasi masuk antrean (tabel jobs), response tetap cepat.
        SendContactNotification::dispatch($contact);

        return back()->with('success', 'Pesan berhasil dikirim. Terima kasih!');
    }
}
