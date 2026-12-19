<!-- Brand Logo Header -->
<div class="sidebar-brand d-flex align-items-center justify-content-between">
    <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none text-white">
        <div class="brand-logo-box me-3">
            <i class="bi bi-shop"></i>
        </div>
        <div>
            <div class="fw-extrabold fs-5 lh-1" style="letter-spacing: -0.3px;">
                Jajanku <span class="badge bg-white text-danger ms-1 px-2 py-1" style="font-size: 0.68rem; vertical-align: middle;">UMC</span>
            </div>
            <small class="text-white-50 d-block mt-1" style="font-size: 0.72rem;">Marketplace UMKM</small>
        </div>
    </a>
    @if(!empty($isMobile))
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    @endif
</div>

@auth
    @if(auth()->user()->isBuyer())
        <div class="sidebar-section-label">Menu Pembeli</div>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('buyer.dashboard') }}" class="sidebar-link {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}">
                    <span><i class="bi bi-house-heart-fill me-2"></i> Beranda</span>
                </a>
            </li>
            <li>
                <a href="{{ route('buyer.catalog') }}" class="sidebar-link {{ request()->routeIs('buyer.catalog') || request()->routeIs('buyer.umkm.detail') ? 'active' : '' }}">
                    <span><i class="bi bi-grid-fill me-2"></i> Katalog UMKM</span>
                </a>
            </li>
            <li>
                <a href="{{ route('buyer.cart') }}" class="sidebar-link {{ request()->routeIs('buyer.cart') || request()->routeIs('buyer.checkout*') ? 'active' : '' }}">
                    <span><i class="bi bi-cart3 me-2"></i> Keranjang</span>
                    @if($cartCount > 0)
                        <span class="sidebar-badge-cart">{{ $cartCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('buyer.orders') }}" class="sidebar-link {{ request()->routeIs('buyer.orders*') ? 'active' : '' }}">
                    <span><i class="bi bi-bag-check-fill me-2"></i> Pesanan Saya</span>
                </a>
            </li>
        </ul>
    @elseif(auth()->user()->isSeller())
        <div class="sidebar-section-label">Panel Penjual</div>
        <ul class="sidebar-nav">
            @if(auth()->user()->account_status === 'pending')
                <li>
                    <a href="{{ route('seller.registration.status') }}" class="sidebar-link {{ request()->routeIs('seller.registration.status') ? 'active' : '' }}">
                        <span><i class="bi bi-hourglass-split me-2"></i> Status Verifikasi</span>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('seller.dashboard') }}" class="sidebar-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                        <span><i class="bi bi-speedometer2 me-2"></i> Dashboard Toko</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.orders') }}" class="sidebar-link {{ request()->routeIs('seller.orders*') ? 'active' : '' }}">
                        <span><i class="bi bi-clipboard-check-fill me-2"></i> Kelola Pesanan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.products') }}" class="sidebar-link {{ request()->routeIs('seller.products*') ? 'active' : '' }}">
                        <span><i class="bi bi-box-seam-fill me-2"></i> Produk Toko</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.reports') }}" class="sidebar-link {{ request()->routeIs('seller.reports') ? 'active' : '' }}">
                        <span><i class="bi bi-graph-up-arrow me-2"></i> Laporan &amp; Settlement</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('seller.profile') }}" class="sidebar-link {{ request()->routeIs('seller.profile') ? 'active' : '' }}">
                        <span><i class="bi bi-gear-fill me-2"></i> Pengaturan Toko</span>
                    </a>
                </li>
            @endif
            <li>
                <a href="{{ route('home') }}" class="sidebar-link">
                    <span><i class="bi bi-house-heart me-2"></i> Halaman Depan</span>
                </a>
            </li>
        </ul>
    @elseif(auth()->user()->isAdmin())
        <div class="sidebar-section-label">Panel Administrator</div>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span><i class="bi bi-speedometer me-2"></i> Dashboard Admin</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.verifications') }}" class="sidebar-link {{ request()->routeIs('admin.verifications*') ? 'active' : '' }}">
                    <span><i class="bi bi-patch-check-fill me-2"></i> Verifikasi Penjual</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.umkm') }}" class="sidebar-link {{ request()->routeIs('admin.umkm') ? 'active' : '' }}">
                    <span><i class="bi bi-shop-window me-2"></i> Daftar UMKM</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.transactions') }}" class="sidebar-link {{ request()->routeIs('admin.transactions*') ? 'active' : '' }}">
                    <span><i class="bi bi-receipt-cutoff me-2"></i> Semua Transaksi</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.split_payment') }}" class="sidebar-link {{ request()->routeIs('admin.split_payment*') ? 'active' : '' }}">
                    <span><i class="bi bi-pie-chart-fill me-2"></i> Split Payment</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.refunds') }}" class="sidebar-link {{ request()->routeIs('admin.refunds*') ? 'active' : '' }}">
                    <span><i class="bi bi-arrow-counterclockwise me-2"></i> Monitoring Refund</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.handling_fee') }}" class="sidebar-link {{ request()->routeIs('admin.handling_fee') ? 'active' : '' }}">
                    <span><i class="bi bi-cash-coin me-2"></i> Biaya Penanganan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <span><i class="bi bi-file-earmark-bar-graph-fill me-2"></i> Laporan Sistem</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" class="sidebar-link">
                    <span><i class="bi bi-house-heart me-2"></i> Halaman Depan</span>
                </a>
            </li>
        </ul>
    @endif
@endauth

<!-- User Account Card at Sidebar Bottom -->
<div class="sidebar-footer">
    @auth
        <div class="sidebar-user-card">
            <div class="d-flex align-items-center mb-2">
                <div class="bg-white text-danger rounded-circle d-flex align-items-center justify-content-center fw-bold me-2 flex-shrink-0" style="width: 38px; height: 38px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="fw-bold text-white text-truncate small">{{ auth()->user()->name }}</div>
                    <span class="badge bg-white text-danger" style="font-size: 0.68rem;">
                        @if(auth()->user()->isAdmin()) Administrator
                        @elseif(auth()->user()->isSeller()) Penjual UMKM
                        @else Pembeli
                        @endif
                    </span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm bg-white text-danger fw-bold w-100 rounded-pill mt-1">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar Akun
                </button>
            </form>
        </div>
    @endauth
</div>
