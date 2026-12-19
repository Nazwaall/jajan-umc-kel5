@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-bag-check-fill text-success me-2"></i>Pesanan Saya</h3>
            <small class="text-muted">Pantau status pesanan dan konfirmasi penerimaan produk</small>
        </div>
        <a href="{{ route('buyer.catalog') }}" class="btn btn-outline-success rounded-pill btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Pesan Lagi
        </a>
    </div>

    <!-- Filter Status Tabs -->
    <div class="d-flex gap-2 mb-4 overflow-auto pb-2">
        <a href="{{ route('buyer.orders') }}" class="btn btn-sm rounded-pill {{ !$status ? 'btn-success' : 'btn-outline-secondary' }}">
            Semua Pesanan
        </a>
        <a href="{{ route('buyer.orders', ['status' => 'active']) }}" class="btn btn-sm rounded-pill {{ $status === 'active' ? 'btn-success' : 'btn-outline-secondary' }}">
            Sedang Berjalan
        </a>
        <a href="{{ route('buyer.orders', ['status' => 'completed']) }}" class="btn btn-sm rounded-pill {{ $status === 'completed' ? 'btn-success' : 'btn-outline-secondary' }}">
            Selesai
        </a>
        <a href="{{ route('buyer.orders', ['status' => 'cancelled']) }}" class="btn btn-sm rounded-pill {{ $status === 'cancelled' ? 'btn-success' : 'btn-outline-secondary' }}">
            Dibatalkan / Ditolak
        </a>
    </div>

    @if($orders->count() > 0)
        <div class="row g-3">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card card-custom p-4 border">
                        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3 gap-2">
                            <div>
                                <span class="badge bg-light text-dark border me-2"><i class="bi bi-shop me-1"></i> {{ $order->umkm->business_name }}</span>
                                <strong class="text-secondary small">{{ $order->order_code }}</strong>
                                <span class="text-muted small ms-2">• {{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <!-- Order Status Badge -->
                                @if($order->order_status === 'Selesai')
                                    <span class="badge bg-success rounded-pill px-3 py-1">Selesai</span>
                                @elseif($order->order_status === 'Menunggu Konfirmasi Pembeli')
                                    <span class="badge bg-primary rounded-pill px-3 py-1 animate-pulse">Menunggu Konfirmasi Anda</span>
                                @elseif($order->order_status === 'Siap Diambil')
                                    <span class="badge bg-info text-dark rounded-pill px-3 py-1">Siap Diambil</span>
                                @elseif($order->order_status === 'Sedang Diproses')
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Sedang Diproses</span>
                                @elseif($order->order_status === 'Menunggu Persetujuan Pembatalan')
                                    <span class="badge bg-danger bg-opacity-75 text-white rounded-pill px-3 py-1">Pengajuan Pembatalan</span>
                                @elseif(in_array($order->order_status, ['Dibatalkan', 'Ditolak']))
                                    <span class="badge bg-secondary rounded-pill px-3 py-1">{{ $order->order_status }}</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">{{ $order->order_status }}</span>
                                @endif

                                <!-- Payment Status Badge -->
                                @if($order->payment_status === 'Berhasil')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 small">Lunas</span>
                                @elseif($order->payment_status === 'Menunggu Pembayaran')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 small">Belum Dibayar</span>
                                @else
                                    <span class="badge bg-light text-secondary border small">{{ $order->payment_status }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-7 mb-3 mb-md-0">
                                <ul class="list-unstyled mb-1">
                                    @foreach($order->items as $item)
                                        <li class="small text-secondary mb-1">
                                            <strong>{{ $item->quantity }}x</strong> {{ $item->product_name_snapshot }}
                                            <span class="text-muted ms-1">(Rp {{ number_format($item->item_subtotal, 0, ',', '.') }})</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <small class="text-muted d-block"><i class="bi bi-clock me-1"></i> Rencana Pengambilan: {{ $order->pickup_time }}</small>
                            </div>

                            <div class="col-md-5 text-md-end">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Total Pembayaran:</small>
                                    <span class="fw-bold text-success fs-5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </div>

                                <div class="d-flex justify-content-md-end gap-2">
                                    @if($order->payment_status === 'Menunggu Pembayaran')
                                        <a href="{{ route('buyer.checkout.payment', $order->order_code) }}" class="btn btn-sm btn-warning fw-bold rounded-pill px-3">
                                            <i class="bi bi-wallet2 me-1"></i> Bayar Sekarang
                                        </a>
                                    @endif

                                    <a href="{{ route('buyer.orders.show', $order->order_code) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                        Detail & Lacak <i class="bi bi-chevron-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @else
        <div class="card card-custom p-5 text-center border">
            <i class="bi bi-bag-x display-4 text-muted mb-3"></i>
            <h5 class="fw-bold text-dark">Belum ada riwayat pesanan</h5>
            <p class="text-muted">Jelajahi beragam menu dan produk dari kantin serta UMKM UMC.</p>
            <div>
                <a href="{{ route('buyer.catalog') }}" class="btn btn-umc rounded-pill px-4">
                    Mulai Belanja
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
