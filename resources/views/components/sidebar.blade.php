<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">
            <span class="brand-icon-main">B-MAX</span>
            <span class="brand-icon-sub">BPS</span>
        </div>

        <div class="brand-text">
            <h5>BPS Maxsimum Monitoring Sistem</h5>
            <small>Bps Ogan Ilir</small>
        </div>
    </div>

    <div class="sidebar-menu">

        <div class="menu-label">MENU UTAMA</div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-speedometer2"></i></span>
                <span>Dashboard</span>
            </a>
        @elseif(auth()->user()->role === 'petugas')
            <a href="{{ route('petugas.dashboard') }}"
               class="menu-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-speedometer2"></i></span>
                <span>Dashboard</span>
            </a>
        @endif

        @if(in_array(auth()->user()->role, ['admin', 'petugas']))
            <div class="menu-label mt-4">MANAJEMEN</div>
            
            <a href="{{ route('laporan-spk.index') }}"
               class="menu-item {{ request()->routeIs('laporan-spk.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-file-earmark-text"></i></span>
                <span>Laporan SPK</span>
            </a>
        @endif

    </div>

    <div class="sidebar-bottom">
        <small>© {{ date('Y') }} BPS Maxsimum Monitoring Sistem</small>
    </div>

</aside>