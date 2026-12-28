@can('update', $post)
    <div class="d-flex gap-2 mb-3">
        <a class="btn btn-sm btn-outline-dark" href="{{ route('posts.edit', $post) }}">Edit</a>
        <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Delete</button>
        </form>
    </div>
@endcan
