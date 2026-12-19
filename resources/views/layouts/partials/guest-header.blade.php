<header class="lp-header sticky-top">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 me-2 text-white" style="width: 38px; height: 38px; background: #D32F2F;">
                <i class="bi bi-shop fs-5"></i>
            </span>
            <div>
                <strong class="text-dark fs-6">Jajan<span style="color: #D32F2F;">ku</span></strong>
                <small class="d-block text-muted" style="font-size: 0.68rem; margin-top: -3px;">Marketplace UMKM UMC</small>
            </div>
        </a>

        <nav class="d-none d-md-flex align-items-center gap-1">
            <a href="{{ route('home') }}#pengenalan" class="lp-nav-link">Tentang</a>
            <a href="{{ route('buyer.catalog') }}" class="lp-nav-link {{ request()->routeIs('buyer.catalog') || request()->routeIs('buyer.umkm.detail') ? 'text-danger bg-danger-subtle' : '' }}">Katalog UMKM</a>
            <a href="{{ route('home') }}#cara-pesan" class="lp-nav-link">Cara Pesan</a>
            <a href="{{ route('home') }}#faq" class="lp-nav-link">FAQ</a>
        </nav>

        <div class="d-flex align-items-center gap-2">
            @auth
                @php
                    $dashRoute = route('buyer.catalog');
                    if (auth()->user()->isAdmin()) $dashRoute = route('admin.dashboard');
                    elseif (auth()->user()->isSeller()) {
                        $dashRoute = auth()->user()->account_status === 'pending' ? route('seller.registration.status') : route('seller.dashboard');
                    }
                @endphp
                <a href="{{ $dashRoute }}" class="btn btn-sm btn-umc rounded-2 px-3 fw-semibold">
                    <i class="bi bi-layout-sidebar me-1"></i> Masuk Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-umc rounded-2 px-3 fw-semibold">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('seller.register') }}" class="btn btn-sm btn-outline-umc rounded-2 px-3 fw-semibold">
                    Buka Toko
                </a>
                <a href="{{ route('login') }}" class="btn btn-sm btn-umc rounded-2 px-3 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </a>
            @endauth
        </div>
    </div>
</header>
