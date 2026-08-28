@extends('layouts.app')

@section('title', $post['title'])

@section('content')
    <div class="card">
        <h1>{{ $post['title'] }}</h1>
        <p>{{ $post['content'] }}</p>
        <p><a href="{{ route('posts.index') }}" style="color: #2563eb;">&larr; Back to all posts</a></p>
    </div>
@endsection