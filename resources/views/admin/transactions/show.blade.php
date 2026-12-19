@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $order->order_code)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('admin.transactions') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Transaksi
                </a>
                <span class="badge bg-light text-dark border px-3 py-2 small">
                    Transaksi: <strong>{{ $order->order_code }}</strong>
                </span>
            </div>

            <!-- Transaction Highlights Card -->
            <div class="card card-custom p-4 border mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <small class="text-muted d-block">Status Pesanan:</small>
                        <strong class="text-dark fs-6">{{ $order->order_status }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Status Pembayaran:</small>
                        <span class="badge {{ $order->payment_status === 'Berhasil' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-1">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Metode Pembayaran:</small>
                        <strong class="text-dark">{{ $order->payment_method }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Waktu Transaksi:</small>
                        <strong class="text-dark">{{ $order->created_at->format('d M Y, H:i') }} WIB</strong>
                    </div>
                </div>
            </div>

            <!-- Split Payment Breakdown (FR-075 & FR-038) -->
            <div class="card card-custom p-4 border mb-4 bg-light">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-pie-chart-fill text-success me-2"></i>Rincian Split Payment (Pembagian Dana)</h5>
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 bg-white rounded-3 border">
                            <small class="text-muted d-block">Hak Toko UMKM (Subtotal)</small>
                            <h4 class="fw-bold text-dark mb-1">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</h4>
                            <small class="text-success"><i class="bi bi-shop"></i> {{ $order->umkm->business_name }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-white rounded-3 border">
                            <small class="text-muted d-block">Hak Platform Kampus (Biaya Penanganan)</small>
                            <h4 class="fw-bold text-success mb-1">Rp {{ number_format($order->handling_fee, 0, ',', '.') }}</h4>
                            <small class="text-muted">Tipe: {{ $order->handling_fee_type }} (Nilai: {{ $order->handling_fee_value }})</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-white rounded-3 border">
                            <small class="text-muted d-block">Total Tagihan Dibayar Pembeli</small>
                            <h4 class="fw-bold text-primary mb-1">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h4>
                            <small class="text-muted">Pembeli: {{ $order->buyer ? $order->buyer->name : '-' }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ordered Items Snapshot -->
            <div class="card card-custom p-4 border mb-4">
                <h6 class="fw-bold text-dark mb-3">Item Produk yang Dipesan (Snapshot)</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light small text-muted">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga Snapshot</th>
                                <th class="text-end">Subtotal Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td><strong class="text-dark small">{{ $item->product_name_snapshot }}</strong></td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($item->item_subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 bg-light rounded-3 small mt-2">
                    <div class="mb-1"><strong>Waktu Rencana Pengambilan:</strong> {{ $order->pickup_time }}</div>
                    @if($order->buyer_note)
                        <div><strong>Catatan Khusus Pembeli:</strong> {{ $order->buyer_note }}</div>
                    @endif
                </div>
            </div>

            <!-- Order History Timeline Log -->
            <div class="card card-custom p-4 border">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2" style="color: #D32F2F;"></i>Riwayat Status &amp; Audit Trail</h6>
                @include('layouts.partials.order-timeline', ['histories' => $order->statusHistories])
            </div>
        </div>
    </div>
</div>
@endsection
