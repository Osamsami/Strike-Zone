@extends('layouts.app')

@section('title', 'Search Results - Strike-Zone')

@section('content')
<div class="container my-5">
    
    {{-- Search Header --}}
    <div class="mb-4 pb-2 border-bottom border-danger border-3">
        <h2 class="fw-bold">
            Search Results for: <span class="text-danger">"{{ $query }}"</span>
        </h2>
        <span class="text-muted">Found {{ $posts->count() }} articles</span>
    </div>

    {{-- Results Grid --}}
    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm hover-shadow">
                    <img src="{{ $post->image_url }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="mb-2">
                            <span class="badge bg-light text-danger border border-danger">{{ $post->category->name }}</span>
                        </div>
                        <h5 class="card-title fw-bold">
                            <a href="{{ route('post.show', $post->slug) }}" class="text-dark text-decoration-none stretched-link">
                                {{ Str::limit($post->title, 60) }}
                            </a>
                        </h5>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">No results found matching your query.</h4>
                <a href="{{ route('home') }}" class="btn btn-outline-danger mt-3">Back to Home</a>
            </div>
        @endforelse
    </div>
</div>
@endsection