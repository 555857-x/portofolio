@extends('layouts.app')

@section('title', 'About')

@section('content')
<section style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
    <h1>Tentang Saya</h1>

    <p>
        Saya adalah mahasiswa yang tertarik mempelajari pemrograman web
        dan pengembangan perangkat lunak.
    </p>

    {{-- P13 Latihan 1: $experiences berasal dari Cache::remember('portfolio.experiences', ...) --}}
    <h2 class="h4 mt-4 mb-3">Pengalaman</h2>
    @forelse ($experiences as $experience)
        <div class="card card-body mb-3">
            <div class="d-flex justify-content-between">
                <strong>{{ $experience->position }}</strong>
                <span class="text-muted small">{{ $experience->period }}</span>
            </div>
            <div class="text-primary small">{{ $experience->company }}</div>
            @if ($experience->description)
                <p class="small mb-0 mt-1">{{ $experience->description }}</p>
            @endif
        </div>
    @empty
        <p class="text-muted">Belum ada data pengalaman.</p>
    @endforelse
</section>
@endsection
