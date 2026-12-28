@extends('layouts.app')

@section('content')
<form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
    <div class="col-md-6"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search posts"></div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100">Search</button></div>
</form>

@forelse ($posts as $post)
    <div class="card mb-3">
        @if ($post->image)
            <img src="{{ asset('storage/'.$post->image) }}" class="card-img-top" style="max-height:250px;object-fit:cover" alt="">
        @endif
        <div class="card-body">
            <h2 class="h5"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
            <p class="text-muted small">{{ $post->user->name }} | {{ $post->category->name }} | {{ $post->published_at?->format('d M Y') }}</p>
            <p class="mb-0">{{ Str::limit($post->body, 150) }}</p>
        </div>
    </div>
@empty
    <p>No posts found.</p>
@endforelse

{{ $posts->links('pagination::bootstrap-5') }}
@endsection
