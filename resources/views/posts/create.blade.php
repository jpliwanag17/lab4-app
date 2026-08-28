@extends('layouts.app')

@section('title', 'Create New Post')

@section('content')
    <h1>Create Post</h1>
    <div class="card">
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom: 0.25rem;">Title</label>
                <input type="text" name="title" style="width: 100%; padding: 0.4rem; box-sizing: border-box;" required>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom: 0.25rem;">Content</label>
                <textarea name="content" rows="4" style="width: 100%; padding: 0.4rem; box-sizing: border-box;" required></textarea>
            </div>
            <button type="submit" class="btn">Save Post</button>
        </form>
    </div>
@endsection