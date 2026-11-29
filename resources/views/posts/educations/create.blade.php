@extends('layouts.app')

@section('title', 'Tambah Pendidikan')

@section('content')
<section style="max-width: 600px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <h1>Tambah Pendidikan</h1>

    <form action="{{ route('post.educations.store') }}" method="POST" class="card card-body">
        @include('posts.educations.form', ['education' => null])
    </form>
</section>
@endsection
