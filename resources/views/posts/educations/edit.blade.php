@extends('layouts.app')

@section('title', 'Edit Pendidikan')

@section('content')
<section style="max-width: 600px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <h1>Edit Pendidikan</h1>

    <form action="{{ route('post.educations.update', $education) }}" method="POST" class="card card-body">
        @method('PUT')
        @include('posts.educations.form')
    </form>
</section>
@endsection
