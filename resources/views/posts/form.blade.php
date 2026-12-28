@extends('layouts.app')

@section('content')
<h1 class="h3">{{ $post->exists ? 'Edit post' : 'New post' }}</h1>
<form enctype="multipart/form-data" method="POST" action="{{ $post->exists ? route('posts.update', $post) : route('posts.store') }}">
    @csrf
    @if ($post->exists) @method('PUT') @endif
    <input name="title" value="{{ old('title', $post->title) }}" class="form-control mb-2" placeholder="Title">
    <select name="category_id" class="form-select mb-2">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <textarea name="body" rows="8" class="form-control mb-2" placeholder="Write your post">{{ old('body', $post->body) }}</textarea>
    <select name="status" class="form-select mb-2">
        <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
        <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
    </select>
    <label class="form-label">Picture (max 2 MB)</label>
    <input type="file" name="image" accept="image/*" class="form-control mb-2">
    <button class="btn btn-dark">Save</button>
</form>
@endsection
