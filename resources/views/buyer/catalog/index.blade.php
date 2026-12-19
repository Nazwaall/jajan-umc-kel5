@extends('layouts.app')

@section('title', 'Katalog UMKM Kampus UMC')

@section('content')
<!-- Hero Section (Merah Putih) -->
<div class="@auth container-fluid px-2 px-lg-3 @else container @endauth mb-4">
    <div class="p-4 p-md-5 rounded-4 shadow-sm text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 65%, #8E1616 100%);">
        <div class="row align-items-center position-relative">
            <div class="col-lg-8">
                <span class="badge bg-white text-danger px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                    <i class="bi bi-mortarboard-fill me-1"></i> Civitas Akademika UMC Cirebon
                </span>
                <h1 class="display-6 fw-bold mb-2 text-white">Jajanku — Marketplace UMKM UMC</h1>
                <p class="text-white text-opacity-75 mb-4" style="font-size: 1rem;">
                    Temukan makanan, minuman, dan kebutuhan kuliah dari kantin serta pelaku UMKM sekitar Universitas Muhammadiyah Cirebon. Pesan mudah, bayar digital, langsung ambil di lokasi!
                </p>

                <!-- Search Bar -->
                <form action="{{ route('buyer.catalog') }}" method="GET" class="d-flex flex-column flex-sm-row gap-2 bg-white p-2 rounded-pill shadow">
                    <div class="input-group border-0">
                        <span class="input-group-text bg-transparent border-0 ps-3" style="color: #D32F2F;"><i class="bi bi-search fs-5"></i></span>
                        <input type="text" name="search" class="form-control border-0 shadow-none ps-2" placeholder="Cari nama toko UMKM atau menu favorit Anda..." value="{{ $search ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-umc fw-bold px-4 rounded-pill">
                        Cari Menu
                    </button>
                </form>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="bg-white text-dark p-4 rounded-4 shadow-sm">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px; background: #FEF2F2; color: #D32F2F;">
                        <i class="bi bi-bag-heart-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="color: #991B1B;">1 Pesanan = 1 Toko UMKM</h5>
                    <small class="text-muted d-block">Pesanan terstruktur per toko agar produk selalu hangat & siap tepat waktu saat diambil.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Catalog Content -->
<div class="@auth container-fluid px-2 px-lg-3 @else container @endauth">
    <!-- Category & Filter Pills -->
    <div class="card card-custom p-3 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small fw-bold me-1"><i class="bi bi-funnel-fill me-1" style="color: #D32F2F;"></i> Kategori:</span>
                <a href="{{ route('buyer.catalog', array_merge(request()->except('category', 'page'), ['category' => 'all'])) }}"
                   class="btn btn-sm rounded-pill {{ !$category || $category === 'all' ? 'btn-umc' : 'btn-outline-umc' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('buyer.catalog', array_merge(request()->except('category', 'page'), ['category' => $cat])) }}"
                       class="btn btn-sm rounded-pill {{ $category === $cat ? 'btn-umc' : 'btn-outline-umc' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('buyer.catalog', array_merge(request()->except('status', 'page'), ['status' => 'open'])) }}"
                   class="btn btn-sm rounded-pill {{ $status === 'open' ? 'btn-umc' : 'btn-outline-umc' }}">
                    <i class="bi bi-door-open-fill me-1"></i> Sedang Buka
                </a>
                @if($search || $category || $status)
                    <a href="{{ route('buyer.catalog') }}" class="btn btn-sm btn-outline-danger rounded-pill">
                        <i class="bi bi-x-circle me-1"></i> Reset Filter
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- UMKM Stores Grid -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-shop me-2" style="color: #D32F2F;"></i>Daftar UMKM Aktif Kampus UMC</h4>
            <span class="badge bg-white text-danger border border-danger-subtle rounded-pill px-3 py-2">Menampilkan {{ $umkms->total() }} Toko</span>
        </div>

        @if($umkms->count() > 0)
            <div class="row g-4">
                @foreach($umkms as $umkm)
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-custom h-100 overflow-hidden d-flex flex-column">
                            <div class="position-relative border-bottom overflow-hidden" style="height: 160px; background: linear-gradient(135deg, #FEF2F2 0%, #FFFFFF 100%); border-color: #FEE2E2 !important;">
                                @if($umkm->business_photo)
                                    <img src="{{ asset('storage/' . $umkm->business_photo) }}" alt="{{ $umkm->business_name }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                        <div class="bg-danger text-white rounded-circle d-inline-flex p-3 shadow-sm" style="background-color: #D32F2F !important;">
                                            <i class="bi bi-shop fs-2"></i>
                                        </div>
                                    </div>
                                @endif
                                <span class="position-absolute top-0 end-0 m-3 badge rounded-pill px-3 py-1 shadow-sm {{ $umkm->opening_status === 'open' ? 'bg-danger text-white' : 'bg-white text-danger border border-danger' }}" style="{{ $umkm->opening_status === 'open' ? 'background-color: #D32F2F !important;' : '' }}">
                                    <i class="bi {{ $umkm->opening_status === 'open' ? 'bi-check-circle-fill' : 'bi-dash-circle' }} me-1"></i>
                                    {{ $umkm->opening_status === 'open' ? 'Buka' : 'Tutup' }}
                                </span>
                            </div>

                            <div class="card-body p-4 d-flex flex-column flex-grow-1 bg-white">
                                <div class="mb-2">
                                    <span class="badge rounded-pill px-3 py-1 small" style="background: #FEF2F2; color: #B71C1C; border: 1px solid #FECACA;">{{ $umkm->category }}</span>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">{{ $umkm->business_name }}</h5>
                                <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $umkm->description }}
                                </p>

                                <div class="border-top pt-3 mb-3 small text-secondary" style="border-color: #FEE2E2 !important;">
                                    <div class="mb-1 text-truncate"><i class="bi bi-geo-alt-fill me-1" style="color: #D32F2F;"></i> {{ $umkm->address }}</div>
                                    <div><i class="bi bi-clock-fill me-1" style="color: #D32F2F;"></i> {{ $umkm->operating_hours }}</div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-1">
                                    <small class="text-muted fw-semibold"><i class="bi bi-box-seam me-1" style="color: #D32F2F;"></i> {{ $umkm->activeProducts->count() }} Produk</small>
                                    <a href="{{ route('buyer.umkm.detail', $umkm->id) }}" class="btn btn-sm btn-umc rounded-pill px-3">
                                        Kunjungi Toko <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $umkms->links() }}
            </div>
        @else
            <div class="card card-custom p-5 text-center my-4">
                <i class="bi bi-search display-3 mb-3" style="color: #D32F2F;"></i>
                <h5 class="fw-bold text-dark">Tidak ada toko UMKM yang cocok</h5>
                <p class="text-muted">Coba ubah kata kunci pencarian atau kategori filter Anda.</p>
                <div>
                    <a href="{{ route('buyer.catalog') }}" class="btn btn-umc rounded-pill px-4">Lihat Semua UMKM</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Featured Products Section -->
    @if($featuredProducts->count() > 0)
        <div class="mb-4 pt-3 border-top" style="border-color: #FECACA !important;">
            <h4 class="fw-bold text-dark mb-3"><i class="bi bi-fire me-2" style="color: #D32F2F;"></i>Produk Pilihan Mahasiswa</h4>
            <div class="row g-4">
                @foreach($featuredProducts as $product)
                    <div class="col-lg-4 col-md-6">
                        <div class="card card-custom h-100 p-3 text-center d-flex flex-column">
                            @if($product->product_photo)
                                <div class="rounded-3 overflow-hidden mb-3" style="height: 170px; background-color: #FEF2F2;">
                                    <img src="{{ asset('storage/' . $product->product_photo) }}" alt="{{ $product->product_name }}" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                            @else
                                <div class="rounded-3 p-3 mb-3 text-center" style="height: 170px; display: flex; align-items: center; justify-content: center; background-color: #FEF2F2;">
                                    <i class="bi bi-bag-heart fs-1" style="color: #D32F2F;"></i>
                                </div>
                            @endif
                            <span class="badge bg-white text-muted border small mb-1 text-truncate">{{ $product->umkm->business_name }}</span>
                            <h6 class="fw-bold text-dark text-truncate mb-1" title="{{ $product->product_name }}">{{ $product->product_name }}</h6>
                            <p class="fw-bold mb-2" style="color: #D32F2F;">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                            <div class="mt-auto">
                                <a href="{{ route('buyer.umkm.detail', $product->umkm_id) }}" class="btn btn-sm btn-outline-umc w-100 rounded-pill">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
