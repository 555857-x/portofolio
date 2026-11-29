@extends('layouts.app')

@section('title', 'Education')

@section('content')
<section style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
    <h1>Pendidikan</h1>

    {{-- P13 Latihan 1: $educations berasal dari Cache::remember('portfolio.educations', ...) --}}
    @forelse ($educations as $education)
        <div class="card card-body mb-3">
            <div class="d-flex justify-content-between">
                <strong>{{ $education->institution }}</strong>
                <span class="text-muted small">{{ $education->period }}</span>
            </div>
            @if ($education->major)
                <div class="small">{{ $education->major }}</div>
            @endif
        </div>
    @empty
        <p class="text-muted">Belum ada data pendidikan.</p>
    @endforelse
</section>
@endsection
