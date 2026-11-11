<!-- Sidebar -->
<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">
            <i class="bi bi-box-seam"></i>
        </span>
        <span>Spart-Track</span>
    </a>

    <div class="menu-label">Menu Utama</div>

    <nav class="sidebar-menu">
        <!-- 1. Dashboard -->
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <!-- 2. Master Data (Sparepart, Toko, Rak) -->
        <div class="nav-item-dropdown">
            @php
                $isMasterActive = request()->routeIs('spareparts.*', 'toko.*', 'rak.*');
            @endphp
            <a href="#masterDataMenu" class="nav-link d-flex justify-content-between align-items-center {{ $isMasterActive ? 'active' : '' }}" 
               data-bs-toggle="collapse" role="button" aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-database"></i>
                    <span>Master Data</span>
                </div>
                <i class="bi bi-chevron-down small transition-icon"></i>
            </a>
            <div class="collapse {{ $isMasterActive ? 'show' : '' }}" id="masterDataMenu">
                <div class="submenu-container ps-3 pt-1">
                    <a href="{{ route('spareparts.index') }}" class="nav-link sub-link py-2 {{ request()->routeIs('spareparts.*') ? 'active' : '' }}">
                        <i class="bi bi-boxes"></i>
                        <span>Sparepart</span>
                    </a>
                    <a href="{{ route('toko.index') }}" class="nav-link sub-link py-2 {{ request()->routeIs('toko.*') ? 'active' : '' }}">
                        <i class="bi bi-shop"></i>
                        <span>Toko</span>
                    </a>
                    <a href="{{ route('rak.index') }}" class="nav-link sub-link py-2 {{ request()->routeIs('rak.*') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>Rak</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 3. Transaksi -->
        <a href="{{ route('transaksi.index') }}" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>Transaksi</span>
        </a>

        <!-- 4. Laporan -->
        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan</span>
        </a>

        <!-- 5. Manajemen Pegawai (Hanya untuk Admin membuat akun pegawai) -->
        @if(auth()->check() && auth()->user()->hasRole('Admin'))
        <a href="{{ route('pegawai.index') }}" class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Manajemen Pegawai</span>
        </a>
        @endif
    </nav>

    <div class="menu-label mt-4">Akun</div>

    <form action="{{ route('logout') }}" method="POST" class="px-1">
        @csrf
        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </button>
    </form>
</aside>
