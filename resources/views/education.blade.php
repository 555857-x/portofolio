@extends('layouts.portfolio')

@section('title', 'Education')

@section('content')
<section class="pf-pagehead">
    <div class="pf-wrap">
        <span class="pf-eyebrow">Riwayat</span>
        <h1 class="pf-h1">Pendidikan</h1>
    </div>
</section>

{{-- P13 Latihan 1: $educations berasal dari Cache::remember('portfolio.educations', ...) --}}
<section class="pf-section">
    <div class="pf-wrap">
        @if ($educations->isEmpty())
            <p class="pf-muted">Belum ada data pendidikan.</p>
        @else
            <ol class="pf-timeline">
                @foreach ($educations as $education)
                    <li>
                        <span class="pf-timeline__period">{{ $education->period }}</span>
                        <div>
                            <h3>{{ $education->institution }}</h3>
                            @if ($education->major)
                                <p class="pf-timeline__sub">{{ $education->major }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</section>
@endsection
