<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Marketplace Katering')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #fff; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">Marketplace Katering</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                    <ul class="navbar-nav me-auto">
                        @if(Auth::user()->role === 'merchant')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('merchant.orders.*') ? 'active' : '' }}" href="{{ route('merchant.orders.index') }}">Daftar Order</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('merchant.menus.*') ? 'active' : '' }}" href="{{ route('merchant.menus.index') }}">Kelola Menu</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('merchant.profile.*') ? 'active' : '' }}" href="{{ route('merchant.profile.edit') }}">Profil Katering</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.marketplace') ? 'active' : '' }}" href="{{ route('customer.marketplace') }}">Cari Katering</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}" href="{{ route('customer.orders.index') }}">Pesanan Saya</a>
                            </li>
                        @endif
                    </ul>

                    <div class="d-flex align-items-center text-white gap-3">
                        <span class="small">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
