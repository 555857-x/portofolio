@extends('layouts.app')

@section('title', 'Skills')

@section('content')
<section style="max-width: 800px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Skills</h1>
        {{-- P13: tombol tambah skill (store menghapus cache portfolio.skills). --}}
        <a href="{{ route('post.skills.create') }}" class="btn btn-primary">Tambah Skill</a>
    </div>

    @include('partials.flash')

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($skills as $skill)
                <tr>
                    <td>{{ $skill->name }}</td>
                    <td>{{ $skill->level }}%</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('post.skills.edit', $skill) }}" class="btn btn-sm btn-primary">Edit</a>
                        {{-- P13: hapus skill (destroy menghapus cache portfolio.skills). --}}
                        <form action="{{ route('post.skills.destroy', $skill) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('post.dashboard.index') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</section>
@endsection
