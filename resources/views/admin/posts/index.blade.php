@extends('layouts.app')

@section('title', 'Manage Posts - Admin')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manage Posts</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Create New Post</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Published</th>
                    <th>Breaking</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ Str::limit($post->title, 50) }}</td>
                    <td><span class="badge bg-primary">{{ $post->category->name }}</span></td>
                    <td>{{ $post->user->name }}</td>
                    <td>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}</td>
                    <td>
                        @if($post->is_breaking)
                        <span class="badge bg-danger">Yes</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No posts found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $posts->links('pagination::bootstrap-5') }}
</div>
@endsection