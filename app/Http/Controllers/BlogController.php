<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->published()->latest('published_at')->paginate(9);

        return view('site.blog.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        // Los borradores solo los ven los usuarios del panel (vista previa).
        abort_unless($post->isPublished() || auth()->check(), 404);

        $related = Post::query()->published()->whereKeyNot($post->id)->latest('published_at')->limit(3)->get();

        return view('site.blog.show', compact('post', 'related'));
    }
}
