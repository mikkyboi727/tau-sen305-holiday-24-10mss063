<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function categories()
    {
        return CategoryResource::collection(Category::orderBy('name')->get());
    }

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
            ->paginate(10)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' || $post->user_id === auth('api')->id(), 404);

        return new PostResource($post->load(['user', 'category', 'comments.user']));
    }

    public function store(PostRequest $request)
    {
        $data = $request->safe()->except('image');
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(6));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = $request->user()->posts()->create($data);

        return (new PostResource($post))->response()->setStatusCode(201);
    }

    public function update(PostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);

        $data = $request->safe()->except('image');
        $status = $data['status'] ?? $post->status;
        $data['published_at'] = $status === 'published' ? ($post->published_at ?? now()) : null;
        $post->update($data);

        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return response()->json(['message' => 'Post deleted.']);
    }
}
