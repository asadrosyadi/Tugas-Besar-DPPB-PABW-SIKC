<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sipgar')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f6f7fb;
        }
        footer {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 30px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom shadow-sm">
    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            SIPGAR
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">

            <!-- MENU -->
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pengunjung.wisata.index') }}">
                        Wisata
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pengunjung.penginapan.index') }}">
                        Penginapan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pengunjung.tour_guide.index') }}">
                        Tour Guide
                    </a>
                </li>
            </ul>

            <!-- AUTH -->
            <ul class="navbar-nav align-items-lg-center">

                @guest
                    <li class="nav-item me-2">
                        <a class="btn btn-primary rounded-pill px-4"
                           href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary rounded-pill px-4"
                           href="{{ route('register') }}">
                            Register
                        </a>
                    </li>
                @else
                    {{-- PESANAN BERDASARKAN ROLE --}}
                    @php
                        $role = auth()->user()->role;
                    @endphp

                    <li class="nav-item">
                        @if($role === 'pengunjung')
                            <a class="nav-link" href="{{ route('pengunjung.wisata.index') }}">Pesanan Saya</a>
                        @elseif($role === 'penyedia_wisata')
                            <a class="nav-link" href="{{ route('penyediaWisata.orders.index') }}">Pesanan</a>
                        @elseif($role === 'penyedia_penginapan')
                            <a class="nav-link" href="{{ route('penyediaPenginapan.orders.index') }}">Pesanan</a>
                        @elseif($role === 'tour_guide')
                            <a class="nav-link" href="{{ route('tourGuide.orders.index') }}">Pesanan</a>
                        @endif
                    </li>

                    <!-- USER DROPDOWN -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="#">Profile</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="py-4">
    <div class="container">
        @if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

        @yield('content')
    </div>
</main>

<!-- FOOTER -->
<footer>
    <div class="container text-center">
        <h5 class="fw-bold">Sipgar</h5>
        <small>© {{ date('Y') }} Sipgar</small>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
