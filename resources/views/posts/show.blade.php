@extends('layouts.app')

@section('title', $post->title)

@section('content')
<h1>{{ $post->title }}</h1>
<p class="text-muted">{{ $post->user->name }} | {{ $post->category->name }}</p>
@include("posts.actions")
@if ($post->image)
    <img src="{{ asset('storage/'.$post->image) }}" class="img-fluid rounded mb-3" alt="">
@endif
<p style="white-space: pre-line">{{ $post->body }}</p>

<h2 class="h4 mt-4">Comments</h2>
@forelse ($post->comments as $comment)
    <div class="card mb-2"><div class="card-body"><strong>{{ $comment->user->name }}</strong><br>{{ $comment->body }}@include("posts.comment-delete")</div></div>
@empty
    <p>No comments yet.</p>
@endforelse
@include("posts.comment-form")
@endsection
