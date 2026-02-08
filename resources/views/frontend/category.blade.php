@extends('layouts.app')

@section('title', $category->name . ' - Strike-Zone News')

@section('content')
<div class="container my-5">
    
    {{-- Category Header --}}
    <div class="border-bottom border-3 border-danger mb-4 pb-2 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold text-uppercase m-0">
            <span class="text-danger">Category:</span> {{ $category->name }}
        </h2>
        <span class="badge bg-dark">{{ $posts->total() }} Articles</span>
    </div>

    {{-- News Grid --}}
    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm hover-shadow">
                    <img src="{{ $post->image_url }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <a href="{{ route('post.show', $post->slug) }}" class="text-dark text-decoration-none stretched-link">
                                {{ Str::limit($post->title, 60) }}
                            </a>
                        </h5>
                        <p class="card-text text-muted small">{{ Str::limit(strip_tags($post->content), 90) }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-muted small d-flex justify-content-between">
                        <span><i class="far fa-user me-1"></i> {{ $post->user->name ?? 'Editor' }}</span>
                        <span><i class="far fa-clock me-1"></i> {{ $post->published_at->format('M d') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="text-muted">
                    <i class="fa-regular fa-newspaper fa-3x mb-3"></i>
                    <h4>No news found in this category yet.</h4>
                    <a href="{{ route('home') }}" class="btn btn-outline-danger mt-2">Go Back Home</a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    transition: all 0.3s ease;
}
</style>
@endsection