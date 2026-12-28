@can('delete', $comment)
    <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="mt-2">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-outline-danger">Delete</button>
    </form>
@endcan
