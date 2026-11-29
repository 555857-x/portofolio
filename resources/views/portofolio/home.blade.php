@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
    <h1>Selamat Datang</h1>
    <p>Halo, saya Muhammad Ardra. Saya merupakan mahasiswa Teknologi Rekayasa Perangkat Lunak Universitas Gadjah Mada.</p>

    {{-- P13: $featured berasal dari Cache::remember('portfolio.featured', 1800, ...) --}}
    <h2 class="h4 mt-4 mb-3">Project Unggulan</h2>
    <div class="row g-4">
        @forelse ($featured as $project)
            <div class="col-md-4">
                <div class="card h-100">
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}" class="card-img-top" style="height: 160px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h3 class="h6">
                            <a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->name }}</a>
                        </h3>
                        <p class="small text-muted mb-2">{{ $project->short_description }}</p>
                        <span class="badge bg-primary">{{ $project->category?->name }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada project unggulan.</p>
        @endforelse
    </div>

    {{-- P13: $skills berasal dari Cache::remember('portfolio.skills', 3600, ...) --}}
    <h2 class="h4 mt-5 mb-3">Skills</h2>
    @foreach ($skills as $skill)
        <div class="mb-2">
            <div class="d-flex justify-content-between small">
                <span>{{ $skill->name }}</span>
                <span>{{ $skill->level }}%</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar" style="width: {{ $skill->level }}%"></div>
            </div>
        </div>
    @endforeach

    <a href="{{ route('projects') }}" class="btn btn-primary mt-4">Lihat Semua Project</a>
</section>
@endsection
