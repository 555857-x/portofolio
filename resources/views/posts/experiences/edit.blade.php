@extends('layouts.app')

@section('title', 'Edit Pengalaman')

@section('content')
<section style="max-width: 600px; min-height: 500px; margin: 40px auto; padding: 0 20px;">
    <h1>Edit Pengalaman</h1>

    <form action="{{ route('post.experiences.update', $experience) }}" method="POST" class="card card-body">
        @method('PUT')
        @include('posts.experiences.form')
    </form>
</section>
@endsection
