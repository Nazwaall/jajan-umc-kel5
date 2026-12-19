<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jajanku') - Marketplace UMKM UMC</title>

    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --mp-red: #D32F2F;
            --mp-red-dark: #A51D1D;
            --mp-red-deep: #7F1D1D;
            --mp-red-soft: #FEF2F2;
            --mp-red-tint: #FEE2E2;
            --mp-red-border: #FECACA;
            --mp-white: #FFFFFF;
            --mp-bg: #FFF9F9;
            --mp-text: #1F2937;
            --mp-muted: #6B7280;

            /* Override Bootstrap colors strictly to Red & White palette */
            --bs-primary: #D32F2F;
            --bs-primary-rgb: 211, 47, 47;
            --bs-success: #D32F2F;
            --bs-success-rgb: 211, 47, 47;
            --bs-danger: #991B1B;
            --bs-danger-rgb: 153, 27, 27;
            --bs-warning: #FEE2E2;
            --bs-warning-rgb: 254, 226, 226;
            --bs-info: #FEF2F2;
            --bs-info-rgb: 254, 242, 242;
            --bs-link-color: #D32F2F;
            --bs-link-hover-color: #991B1B;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--mp-bg);
            color: var(--mp-text);
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        /* Sidebar Shell (Shown when authenticated) */
        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .sidebar-umc {
            width: 280px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #D32F2F 0%, #B71C1C 60%, #8E1616 100%);
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            box-shadow: 4px 0 24px rgba(183, 28, 28, 0.16);
            overflow-y: auto;
            transition: transform 0.25s ease;
        }

        .sidebar-umc::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-umc::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        }

        .brand-logo-box {
            width: 44px;
            height: 44px;
            background: #FFFFFF;
            color: var(--mp-red);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .sidebar-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
            padding: 0 1.25rem;
            margin-top: 1.15rem;
            margin-bottom: 0.45rem;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0 0.85rem;
            margin: 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.72rem 0.95rem;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.92rem;
            margin-bottom: 0.3rem;
            transition: all 0.2s ease;
        }

        .sidebar-link i {
            font-size: 1.08rem;
            width: 24px;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
            transform: translateX(2px);
        }

        .sidebar-link.active {
            background: #FFFFFF;
            color: var(--mp-red-dark);
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(127, 29, 29, 0.25);
        }

        .sidebar-badge-cart {
            background: #FFFFFF;
            color: var(--mp-red-dark);
            font-weight: 800;
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .sidebar-link.active .sidebar-badge-cart {
            background: var(--mp-red);
            color: #FFFFFF;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 0.9rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
        }

        .sidebar-user-card {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 14px;
            padding: 0.85rem;
        }

        .demo-switcher-box {
            margin: 0.5rem 0.85rem 0.75rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 0.65rem 0.8rem;
        }

        .demo-pill {
            display: block;
            width: 100%;
            text-align: left;
            padding: 0.38rem 0.65rem;
            margin-top: 0.3rem;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.1);
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .demo-pill:hover {
            background: #FFFFFF;
            color: var(--mp-red-dark);
        }

        /* Main Content Area (Authenticated with sidebar) */
        .main-wrapper {
            flex-grow: 1;
            margin-left: 280px;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }

        /* Full-width Guest Container (No sidebar on initial landing/login) */
        .guest-wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            margin: 0;
            background: #FFFFFF;
            border-bottom: 1px solid var(--mp-red-border);
            border-radius: 0;
            padding: 0.7rem 1.25rem;
            box-shadow: 0 2px 10px rgba(211, 47, 47, 0.06);
        }

        .sidebar-hamburger-btn {
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 10px;
            border: 1.5px solid var(--mp-red-border);
            background: var(--mp-red-soft);
            color: var(--mp-red);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .sidebar-hamburger-btn:hover {
            background: var(--mp-red);
            border-color: var(--mp-red);
            color: #FFFFFF;
        }

        .app-topbar-brand {
            display: none;
        }

        @media (min-width: 992px) {
            body.sidebar-collapsed .sidebar-umc.desktop-sidebar {
                transform: translateX(-100%);
            }
            body.sidebar-collapsed .main-wrapper {
                margin-left: 0;
            }
            body.sidebar-collapsed .app-topbar-brand {
                display: flex;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar-umc.desktop-sidebar {
                display: none;
            }
            .main-wrapper {
                margin-left: 0;
            }
            .app-topbar-brand {
                display: flex;
            }
        }

        /* Red & White Component System */
        .btn-umc, .btn-primary, .btn-success {
            background-color: var(--mp-red) !important;
            border-color: var(--mp-red) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-umc:hover, .btn-primary:hover, .btn-success:hover {
            background-color: var(--mp-red-dark) !important;
            border-color: var(--mp-red-dark) !important;
            color: #FFFFFF !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(211, 47, 47, 0.22);
        }

        .btn-outline-umc, .btn-outline-success, .btn-outline-primary {
            border: 1.5px solid var(--mp-red) !important;
            color: var(--mp-red) !important;
            background-color: #FFFFFF !important;
            font-weight: 600;
        }
        .btn-outline-umc:hover, .btn-outline-success:hover, .btn-outline-primary:hover {
            background-color: var(--mp-red) !important;
            color: #FFFFFF !important;
        }

        .btn-warning {
            background-color: #FFFFFF !important;
            border: 1.5px solid var(--mp-red) !important;
            color: var(--mp-red) !important;
            font-weight: 700;
        }
        .btn-warning:hover {
            background-color: var(--mp-red-soft) !important;
            color: var(--mp-red-dark) !important;
        }

        .btn-danger {
            background-color: var(--mp-red-deep) !important;
            border-color: var(--mp-red-deep) !important;
            color: #FFFFFF !important;
        }
        .btn-outline-danger {
            border-color: var(--mp-red-dark) !important;
            color: var(--mp-red-dark) !important;
        }
        .btn-outline-danger:hover {
            background-color: var(--mp-red-dark) !important;
            color: #FFFFFF !important;
        }
        .btn-outline-info, .btn-outline-warning {
            border-color: var(--mp-red-border) !important;
            color: var(--mp-red-dark) !important;
            background-color: #FFFFFF !important;
        }
        .btn-outline-info:hover, .btn-outline-warning:hover {
            background-color: var(--mp-red-soft) !important;
            color: var(--mp-red-dark) !important;
        }

        .text-success, .text-primary, .text-danger, .text-info, .text-warning {
            color: var(--mp-red) !important;
        }
        .bg-success, .bg-primary {
            background-color: var(--mp-red) !important;
            color: #FFFFFF !important;
        }
        .bg-danger {
            background-color: var(--mp-red-deep) !important;
            color: #FFFFFF !important;
        }
        .bg-warning, .bg-info {
            background-color: var(--mp-red-tint) !important;
            color: var(--mp-red-deep) !important;
        }
        .bg-success.bg-opacity-10,
        .bg-primary.bg-opacity-10,
        .bg-info.bg-opacity-10,
        .bg-warning.bg-opacity-10,
        .bg-danger.bg-opacity-10 {
            background-color: var(--mp-red-soft) !important;
            color: var(--mp-red-dark) !important;
        }
        .border-success, .border-primary, .border-warning, .border-info, .border-danger {
            border-color: var(--mp-red-border) !important;
        }

        .card-custom {
            border: 1px solid #FEE2E2 !important;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(211, 47, 47, 0.04);
            transition: all 0.25s ease;
            background: #FFFFFF;
        }
        .card-custom:hover {
            box-shadow: 0 10px 26px rgba(211, 47, 47, 0.09);
            transform: translateY(-2px);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--mp-red);
            box-shadow: 0 0 0 0.2rem rgba(211, 47, 47, 0.15);
        }

        /* Polished Icon + Input + Eye Toggle Group */
        .umc-input-group {
            border: 1.5px solid #E5E7EB;
            border-radius: 12px;
            background-color: #FFFFFF;
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .umc-input-group:focus-within {
            border-color: var(--mp-red);
            box-shadow: 0 0 0 0.2rem rgba(211, 47, 47, 0.14);
        }
        .umc-input-group .input-group-text {
            border: none !important;
            background: transparent !important;
            color: var(--mp-red);
            padding-left: 1rem;
            padding-right: 0.75rem;
        }
        .umc-input-group .form-control {
            border: none !important;
            box-shadow: none !important;
            padding: 0.65rem 0.75rem 0.65rem 0.35rem;
            background: transparent !important;
        }
        .umc-eye-btn {
            border: none !important;
            background: transparent !important;
            color: #6B7280;
            padding: 0 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.15s ease;
        }
        .umc-eye-btn:hover {
            color: var(--mp-red);
        }

        .alert-red-soft, .alert-success, .alert-info, .alert-warning, .alert-danger {
            background-color: #FFFFFF !important;
            border: 1px solid var(--mp-red-border) !important;
            border-left: 5px solid var(--mp-red) !important;
            color: var(--mp-text) !important;
            border-radius: 12px;
        }

        .pagination .page-link {
            color: var(--mp-red);
            border-color: var(--mp-red-border);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--mp-red);
            border-color: var(--mp-red);
            color: #FFFFFF;
        }

        .umc-footer {
            margin-top: auto;
            background-color: #FFFFFF;
            border-top: 1px solid var(--mp-red-border);
            color: var(--mp-muted);
        }

        .offcanvas.sidebar-umc {
            position: fixed;
            width: 280px !important;
        }

        /* Shared Guest / Landing Header & Footer Styles */
        .lp-header {
            background: #FFFFFF;
            border-bottom: 1px solid #F3F4F6;
            padding: 0.9rem 0;
        }
        .lp-nav-link {
            color: #4B5563;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            transition: all 0.15s ease;
        }
        .lp-nav-link:hover {
            color: #D32F2F;
            background: #FEF2F2;
        }
        .lp-footer-red {
            background: #C62828;
            color: #FFFFFF;
            padding: 2.75rem 0;
        }
        .lp-footer-bottom {
            background: #2D2D2D;
            color: #D1D5DB;
            font-size: 0.78rem;
            padding: 0.75rem 0;
        }
    </style>
    @yield('styles')
</head>
<body>

@php
    $cartCount = 0;
    if (auth()->check() && auth()->user()->isBuyer() && auth()->user()->cart) {
        $cartCount = auth()->user()->cart->items()->sum('quantity');
    }
@endphp

@if(auth()->check() && !request()->routeIs('home'))
    {{-- AUTHENTICATED APP WORKSPACE: SIDEBAR MERAH PUTIH --}}
    <div class="app-shell">
        <aside class="sidebar-umc desktop-sidebar">
            @include('layouts.partials.sidebar-content', ['cartCount' => $cartCount, 'isMobile' => false])
        </aside>

        <div class="offcanvas offcanvas-start sidebar-umc" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            @include('layouts.partials.sidebar-content', ['cartCount' => $cartCount, 'isMobile' => true])
        </div>

        <div class="main-wrapper">
            <div class="app-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="sidebar-hamburger-btn" type="button" id="sidebarHamburgerBtn" aria-label="Toggle Sidebar" title="Buka / Tutup Menu">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <a href="{{ route('home') }}" class="app-topbar-brand align-items-center text-decoration-none">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 me-2 text-white" style="width: 34px; height: 34px; background: #D32F2F;">
                            <i class="bi bi-shop"></i>
                        </span>
                        <span class="fw-bold text-dark">Jajan<span style="color: #D32F2F;">ku</span></span>
                    </a>
                    <span class="d-none d-sm-inline-block text-muted small fw-semibold">@yield('title', 'Jajanku UMC')</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2" style="background: #FEF2F2; color: #B71C1C; border: 1px solid #FECACA;">
                        <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                    </span>
                </div>
            </div>

            <div class="container-fluid px-3 px-lg-4 pt-3">
                @include('layouts.partials.alerts')
            </div>

            <main class="px-2 px-lg-4 py-3 flex-grow-1">
                @yield('content')
            </main>

            <footer class="umc-footer py-3 px-4 mt-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <div>
                        <strong style="color: #D32F2F;"><i class="bi bi-shop me-1"></i> Jajanku</strong>
                        <span class="ms-2 text-muted">Marketplace UMKM Universitas Muhammadiyah Cirebon</span>
                    </div>
                    <div class="text-muted">
                        © 2026 Jajanku UMC • Split Payment &amp; Manajemen Pesanan Terpadu
                    </div>
                </div>
            </footer>
        </div>
    </div>
@else
    {{-- GUEST / LANDING LAYOUT: FULL-WIDTH TANPA SIDEBAR --}}
    <div class="guest-wrapper">
        @include('layouts.partials.guest-header')

        <div class="container pt-3">
            @include('layouts.partials.alerts')
        </div>

        <main class="{{ request()->routeIs('home') ? '' : 'py-3' }} flex-grow-1">
            @yield('content')
        </main>

        @include('layouts.partials.guest-footer')
    </div>
@endif

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const STORAGE_KEY = 'jajanku_sidebar_collapsed';
    if (window.innerWidth >= 992 && localStorage.getItem(STORAGE_KEY) === '1') {
        document.body.classList.add('sidebar-collapsed');
    }

    const hamburgerBtn = document.getElementById('sidebarHamburgerBtn');
    const mobileSidebarEl = document.getElementById('mobileSidebar');

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', function () {
            if (window.innerWidth >= 992) {
                const collapsed = document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
            } else if (mobileSidebarEl && window.bootstrap) {
                bootstrap.Offcanvas.getOrCreateInstance(mobileSidebarEl).toggle();
            }
        });
    }
})();

document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;
    const input = document.getElementById(btn.getAttribute('data-toggle-password'));
    const icon = btn.querySelector('i');
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    } else {
        input.type = 'password';
        if (icon) {
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
});
</script>
@yield('scripts')
</body>
</html>
