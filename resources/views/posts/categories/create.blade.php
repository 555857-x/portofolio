@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<section style="max-width: 600px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <h1>Tambah Kategori</h1>

    <form action="{{ route('post.categories.store') }}" method="POST" class="card card-body">
        @include('posts.categories.form', ['category' => null])
    </form>
</section>
@endsection
