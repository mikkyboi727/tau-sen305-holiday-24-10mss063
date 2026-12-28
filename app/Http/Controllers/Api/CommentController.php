<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        abort_unless($post->status === 'published' || $post->user_id === $request->user()->id, 404);

        $comment = new Comment($request->validate(['body' => 'required|string|max:1000']));
        $comment->post_id = $post->id;
        $comment->user_id = $request->user()->id;
        $comment->save();

        return (new CommentResource($comment))->response()->setStatusCode(201);
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return response()->json(['message' => 'Comment deleted.']);
    }
}
