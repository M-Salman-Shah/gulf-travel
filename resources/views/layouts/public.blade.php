<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Gulf Travelers – Visa & Travel Agency Portal')</title>
    <meta name="description" content="@yield('meta_description','All-in-one portal for travel agencies: clients, invoices, payments, and traveler management.')">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('storage/images/logos/gulf-travel.png') }}">
    <style>
        .hero { background: radial-gradient(1200px 600px at 20% 10%, #e8f3ff, transparent), #ffffff; }
        .nav-link.active { font-weight: 600; }
        .shadow-soft { box-shadow: 0 10px 25px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('public.home') }}">
            <img src="{{ asset('storage/images/logos/gulf-travel.png') }}" alt="Gulf Travelers" height="31" class="me-2">
            <span class="fw-semibold">Gulf Travelers</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="publicNav" class="collapse navbar-collapse">
            @php $cur = Route::currentRouteName(); @endphp
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ $cur==='public.home'?'active':'' }}" href="{{ route('public.home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ $cur==='public.pricing'?'active':'' }}" href="{{ route('public.pricing') }}">Pricing</a></li>
                <li class="nav-item"><a class="nav-link {{ $cur==='public.about'?'active':'' }}" href="{{ route('public.about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ $cur==='public.contact'?'active':'' }}" href="{{ route('public.contact') }}">Contact</a></li>
            </ul>
            <div class="ms-lg-3 mt-2 mt-lg-0">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Start Free</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('content')

<footer class="py-5 border-top mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h6 class="fw-bold">Gulf Travelers</h6>
                <p class="text-muted mb-1">Smart portal for travel agencies in the Gulf.</p>
                <small class="text-muted">© {{ date('Y') }} Gulf Travelers. All rights reserved.</small>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold">Product</h6>
                <ul class="list-unstyled">
                    <li><a class="text-decoration-none text-muted" href="{{ route('public.pricing') }}">Pricing</a></li>
                    <li><a class="text-decoration-none text-muted" href="{{ route('public.about') }}">About</a></li>
                    <li><a class="text-decoration-none text-muted" href="{{ route('public.contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold">Contact</h6>
                <ul class="list-unstyled text-muted">
                    <li>support@gulftravelers.com</li>
                    <li>+971 55 000 0000</li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold">Get Started</h6>
                <p class="text-muted">Onboard your agency in minutes.</p>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Create Account</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
