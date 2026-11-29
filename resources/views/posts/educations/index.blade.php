@extends('layouts.app')

@section('title', 'Pendidikan')

@section('content')
<section style="max-width: 900px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Pendidikan</h1>
        <a href="{{ route('post.educations.create') }}" class="btn btn-primary">Tambah Pendidikan</a>
    </div>

    @include('partials.flash')

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Institusi</th>
                <th>Jurusan</th>
                <th>Periode</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($educations as $education)
                <tr>
                    <td>{{ $education->institution }}</td>
                    <td>{{ $education->major ?? '-' }}</td>
                    <td>{{ $education->period }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('post.educations.edit', $education) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('post.educations.destroy', $education) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">Belum ada data pendidikan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('post.dashboard.index') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</section>
@endsection
