<aside class="main-sidebar bg-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('/') }}" class="brand-link" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 1rem 0.5rem;">
        <!-- Logo Image -->
        <div style="margin-bottom: 0.5rem;">
            <img src="{{ asset('img/logoPorta.jpg') }}"
                alt="PortaFighter Logo"
                class="img-fluid rounded-circle"
                style="height: 40px; width: auto; max-width: 100%;">
        </div>
        <!-- Text -->
    </a>
    <div>
        <div style=" align-items:center; text-align: center; font-size: 1.1rem; font-weight: 700; line-height: 1.2;">PortaFighter Roastery</div>
        <div style=" align-items:center; text-align: center; font-size: 0.9rem; font-weight: 700; margin-top: 0.2rem;">Management</div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar text-white" style="display: flex; flex-direction: column; height: calc(100vh - 110px);">
        <!-- User Panel (Fixed Top) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('img/logoPorta.jpg') }}" alt="User Logo" class="img-fluid rounded-circle" style="width: 40px; height: 40px;">
            </div>
            <div class="info">
                <p class="font-weight-bold">{{ Auth::user()->name ?? 'Guest' }}</p>
                {{-- <a href="#" class="d-block">{{ Auth::user()->name ?? 'Guest' }}</a> --}}
            </div>
        </div>

        <!-- Scrollable Menu Area -->
        <div class="sidebar-menu-container text-white" style="flex: 1; overflow-y: auto; overflow-x: hidden;">
            <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item text-white">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                                    <!-- Penjualan -->
                    <li class="nav-item">
                        <a href="{{ route('pesanan.index') }}" class="nav-link {{ request()->is('penjualan*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cash-register"></i>
                            <p>Pesanan</p>
                        </a>
                    </li>

                @if(auth()->user()->role === 'admin')
                    <!-- Produk -->
                    <li class="nav-item {{ request()->is('produk*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('produk*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-coffee"></i>
                            <p>
                                Produk
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('produk.index') }}" class="nav-link {{ request()->is('produk') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Daftar Menu</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->is('produk/kategori*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Kategori Produk</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Transaksi -->
                    <li class="nav-item {{ request()->is('transaksi*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('transaksi*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-exchange-alt"></i>
                            <p>
                                Pengeluaran
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('pengeluaran.index') }}" class="nav-link {{ request()->is('transaksi/pengeluaran*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Transaksi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('stok.index') }}" class="nav-link {{ request()->is('transaksi/stok*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Kelola Stok</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('supplier.index') }}" class="nav-link {{ request()->is('transaksi/supplier*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Supplier</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- Menu Laporan -->
                    <li class="nav-item {{ request()->is('laporan*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>
                                Laporan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <!-- Laporan Harian -->
                            <li class="nav-item">
                                <a href="{{ route('laporan.harian') }}" class="nav-link {{ request()->is('laporan/harian*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Harian</p>
                                </a>
                            </li>

                            <!-- Laporan Bulanan -->
                            <li class="nav-item">
                                <a href="{{ route('laporan.bulanan') }}" class="nav-link {{ request()->is('laporan/bulanan*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Bulanan</p>
                                </a>
                            </li>

                            <!-- Laporan Pembayaran -->
                            <li class="nav-item">
                                <a href="{{ route('laporan.pembayaran') }}" class="nav-link {{ request()->is('laporan/pembayaran*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Pembayaran</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>User Management</p>
                        </a>
                    </li>

                @endif

                    <!-- Restok -->
                    {{-- <li class="nav-item">
                        <a href="{{ route('restok.index') }}" class="nav-link {{ request()->is('restok*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-boxes"></i>
                            <p>Restok</p>
                        </a>
                    </li> --}}

                    <li class="nav-item" style="width: 100%;">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" class="nav-link d-flex align-items-center"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            style="gap: 8px; padding-bottom: 5px;">
                                <i class="nav-icon fas fa-sign-out-alt" style="font-size: 16px;"></i>
                                <p class="mb-0" style="margin-bottom: 5px;">Logout</p>
                            </a>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>

    </div>
</aside>

<style>
    /* Gunakan selector yang lebih spesifik */
    body .sidebar-menu-container::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    body .sidebar-menu-container::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 3px;
    }

    body .sidebar-menu-container::-webkit-scrollbar-thumb {
        background: white !important;
        border-radius: 3px;
    }

    body .sidebar-menu-container::-webkit-scrollbar-thumb:hover {
        background: #f0f0f0 !important;
    }
</style>
