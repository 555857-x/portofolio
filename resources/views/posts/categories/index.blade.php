@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<section style="max-width: 800px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Kategori</h1>
        <a href="{{ route('post.categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
    </div>

    @include('partials.flash')

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Slug</th>
                <th>Jumlah Project</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>{{ $category->projects_count }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('post.categories.edit', $category) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('post.categories.destroy', $category) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('post.dashboard.index') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</section>
@endsection
