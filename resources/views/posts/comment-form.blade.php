@auth
    <form method="POST" action="{{ route('comments.store', $post) }}" class="my-3">
        @csrf
        <textarea name="body" class="form-control mb-2" placeholder="Write a comment">{{ old('body') }}</textarea>
        <button class="btn btn-dark">Post comment</button>
    </form>
@else
    <p><a href="{{ route('login') }}">Log in</a> to comment.</p>
@endauth
