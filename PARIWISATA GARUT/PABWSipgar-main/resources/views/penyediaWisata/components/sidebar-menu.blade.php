{{-- Pedagang Sidebar Menu --}}
<li>
    <a href="{{ route('penyediaWisata.dashboard') }}" class="sidebar-link {{ request()->routeIs('pedagang.dashboard') ? 'active' : '' }}">
        <span class="sidebar-link-icon"></span>
        <span>Dashboard</span>
    </a>
</li>
<li>
    <a href="{{ route('penyediaWisata.manage.index') }}" class="sidebar-link {{ request()->routeIs('pedagang.products.*') ? 'active' : '' }}">
        <span class="sidebar-link-icon">📦</span>
        <span>Daftar Wisata</span>
    </a>
</li>
<li>
    <a href="{{ route('penyediaWisata.orders.index') }}" class="sidebar-link {{ request()->routeIs('pedagang.orders.*') ? 'active' : '' }}">
        <span class="sidebar-link-icon">📋</span>
        <span>Pesanan</span>
    </a>
</li>
<li>
    <a href="#" class="sidebar-link {{ request()->routeIs('pedagang.reviews.*') ? 'active' : '' }}">
        <span class="sidebar-link-icon">⭐</span>
        <span>Ulasan</span>
    </a>
</li>
<li>
    <a href="#" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <span class="sidebar-link-icon">👤</span>
        <span>Akun</span>
    </a>
</li>
