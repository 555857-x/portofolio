@extends('layouts.app')

@section('title', 'Tambah Pengalaman')

@section('content')
<section style="max-width: 600px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <h1>Tambah Pengalaman</h1>

    <form action="{{ route('post.experiences.store') }}" method="POST" class="card card-body">
        @include('posts.experiences.form', ['experience' => null])
    </form>
</section>
@endsection
