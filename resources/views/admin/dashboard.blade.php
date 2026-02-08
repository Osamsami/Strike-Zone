@extends('layouts.app')

@section('title', 'Admin Dashboard - Strike-Zone')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Admin Dashboard</h1>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Manage Posts</h5>
                    <p class="card-text">Create, edit, and delete news posts</p>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-light">Go to Posts</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Manage Categories</h5>
                    <p class="card-text">Create and manage news categories</p>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Go to Categories</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">View Website</h5>
                    <p class="card-text">See the public frontend</p>
                    <a href="{{ route('home') }}" class="btn btn-light">View Site</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection