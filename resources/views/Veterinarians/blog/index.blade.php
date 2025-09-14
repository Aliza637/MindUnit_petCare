@extends('Veterinarians.master')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Blogs List</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('blogs.create') }}" class="btn btn-warning">Create Blog</a>
    </div>

    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Image</th>
                <th>Author</th>
                <th>Content</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $blog)
            <tr>
                <td>{{ $blog->id }}</td>
                <td>{{ $blog->title }}</td>
                <td>
                    @if($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}" width="150">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </td>
                <td>{{ $blog->author }}</td>
                <td>{{ Str::limit($blog->content, 50) }}</td>
                <td>
                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this blog?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-muted">No blogs available.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
