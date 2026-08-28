<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    private $posts = [
        ['id' => 1, 'title' => 'Getting Started with Laravel', 'content' => 'Introduction to MVC and routing.'],
        ['id' => 2, 'title' => 'Mastering Blade Templates', 'content' => 'Layouts, partials, and components in depth.'],
        ['id' => 3, 'title' => 'Understanding Middleware', 'content' => 'Protecting routes and handling requests.']
    ];

    public function index()
    {
        return view('posts.index', [
            'pageTitle' => 'All Blog Posts',
            'posts' => $this->posts
        ]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('posts.index')->with('success', 'Post saved!');
    }

    public function show($id)
    {
        $post = collect($this->posts)->firstWhere('id', (int) $id);

        if (!$post) {
            abort(404);
        }

        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = collect($this->posts)->firstWhere('id', (int) $id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('posts.index');
    }

    public function destroy($id)
    {
        return redirect()->route('posts.index');
    }
}