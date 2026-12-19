<footer class="lp-footer-red mt-auto">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="bg-white text-danger rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-shop fs-3"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold text-white mb-0">Jajanku</h5>
                        <small class="text-white text-opacity-75">Marketplace UMKM Kampus UMC</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 small">
                <div class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i> Jl. Fatahillah No. 40, Watubelah, Cirebon</div>
                <div><i class="bi bi-envelope-fill me-2"></i> admin@umc.ac.id</div>
            </div>

            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                    @auth
                        <a href="{{ route('buyer.catalog') }}" class="btn btn-sm bg-white text-danger fw-bold rounded-2 px-3">
                            Buka Katalog &amp; Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm bg-white text-danger fw-bold rounded-2 px-3">
                            Masuk Pembeli / Penjual
                        </a>
                        <a href="{{ route('quick.login', 'buyer') }}" class="btn btn-sm btn-outline-light rounded-2 px-3">
                            Demo Pembeli
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="lp-footer-bottom">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>&copy; 2026 Jajanku — Marketplace UMKM Universitas Muhammadiyah Cirebon</span>
        <span>Merah Putih Edition • Laravel 8 &amp; MySQL</span>
    </div>
</div>
