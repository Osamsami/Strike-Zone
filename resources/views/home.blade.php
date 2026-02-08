@extends('layouts.app')

@section('title', 'Home - Strike-Zone News')

@section('content')

{{-- 1. HERO SLIDER SECTION --}}
@if($sliderPosts->count() > 0)
<div class="container mb-4">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner rounded shadow-sm">
            @foreach($sliderPosts as $key => $post)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ $post->image_url }}" class="d-block w-100" alt="{{ $post->title }}" style="height: 450px; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 p-3 rounded">
                        <span class="badge bg-danger mb-2">{{ $post->category->name ?? 'News' }}</span>
                        <h3 class="fw-bold"><a href="{{ route('post.show', $post->slug) }}" class="text-white text-decoration-none">{{ $post->title }}</a></h3>
                    </div>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
@endif

{{-- 2. BREAKING NEWS TICKER --}}
<div class="container mb-4">
    <div class="d-flex align-items-center bg-white border shadow-sm rounded overflow-hidden">
        <div class="bg-danger text-white px-3 py-2 fw-bold text-uppercase" style="white-space: nowrap;">
            <i class="fa-solid fa-bolt me-1"></i> Breaking
        </div>
        <div class="flex-grow-1 overflow-hidden position-relative" style="height: 40px;">
            <div class="position-absolute w-100 h-100 d-flex align-items-center" style="animation: ticker 20s linear infinite; white-space: nowrap;">
                @foreach($breakingNews as $news)
                    <a href="{{ route('post.show', $news->slug) }}" class="text-dark text-decoration-none me-5">
                        <span class="text-danger fw-bold">•</span> {{ $news->title }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- 3. LIVE TV & LATEST NEWS --}}
<div class="container mb-5">
    <div class="row g-4">
        {{-- Left: Live TV --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-2 border-danger">
                    <h5 class="m-0 fw-bold text-danger"><i class="fa-solid fa-tv me-2"></i>Live Transmission</h5>
                </div>
                <div class="card-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/2bwJxMlJoA8?autoplay=1&mute=1" title="Live TV" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Latest News Sidebar --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-danger text-white">
                    <h5 class="m-0 fw-bold">Latest Updates</h5>
                </div>
                <div class="list-group list-group-flush overflow-auto" style="max-height: 450px;">
                    @foreach($latestNews as $post)
                        <a href="{{ route('post.show', $post->slug) }}" class="list-group-item list-group-item-action d-flex align-items-start py-3">
                            <img src="{{ $post->image_url }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.95rem;">{{ Str::limit($post->title, 50) }}</h6>
                                <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $post->created_at->diffForHumans() }}</small>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 4. MAIN NEWS GRID --}}
<div class="container mb-5">
    <h3 class="border-start border-5 border-danger ps-3 mb-4 fw-bold">More News</h3>
    <div class="row g-4">
        @foreach($mainFeedPosts as $post)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                    <img src="{{ $post->image_url }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="mb-2">
                            <span class="badge bg-light text-danger border border-danger">{{ $post->category->name ?? 'General' }}</span>
                        </div>
                        <h5 class="card-title fw-bold">
                            <a href="{{ route('post.show', $post->slug) }}" class="text-dark text-decoration-none stretched-link">
                                {{ Str::limit($post->title, 60) }}
                            </a>
                        </h5>
                        <p class="card-text text-muted small">{{ Str::limit(strip_tags($post->content), 80) }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-muted small">
                        <i class="far fa-calendar-alt me-1"></i> {{ $post->published_at->format('M d, Y') }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Custom CSS for Ticker Animation --}}
<style>
@keyframes ticker {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    transition: all 0.3s ease;
}
</style>
@endsection