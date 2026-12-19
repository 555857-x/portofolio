@extends('layouts.portfolio')

@section('title', 'About')

@section('content')
<section class="pf-pagehead">
    <div class="pf-wrap">
        <span class="pf-eyebrow">Tentang</span>
        <h1 class="pf-h1">Tentang Saya</h1>
        <p class="pf-lead">
            Saya adalah mahasiswa yang tertarik mempelajari pemrograman web
            dan pengembangan perangkat lunak.
        </p>
    </div>
</section>

{{-- P13 Latihan 1: $experiences berasal dari Cache::remember('portfolio.experiences', ...) --}}
<section class="pf-section">
    <div class="pf-wrap">
        <h2 class="pf-h2">Pengalaman</h2>
        @if ($experiences->isEmpty())
            <p class="pf-muted">Belum ada data pengalaman.</p>
        @else
            <ol class="pf-timeline">
                @foreach ($experiences as $experience)
                    <li>
                        <span class="pf-timeline__period">{{ $experience->period }}</span>
                        <div>
                            <h3>{{ $experience->position }}</h3>
                            <p class="pf-timeline__sub">{{ $experience->company }}</p>
                            @if ($experience->description)
                                <p class="pf-timeline__desc">{{ $experience->description }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</section>
@endsection
