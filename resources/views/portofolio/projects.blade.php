@extends('layouts.portfolio')

@section('title', 'Projects')

@section('content')
<section class="pf-pagehead">
    <div class="pf-wrap">
        <span class="pf-eyebrow">Arsip</span>
        <h1 class="pf-h1">Projects</h1>
        <p class="pf-lead">Kumpulan project yang pernah saya kerjakan. Cari berdasarkan nama, saring per kategori atau technology, lalu urutkan.</p>

        {{-- Form GET: parameter masuk ke URL. Nilai lama dipertahankan dengan request(). --}}
        <form method="GET" action="{{ route('projects') }}" class="pf-filter" role="search">
            <div class="pf-field">
                <label for="search">Cari</label>
                <input id="search" name="search" value="{{ request('search') }}" class="pf-input" placeholder="Nama atau deskripsi project">
            </div>
            <div class="pf-field">
                <label for="category">Kategori</label>
                <select id="category" name="category" class="pf-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            {{-- Latihan: dropdown filter technology. --}}
            <div class="pf-field">
                <label for="technology">Technology</label>
                <select id="technology" name="technology" class="pf-select">
                    <option value="">Semua technology</option>
                    @foreach ($technologies as $t)
                        <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pf-field">
                <label for="sort">Urutkan</label>
                <select id="sort" name="sort" class="pf-select">
                    <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                    <option value="az" @selected(in_array(request('sort'), ['az', 'judul']))>Judul A-Z</option>
                    <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal Project</option>
                </select>
            </div>
            <div class="pf-filter__actions">
                <button class="pf-btn">Cari</button>
                <a href="{{ route('projects') }}" class="pf-btn pf-btn--ghost">Reset</a>
            </div>
        </form>

        {{-- Latihan: jumlah hasil dari total() paginator. --}}
        <p class="pf-count pf-mono pf-muted">{{ $projects->total() }} hasil ditemukan</p>

        @if ($projects->isEmpty())
            <div class="pf-empty">
                <p>Tidak ada project yang cocok.</p>
                <a href="{{ route('projects') }}" class="pf-link">hapus semua filter &rarr;</a>
            </div>
        @else
            <ol class="pf-index">
                @foreach ($projects as $project)
                    @include('portofolio.partials.project-row', ['project' => $project, 'number' => $projects->firstItem() + $loop->index])
                @endforeach
            </ol>
        @endif

        {{-- withQueryString() di controller membuat link halaman 2 tetap membawa search/filter. --}}
        {{ $projects->links('partials.pagination') }}
    </div>
</section>
@endsection
