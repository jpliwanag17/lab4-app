@extends('layouts.app')

@section('title', $pageTitle)

@section('content')
    <x-alert type="info">
        Welcome to Lab 4! MVC controller data is flowing to Blade.
    </x-alert>

    <h1>{{ $pageTitle }}</h1>

    @forelse ($posts as $post)
        <div class="card">
            <h2>{{ $post['title'] }}</h2>
            <p>{{ $post['content'] }}</p>
            <a href="{{ route('posts.show', $post['id']) }}" class="btn">View Details</a>
        </div>
    @empty
        <p>No posts available.</p>
    @endforelse
@endsection