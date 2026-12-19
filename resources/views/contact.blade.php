@extends('layouts.portfolio')

@section('title', 'Kontak')

@section('content')
<div class="pf-wrap pf-contact">
    <div>
        <span class="pf-eyebrow">Kontak</span>
        <h1 class="pf-h1">Hubungi Saya</h1>
        <p class="pf-lead">Punya pertanyaan soal project, tawaran kolaborasi, atau sekadar ingin menyapa? Kirim pesan lewat form ini.</p>
        <p class="pf-mono pf-muted" style="margin-top: 24px;">Maksimal 3 pesan per menit.</p>
    </div>

    <form action="{{ route('contact.store') }}" method="POST" class="pf-form" novalidate>
        @csrf

        @if (session('success'))
            <div class="pf-alert" role="status">{{ session('success') }}</div>
        @endif

        <div class="pf-form__row">
            <div class="pf-field">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" autocomplete="name"
                       @class(['pf-input', 'is-invalid' => $errors->has('name')])>
                @error('name')
                    <p class="pf-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="pf-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email"
                       @class(['pf-input', 'is-invalid' => $errors->has('email')])>
                @error('email')
                    <p class="pf-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="pf-field">
            <label for="subject">Subjek (opsional)</label>
            <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                   @class(['pf-input', 'is-invalid' => $errors->has('subject')])>
            @error('subject')
                <p class="pf-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="pf-field">
            <label for="message">Pesan</label>
            <textarea name="message" id="message" rows="6"
                      @class(['pf-textarea', 'is-invalid' => $errors->has('message')])>{{ old('message') }}</textarea>
            @error('message')
                <p class="pf-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit" class="pf-btn pf-btn--lg">Kirim Pesan</button>
        </div>
    </form>
</div>
@endsection
