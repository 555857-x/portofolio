@extends('layouts.portfolio')

@section('title', $project->name)

@section('content')
<article class="pf-pagehead">
    <div class="pf-wrap">
        <a href="{{ route('projects') }}" class="pf-back">&larr; Semua Project</a>

        <span class="pf-eyebrow">{{ $project->category?->name ?? 'Project' }}</span>
        <h1 class="pf-h1">{{ $project->name }}</h1>
        @if ($project->short_description)
            <p class="pf-lead">{{ $project->short_description }}</p>
        @endif

        @if ($project->thumbnail)
            <div class="pf-detail__cover">
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}">
            </div>
        @endif

        <div class="pf-detail">
            <div>
                <div class="pf-prose">{!! nl2br(e($project->description)) !!}</div>

                <section class="pf-section" style="padding-bottom: 0;">
                    <h2 class="pf-h2">Gallery</h2>
                    @if ($project->images->isEmpty())
                        <p class="pf-muted">Belum ada gambar gallery.</p>
                    @else
                        <div class="pf-gallery">
                            @foreach ($project->images as $img)
                                <figure>
                                    <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->name }}" loading="lazy">
                                    @if ($img->caption)
                                        <figcaption>{{ $img->caption }}</figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <aside>
                <dl class="pf-facts">
                    <div>
                        <dt>Kategori</dt>
                        <dd>{{ $project->category?->name ?? '-' }}</dd>
                    </div>
                    {{-- field khusus domain: project_date --}}
                    <div>
                        <dt>Tanggal</dt>
                        <dd>{{ $project->project_date?->format('d M Y') ?? '-' }}</dd>
                    </div>
                    @if ($project->technologies->isNotEmpty())
                        <div>
                            <dt>Technology</dt>
                            <dd>
                                @foreach ($project->technologies as $tech)
                                    <span class="pf-tag">{{ $tech->name }}</span>
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>

                {{-- P11: tombol project_url dan repository_url. --}}
                <div class="pf-detail__links">
                    @if ($project->project_url)
                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="pf-btn">Lihat Project &nearr;</a>
                    @endif
                    @if ($project->repository_url)
                        <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="pf-btn pf-btn--ghost">Repository &nearr;</a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</article>
@endsection
