{{-- Satu baris project. $number = nomor urut tampilan (01, 02, ...). --}}
<li class="pf-row">
    <div class="pf-row__num" aria-hidden="true">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</div>

    <div>
        <h3 class="pf-row__title">
            <a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
        </h3>

        @if ($project->short_description)
            <p class="pf-row__desc">{{ $project->short_description }}</p>
        @endif

        <div class="pf-meta">
            @if ($project->category)
                <span class="pf-meta__cat">{{ $project->category->name }}</span>
            @endif
            {{-- field khusus domain: project_date --}}
            @if ($project->project_date)
                <span>{{ $project->project_date->format('d M Y') }}</span>
            @endif
            @foreach ($project->technologies as $tech)
                <span class="pf-tag">{{ $tech->name }}</span>
            @endforeach
        </div>
    </div>

    <div class="pf-row__media">
        @if ($project->thumbnail)
            <div class="pf-thumb">
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}" loading="lazy">
            </div>
        @else
            {{-- Belum ada thumbnail: tampilkan inisial project, bukan kotak abu-abu kosong. --}}
            <div class="pf-thumb pf-thumb--empty" aria-hidden="true">
                <span class="pf-thumb__file">{{ $project->slug }}</span>
                <span class="pf-thumb__initials">{{ collect(explode(' ', $project->name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>
            </div>
        @endif
    </div>
</li>
