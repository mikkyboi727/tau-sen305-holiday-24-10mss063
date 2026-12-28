@extends('layouts.app')

@section('content')
<h1 class="h3">My posts</h1>
@forelse ($posts as $post)
    <div class="card mb-2"><div class="card-body">
        <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
        <span class="badge text-bg-secondary">{{ $post->status }}</span>
    </div></div>
@empty
    <p>You have no posts yet.</p>
@endforelse
{{ $posts->links('pagination::bootstrap-5') }}
@endsection
