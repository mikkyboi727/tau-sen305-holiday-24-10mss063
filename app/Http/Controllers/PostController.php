<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::published()
            ->with(['user', 'category'])
            ->when($request->query('category'), fn ($q, $slug) =>
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($request->query('search'), fn ($q, $term) =>
                $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
                    ->orWhere('body', 'like', "%{$term}%")))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('posts.index', ['posts' => $posts, 'categories' => Category::orderBy('name')->get()]);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' || $post->user_id === auth()->id(), 404);

        return view('posts.show', ['post' => $post->load(['user', 'category', 'comments.user'])]);
    }
}
