@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-dark mb-0"><i class="bi bi-cart3 text-success me-2"></i>Keranjang Belanja</h3>
                <a href="{{ route('buyer.catalog') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
                </a>
            </div>

            @if($cart && $cart->items->count() > 0)
                <!-- Single UMKM Notification Banner (BR-004 & FR-023) -->
                <div class="alert alert-success bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 d-flex align-items-center justify-content-between p-3 mb-4">
                    <div>
                        <small class="text-muted d-block">Pesanan diproses langsung oleh:</small>
                        <h6 class="fw-bold text-success mb-0"><i class="bi bi-shop me-1"></i> {{ $cart->umkm->business_name }}</h6>
                        <small class="text-secondary"><i class="bi bi-geo-alt me-1"></i> {{ $cart->umkm->address }}</small>
                    </div>
                    <form action="{{ route('buyer.cart.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan keranjang ini?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                            <i class="bi bi-trash3 me-1"></i> Kosongkan
                        </button>
                    </form>
                </div>

                <!-- Cart Items Table Card -->
                <div class="card card-custom p-4 border mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr class="text-secondary small">
                                    <th>Produk</th>
                                    <th class="text-center">Harga Satuan</th>
                                    <th class="text-center" style="width: 140px;">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center" style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $item->product ? $item->product->product_name : 'Produk' }}</div>
                                            <small class="text-muted">{{ $item->product ? $item->product->category : '' }}</small>
                                        </td>
                                        <td class="text-center">
                                            Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('buyer.cart.update', $item->id) }}" method="POST" class="d-flex justify-content-center align-items-center gap-1">
                                                @csrf
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-control form-control-sm text-center" style="width: 60px;">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Perbarui jumlah">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('buyer.cart.remove', $item->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle" title="Hapus produk">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary & Calculation -->
                    @php
                        $subtotal = $cart->calculateSubtotal();
                    @endphp
                    <div class="row justify-content-end mt-3 border-top pt-3">
                        <div class="col-md-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal Produk:</span>
                                <span class="fw-bold text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 text-muted small">
                                <span>Biaya Penanganan Platform:</span>
                                <span>(Dihitung saat checkout)</span>
                            </div>
                            <div class="d-grid">
                                <a href="{{ route('buyer.checkout') }}" class="btn btn-umc py-2 rounded-pill fw-bold">
                                    Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart State -->
                <div class="card card-custom p-5 text-center border">
                    <div class="bg-light rounded-circle d-inline-flex p-4 mb-3 mx-auto text-muted">
                        <i class="bi bi-cart-x fs-1"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Keranjang Belanja Masih Kosong</h4>
                    <p class="text-muted">Anda belum memilih produk atau makanan dari UMKM UMC.</p>
                    <div>
                        <a href="{{ route('buyer.catalog') }}" class="btn btn-umc rounded-pill px-4 py-2">
                            <i class="bi bi-shop me-1"></i> Buka Katalog UMKM Sekarang
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
