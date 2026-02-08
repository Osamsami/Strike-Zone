@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-dark text-white text-center py-4">
                    <h3 class="mb-0">👤 My Profile</h3>
                </div>
                
                <div class="card-body text-center p-5">
                    <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=random&size=150" 
                         class="rounded-circle mb-3 shadow border border-3 border-white">
                    
                    <h2 class="fw-bold">{{ $user->name }}</h2>
                    <p class="text-muted mb-4">{{ $user->email }}</p>

                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-secondary p-2">Visitor Account</span>
                        <span class="badge bg-info p-2">Joined: {{ $user->created_at->format('d M, Y') }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-dark px-4">Logout</button>
                        </form>

                        <form action="{{ route('profile.delete') }}" method="POST" onsubmit="return confirm('Are you sure? This cannot be undone!');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger px-4">Delete Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection