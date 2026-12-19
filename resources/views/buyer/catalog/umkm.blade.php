@extends('layouts.app')

@section('title', $umkm->business_name)

@section('content')
<div class="@auth container-fluid px-2 px-lg-3 @else container @endauth py-2">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('buyer.catalog') }}" class="text-decoration-none fw-semibold">Katalog UMKM</a></li>
            <li class="breadcrumb-item active text-dark">{{ $umkm->business_name }}</li>
        </ol>
    </nav>

    <!-- UMKM Header Banner Card (Merah Putih) -->
    <div class="card card-custom p-4 p-md-5 mb-4 overflow-hidden">
        <div class="row align-items-center">
            <div class="col-md-2 text-center mb-3 mb-md-0">
                @if($umkm->business_photo)
                    <img src="{{ asset('storage/' . $umkm->business_photo) }}" alt="{{ $umkm->business_name }}" class="rounded-4 shadow-sm" style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #FECACA;">
                @else
                    <div class="text-white rounded-circle d-inline-flex p-4 shadow-sm" style="background-color: #D32F2F;">
                        <i class="bi bi-shop fs-1"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill px-3 py-1 {{ $umkm->opening_status === 'open' ? 'bg-danger text-white' : 'bg-white text-danger border border-danger' }}">
                        {{ $umkm->opening_status === 'open' ? 'Buka' : 'Tutup' }}
                    </span>
                    <span class="badge bg-white text-dark border">{{ $umkm->category }}</span>
                    <span class="badge rounded-pill px-3 py-1" style="background: #FEF2F2; color: #B71C1C; border: 1px solid #FECACA;">
                        <i class="bi bi-patch-check-fill me-1"></i> Terverifikasi UMC
                    </span>
                </div>
                <h2 class="fw-bold text-dark mb-1">{{ $umkm->business_name }}</h2>
                <p class="text-muted mb-2 small">{{ $umkm->description }}</p>
                <div class="small text-secondary d-flex flex-wrap gap-3">
                    <span><i class="bi bi-geo-alt-fill me-1" style="color: #D32F2F;"></i> {{ $umkm->address }}</span>
                    <span><i class="bi bi-clock-fill me-1" style="color: #D32F2F;"></i> {{ $umkm->operating_hours }}</span>
                    <span><i class="bi bi-telephone-fill me-1" style="color: #D32F2F;"></i> {{ $umkm->phone }}</span>
                </div>
            </div>
            <div class="col-md-3 text-md-end mt-3 mt-md-0">
                <div class="p-3 rounded-3 text-center border" style="background-color: #FEF2F2; border-color: #FECACA !important;">
                    <small class="text-muted d-block">Pemilik Usaha:</small>
                    <strong style="color: #991B1B;">{{ $umkm->seller ? $umkm->seller->name : 'Mitra UMKM' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Menu Grid -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-grid-3x3-gap-fill me-2" style="color: #D32F2F;"></i>Menu & Produk Tersedia</h4>
            <small class="text-muted">Pilih produk dan tentukan jumlah pesanan Anda</small>
        </div>
        @auth
            <a href="{{ route('buyer.cart') }}" class="btn btn-outline-umc rounded-pill px-3">
                <i class="bi bi-cart3 me-1"></i> Lihat Keranjang
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-umc rounded-pill px-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Memesan
            </a>
        @endauth
    </div>

    @if($umkm->products->count() > 0)
        <div class="row g-4">
            @foreach($umkm->products as $product)
                <div class="col-xl-4 col-md-6">
                    <div class="card card-custom h-100 p-4 d-flex flex-column">
                        @if($product->product_photo)
                            <div class="rounded-3 overflow-hidden mb-3" style="height: 165px; background-color: #FEF2F2;">
                                <img src="{{ asset('storage/' . $product->product_photo) }}" alt="{{ $product->product_name }}" class="w-100 h-100" style="object-fit: cover;">
                            </div>
                        @else
                            <div class="rounded-3 p-3 mb-3 text-center d-flex align-items-center justify-content-center" style="height: 165px; background-color: #FEF2F2;">
                                <i class="bi bi-bag-heart fs-1" style="color: #D32F2F;"></i>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-white text-dark border small">{{ $product->category }}</span>
                            @if($product->availability_status === 'available' && $product->stock > 0)
                                <span class="badge rounded-pill px-3 py-1 small" style="background: #FEF2F2; color: #B71C1C; border: 1px solid #FECACA;">Tersedia (Stok: {{ $product->stock }})</span>
                            @else
                                <span class="badge bg-danger rounded-pill px-3 py-1 small">Habis</span>
                            @endif
                        </div>

                        <h5 class="fw-bold text-dark mb-1">{{ $product->product_name }}</h5>
                        <p class="text-muted small mb-3 flex-grow-1" style="min-height: 40px;">
                            {{ $product->description ?? 'Produk segar olahan langsung di lokasi UMKM.' }}
                        </p>

                        <div class="border-top pt-3 d-flex justify-content-between align-items-center mt-auto" style="border-color: #FEE2E2 !important;">
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Harga</small>
                                <span class="fw-bold fs-5" style="color: #D32F2F;">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>

                            @if($product->availability_status === 'available' && $product->stock > 0)
                                @auth
                                    <form action="{{ route('buyer.cart.add') }}" method="POST" class="d-flex align-items-center gap-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control form-control-sm text-center" style="width: 58px;" required>
                                        <button type="submit" class="btn btn-sm btn-umc rounded-pill px-3">
                                            <i class="bi bi-plus-lg"></i> Tambah
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-umc rounded-pill px-3">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Pesan
                                    </a>
                                @endauth
                            @else
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3" disabled>
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card card-custom p-5 text-center my-4">
            <i class="bi bi-box2 display-4 mb-3" style="color: #D32F2F;"></i>
            <h5 class="fw-bold text-dark">Belum ada produk di toko ini</h5>
            <p class="text-muted">Penjual sedang memperbarui daftar menu dan ketersediaan produk.</p>
        </div>
    @endif
</div>
@endsection
