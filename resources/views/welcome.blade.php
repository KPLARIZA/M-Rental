<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mariel Rental | Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Figtree', sans-serif;
            background: #f8fafc;
        }

        .left-panel{
            min-height:100vh;
            background:
                linear-gradient(
                    135deg,
                    rgba(79,70,229,.95),
                    rgba(147,51,234,.90)
                ),
                url('https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=1200&auto=format&fit=crop');
            background-size:cover;
            background-position:center;
            color:white;
        }

        .glass-card{
            background:#fff;
            border-radius:20px;
            padding:40px;
            box-shadow:0 20px 50px rgba(0,0,0,.12);
        }

        .brand-icon{
            width:80px;
            height:80px;
            background:rgba(255,255,255,.2);
            border-radius:20px;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:auto;
            margin-bottom:25px;
        }

        .form-control{
            border-radius:10px;
            padding:12px 15px;
        }

        .form-control:focus{
            border-color:#4f46e5;
            box-shadow:0 0 0 .2rem rgba(79,70,229,.15);
        }

        .btn-login{
            background:linear-gradient(135deg,#4f46e5,#9333ea);
            border:none;
            color:white;
            border-radius:10px;
            padding:12px;
            font-weight:600;
        }

        .btn-login:hover{
            color:white;
            opacity:.95;
        }

        .mobile-brand{
            display:none;
        }

        @media(max-width:991px){
            .left-panel{
                display:none !important;
            }

            .mobile-brand{
                display:block;
                text-align:center;
                margin-bottom:30px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row min-vh-100">

        <!-- LEFT SIDE -->
        <div class="col-lg-6 left-panel d-flex align-items-center justify-content-center">

            <div class="text-center px-5">

                <div class="brand-icon">
                    <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10
                                 10-4.48 10-10S17.52 2 12 2zm0 18
                                 c-4.41 0-8-3.59-8-8s3.59-8 8-8
                                 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6
                                 l5.25 3.15.75-1.23-4.5-2.67z"/>
                    </svg>
                </div>

                <h1 class="display-4 fw-bold mb-4">
                    Mariel Rental
                </h1>

                <p class="lead">
                    Elegant gowns for unforgettable moments.
                    Discover premium rentals crafted for weddings,
                    debuts, photoshoots, and special occasions.
                </p>

                <hr class="border-light opacity-50 my-4">

                <div class="d-flex justify-content-center gap-4">
                    <span>✓ Premium Quality</span>
                    <span>✓ Fast Service</span>
                    <span>✓ Best Prices</span>
                </div>

            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center">

            <div style="width:100%; max-width:500px;">

                <!-- MOBILE LOGO -->
                <div class="mobile-brand">
                    <h1 class="fw-bold text-primary">
                        Mariel Rental
                    </h1>
                    <p class="text-muted">
                        Elegant Gown Rental Services
                    </p>
                </div>

                <div class="glass-card">

                    @if(Auth::check())

                        <div class="text-center">

                            <div class="mb-4">
                                <svg width="80" height="80" fill="#22c55e" viewBox="0 0 24 24">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9
                                    19 21 7l-1.41-1.41z"/>
                                </svg>
                            </div>

                            <h2 class="fw-bold mb-2">
                                Welcome Back!
                            </h2>

                            <p class="text-muted mb-4">
                                {{ Auth::user()->name }}
                            </p>

                            <a href="{{ url('/dashboard') }}"
                               class="btn btn-success w-100 mb-3">
                                Go to Dashboard
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-outline-danger w-100">
                                    Sign Out
                                </button>
                            </form>

                        </div>

                    @else

                        <div class="mb-4">
                            <h2 class="fw-bold">
                                Welcome Back
                            </h2>

                            <p class="text-muted">
                                Sign in to your account to continue
                            </p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Login Failed</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.submit') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control"
                                    placeholder="name@example.com"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="••••••••"
                                    required
                                >
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="remember"
                                           id="remember">

                                    <label class="form-check-label"
                                           for="remember">
                                        Remember me
                                    </label>
                                </div>

                                @if(Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                       class="text-decoration-none">
                                        Forgot Password?
                                    </a>
                                @endif

                            </div>

                            <button type="submit"
                                    class="btn btn-login w-100">
                                Sign In
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Don't have an account?

                                <a href="{{ route('register') }}"
                                   class="text-decoration-none fw-semibold">
                                    Create one
                                </a>
                            </p>
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>