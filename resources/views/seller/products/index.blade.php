@extends('layouts.app')

@section('title', 'Katalog Produk Toko')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam-fill text-success me-2"></i>Produk Toko</h3>
            <small class="text-muted">Kelola daftar menu, harga, dan ketersediaan stok</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
            <a href="{{ route('seller.products.create') }}" class="btn btn-umc rounded-pill btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <div class="card card-custom p-4 border">
        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Ketersediaan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $prod)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($prod->product_photo)
                                            <img src="{{ asset('storage/' . $prod->product_photo) }}" alt="{{ $prod->product_name }}" class="rounded-3 flex-shrink-0" style="width: 48px; height: 48px; object-fit: cover; border: 1px solid #FECACA;">
                                        @else
                                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #FEF2F2; color: #D32F2F;">
                                                <i class="bi bi-bag-heart"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <strong class="text-dark d-block">{{ $prod->product_name }}</strong>
                                            <small class="text-muted">{{ Str::limit($prod->description, 60) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $prod->category }}</span></td>
                                <td class="fw-bold text-success">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $prod->stock > 5 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }} px-3 py-1">
                                        {{ $prod->stock }} unit
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($prod->availability_status === 'available')
                                        <span class="badge bg-success rounded-pill px-3 py-1">Tersedia</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill px-3 py-1">Tidak Tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('seller.products.edit', $prod->id) }}" class="btn btn-sm btn-outline-primary rounded-circle" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('seller.products.delete', $prod->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="bi bi-box2 fs-1 d-block mb-3"></i>
                <h5 class="fw-bold text-dark">Belum ada produk terdaftar</h5>
                <p class="text-muted small">Tambahkan produk makanan, minuman, atau jasa toko Anda sekarang.</p>
                <a href="{{ route('seller.products.create') }}" class="btn btn-umc rounded-pill px-4">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
