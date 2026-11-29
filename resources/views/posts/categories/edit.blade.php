@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<section style="max-width: 600px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <h1>Edit Kategori</h1>

    <form action="{{ route('post.categories.update', $category) }}" method="POST" class="card card-body">
        @method('PUT')
        @include('posts.categories.form')
    </form>
</section>
@endsection
