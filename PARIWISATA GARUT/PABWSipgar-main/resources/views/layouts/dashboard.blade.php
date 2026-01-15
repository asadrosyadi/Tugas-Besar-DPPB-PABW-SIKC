<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid #dee2e6;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #495057;
            border-radius: 8px;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #e7f1ff;
            color: #0d6efd;
        }

        /* CONTENT */
        .content {
            margin-left: 260px; /* WAJIB */
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }
    </style>

    @yield('styles')
</head>

<body>

{{-- SIDEBAR --}}
<aside class="sidebar p-3 d-none d-lg-flex flex-column">
    <div class="mb-4 text-center">
        <h5 class="text-primary fw-bold mb-0">🌴 Penyedia Wisata</h5>
        <small class="text-muted">Panel Mitra</small>
    </div>

    <ul class="nav flex-column">
        @if(auth()->user()->role === 'penyedia_wisata')
         <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('penyediaWisata.dashboard') ? 'active' : '' }}"
               href="{{ route('penyediaWisata.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('penyediaWisata.manage.*') ? 'active' : '' }}"
               href="{{ route('penyediaWisata.manage.index') }}">
                <i class="bi bi-map me-2"></i> Wisata
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('penyediaWisata.orders.*') ? 'active' : '' }}"
               href="{{ route('penyediaWisata.orders.index') }}">
                <i class="bi bi-bag-check me-2"></i> Pesanan
            </a>
        </li>
        @elseif (auth()->user()->role === 'penyedia_penginapan')
         <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('penyediaPenginapan.dashboard') ? 'active' : '' }}"
               href="{{ route('penyediaPenginapan.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('penyediaPenginapan.manage.*') ? 'active' : '' }}"
               href="{{ route('penyediaPenginapan.manage.index') }}">
                <i class="bi bi-map me-2"></i> Wisata
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('penyediaPenginapan.orders.*') ? 'active' : '' }}"
               href="{{ route('penyediaPenginapan.orders.index') }}">
                <i class="bi bi-bag-check me-2"></i> Pesanan
            </a>
        </li>
        @elseif (auth()->user()->role === 'tour_guide')
         <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tourGuide.dashboard') ? 'active' : '' }}"
               href="{{ route('tourGuide.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tourGuide.guides.*') ? 'active' : '' }}"
               href="{{ route('tourGuide.guides.index') }}">
                <i class="bi bi-map me-2"></i> Wisata
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tourGuide.orders.*') ? 'active' : '' }}"
               href="{{ route('tourGuide.orders.index') }}">
                <i class="bi bi-bag-check me-2"></i> Pesanan
            </a>
        </li>
        @endif
       
    </ul>

    <div class="mt-auto">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-4"></i>
            <div>
                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                <small class="text-muted">Penyedia Wisata</small>
            </div>
        </div>
    </div>
</aside>

{{-- CONTENT --}}
<div class="content">

    {{-- TOPBAR --}}
    <div class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0">@yield('page_title')</h5>
            <small class="text-muted">@yield('page_subtitle')</small>
        </div>

        <div>
            @yield('header_actions')
        </div>
    </div>

    {{-- PAGE CONTENT --}}
    <div class="p-4">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
