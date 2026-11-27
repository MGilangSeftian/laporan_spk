
<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">SPK</div>

        <div class="brand-text">
            <h5>SISTEM Laporan SPK </h5>
            <small>Bps Ogan Ilir</small>
        </div>
    </div>

    <div class="sidebar-menu">

        <div class="menu-label">MENU UTAMA</div>

        @if(auth()->user()->role === 'admin')

            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <div class="menu-label mt-4">MANAJEMEN</div>

            <a href="#" class="menu-item">
                <span class="menu-icon">♙</span>
                <span>Laporan SPK</span>
            </a>

        @elseif(auth()->user()->role === 'petugas')

            <a href="{{ route('petugas.dashboard') }}"
               class="menu-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

        @endif

    </div>

    <div class="sidebar-bottom">
        <small>© {{ date('Y') }} Sistem Tata Usaha</small>
    </div>

</aside>
