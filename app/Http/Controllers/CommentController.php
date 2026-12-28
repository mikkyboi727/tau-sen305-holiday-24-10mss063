<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        abort_unless($post->status === 'published' || $post->user_id === $request->user()->id, 404);

        $data = $request->validate(['body' => 'required|string|max:1000']);

        $comment = new Comment($data);
        $comment->post_id = $post->id;
        $comment->user_id = $request->user()->id;
        $comment->save();

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
