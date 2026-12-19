@extends('layouts.portfolio')

@section('title', 'Home')

@section('content')
<section class="pf-hero">
    <div class="pf-wrap pf-hero__grid">
        <div>
            <span class="pf-eyebrow">Mahasiswa TRPL · Sekolah Vokasi UGM</span>
            <h1 class="pf-hero__name">Muhammad<br>Ardra<span>.</span></h1>
            <p class="pf-hero__intro">
                Halo, saya Muhammad Ardra. Saya merupakan mahasiswa Teknologi Rekayasa Perangkat Lunak
                Universitas Gadjah Mada yang senang membangun aplikasi web dari database sampai tampilan.
            </p>
            <div class="pf-hero__actions">
                <a href="{{ route('projects') }}" class="pf-btn pf-btn--lg">Lihat Semua Project</a>
                <a href="{{ route('contact') }}" class="pf-btn pf-btn--ghost pf-btn--lg">Hubungi Saya</a>
            </div>
        </div>

        {{-- Project unggulan ditampilkan seperti output git log. --}}
        <div class="pf-log" aria-label="Project terbaru">
            <div class="pf-log__bar">
                <span>~/portfolio</span>
                <span>git log --oneline</span>
            </div>
            <div class="pf-log__body">
                @forelse ($featured as $project)
                    <div class="pf-log__row">
                        <span class="pf-log__hash">{{ substr(md5($project->slug), 0, 7) }}</span>
                        <span>{{ $project->name }}</span>
                    </div>
                @empty
                    <div class="pf-log__row">
                        <span class="pf-log__hash">0000000</span>
                        <span>initial commit</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- P13: $featured berasal dari Cache::remember('portfolio.featured', 1800, ...) --}}
<section class="pf-section">
    <div class="pf-wrap">
        <div class="pf-section__head">
            <div>
                <span class="pf-eyebrow">Pilihan</span>
                <h2 class="pf-h2">Project Unggulan</h2>
            </div>
            <a href="{{ route('projects') }}" class="pf-link">semua project &rarr;</a>
        </div>

        @if ($featured->isEmpty())
            <div class="pf-empty"><p>Belum ada project unggulan.</p></div>
        @else
            <ol class="pf-index">
                @foreach ($featured as $project)
                    @include('portofolio.partials.project-row', ['project' => $project, 'number' => $loop->iteration])
                @endforeach
            </ol>
        @endif
    </div>
</section>

{{-- P13: $skills berasal dari Cache::remember('portfolio.skills', 3600, ...) --}}
<section class="pf-section">
    <div class="pf-wrap">
        <span class="pf-eyebrow">Kemampuan</span>
        <h2 class="pf-h2">Skills</h2>

        <div class="pf-skills">
            @foreach ($skills as $skill)
                <div>
                    <div class="pf-skill__top">
                        <span>{{ $skill->name }}</span>
                        <span>{{ $skill->level }}%</span>
                    </div>
                    <div class="pf-skill__bar" role="progressbar" aria-label="{{ $skill->name }}"
                         aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100">
                        <span style="width: {{ $skill->level }}%"></span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
