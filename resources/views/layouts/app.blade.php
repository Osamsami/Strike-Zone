<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Strike-Zone News')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Strike-Zone Red & White Theme --- */
        :root {
            --primary-red: #bc0909ff; /* News Channel Red */
            --dark-red: #6f0d0dff;
        }

        body {
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar Design */
        .navbar-custom {
            background-color: white;
            border-top: 4px solid var(--primary-red);
            border-bottom: 2px solid var(--primary-red);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            color: var(--primary-red) !important;
            font-weight: 900;
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-style: italic;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 600;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .nav-link:hover {
            color: var(--primary-red) !important;
        }

        .btn-red {
            background-color: var(--primary-red);
            color: white;
            border: none;
        }
        .btn-red:hover {
            background-color: var(--dark-red);
            color: white;
        }

        /* Flash Messages */
        .alert-fixed {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }
        
        /* Footer */
        footer {
            margin-top: auto;
            background-color: #222;
            color: white;
            border-top: 4px solid var(--primary-red);
        }
        
        .content-wrapper {
            flex: 1;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fa-solid fa-newspaper me-2"></i>STRIKE-ZONE
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    
                    @if(isset($categories))
                        @foreach($categories as $cat)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a>
                            </li>
                        @endforeach
                    @else
                        <li class="nav-item"><a class="nav-link" href="#">Politics</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Sports</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Tech</a></li>
                    @endif
                </ul>

                <div class="d-flex align-items-center">
                    
                    <form action="{{ route('search') }}" method="GET" class="d-flex me-3">
                        <div class="input-group input-group-sm">
                            <input class="form-control border-danger" type="search" name="query" placeholder="Search news..." required>
                            <button class="btn btn-danger text-white" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-red btn-sm dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user me-1"></i> {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->role == 1)
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-danger fw-bold">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-sm btn-red fw-bold">Register</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="content-wrapper">
        @yield('content')
    </div>

    <footer class="py-4 text-center mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h5 class="text-danger fw-bold">STRIKE-ZONE</h5>
                    <p class="small text-muted mb-2">Bringing you the latest headlines from around the globe.</p>
                    <p class="mb-0 text-secondary">&copy; {{ date('Y') }} Strike-Zone News. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>