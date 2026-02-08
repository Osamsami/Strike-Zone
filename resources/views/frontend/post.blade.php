@extends('layouts.app')

@section('title', $post->title . ' - Strike-Zone')

@section('content')
<div class="container my-5">
    <div class="row">
        
        {{-- Main Article Content (Left Side) --}}
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-danger text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('category.show', $post->category->slug) }}" class="text-danger text-decoration-none">{{ $post->category->name }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Article</li>
                </ol>
            </nav>

            <h1 class="fw-bold mb-3 display-5">{{ $post->title }}</h1>
            
            <div class="d-flex align-items-center mb-4 text-muted">
                <div class="me-3">
                    <i class="fa-solid fa-user-pen text-danger me-1"></i> 
                    <strong>{{ $post->user->name ?? 'News Desk' }}</strong>
                </div>
                <div>
                    <i class="fa-regular fa-calendar-alt text-danger me-1"></i> 
                    {{ $post->published_at->format('F d, Y - h:i A') }}
                </div>
            </div>

            @if($post->image)
                <img src="{{ $post->image_url }}" class="img-fluid w-100 rounded shadow-sm mb-4" alt="{{ $post->title }}">
            @endif

            <div class="article-content fs-5 lh-lg mb-5" style="text-align: justify;">
                {!! nl2br(e($post->content)) !!}
            </div>

            {{-- Back Button --}}
            <div class="border-top pt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left me-2"></i> Back to Home</a>
            </div>
        </div>

        {{-- Sidebar (Right Side) --}}
        <div class="col-lg-4 mt-5 mt-lg-0">
            <div class="position-sticky" style="top: 100px;">
                
                {{-- Related News Widget --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h5 class="m-0 fw-bold">Related in {{ $post->category->name }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($relatedPosts as $related)
                            <a href="{{ route('post.show', $related->slug) }}" class="list-group-item list-group-item-action py-3">
                                <h6 class="mb-1 fw-bold text-dark">{{ Str::limit($related->title, 50) }}</h6>
                                <small class="text-muted">{{ $related->published_at->diffForHumans() }}</small>
                            </a>
                        @empty
                            <div class="p-3 text-muted small">No related news found.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Ad / Info Placeholder --}}
                <div class="card bg-light border-0 mt-4 p-4 text-center">
                    <h5 class="text-danger fw-bold">STRIKE-ZONE APP</h5>
                    <p class="small text-muted">Download our app for latest updates.</p>
                    <button class="btn btn-dark btn-sm">Coming Soon</button>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection