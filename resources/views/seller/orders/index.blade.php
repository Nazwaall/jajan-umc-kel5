@extends('layouts.app')

@section('title', 'Kelola Pesanan - ' . $umkm->business_name)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-clipboard-check-fill text-success me-2"></i>Kelola Pesanan Masuk</h3>
            <small class="text-muted">Toko: {{ $umkm->business_name }}</small>
        </div>
        <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <!-- Status Filter Tabs -->
    <div class="d-flex gap-2 mb-4 overflow-auto pb-2">
        <a href="{{ route('seller.orders') }}" class="btn btn-sm rounded-pill {{ !$status ? 'btn-success' : 'btn-outline-secondary' }}">
            Semua Pesanan
        </a>
        <a href="{{ route('seller.orders', ['status' => 'Menunggu Konfirmasi']) }}" class="btn btn-sm rounded-pill {{ $status === 'Menunggu Konfirmasi' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark' }}">
            Menunggu Konfirmasi
        </a>
        <a href="{{ route('seller.orders', ['status' => 'Sedang Diproses']) }}" class="btn btn-sm rounded-pill {{ $status === 'Sedang Diproses' ? 'btn-success' : 'btn-outline-secondary' }}">
            Sedang Diproses
        </a>
        <a href="{{ route('seller.orders', ['status' => 'Siap Diambil']) }}" class="btn btn-sm rounded-pill {{ $status === 'Siap Diambil' ? 'btn-success' : 'btn-outline-secondary' }}">
            Siap Diambil
        </a>
        <a href="{{ route('seller.orders', ['status' => 'Menunggu Konfirmasi Pembeli']) }}" class="btn btn-sm rounded-pill {{ $status === 'Menunggu Konfirmasi Pembeli' ? 'btn-success' : 'btn-outline-secondary' }}">
            Menunggu Konfirmasi Pembeli
        </a>
        <a href="{{ route('seller.orders', ['status' => 'Selesai']) }}" class="btn btn-sm rounded-pill {{ $status === 'Selesai' ? 'btn-success' : 'btn-outline-secondary' }}">
            Selesai
        </a>
        <a href="{{ route('seller.orders', ['status' => 'Menunggu Persetujuan Pembatalan']) }}" class="btn btn-sm rounded-pill {{ $status === 'Menunggu Persetujuan Pembatalan' ? 'btn-danger text-white' : 'btn-outline-danger' }}">
            Pengajuan Pembatalan
        </a>
    </div>

    <!-- Orders Table Card -->
    <div class="card card-custom p-4 border">
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr class="small text-muted">
                            <th>Kode Transaksi</th>
                            <th>Pembeli</th>
                            <th>Item Pesanan</th>
                            <th>Waktu Pengambilan</th>
                            <th>Hak UMKM (Subtotal)</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>
                                    <strong class="text-dark small">{{ $order->order_code }}</strong>
                                    <small class="text-muted d-block">{{ $order->created_at->format('d M, H:i') }} WIB</small>
                                </td>
                                <td>
                                    <strong class="text-dark small d-block">{{ $order->buyer ? $order->buyer->name : 'Pembeli' }}</strong>
                                    <small class="text-muted"><i class="bi bi-telephone"></i> {{ $order->buyer ? $order->buyer->phone : '-' }}</small>
                                </td>
                                <td class="small">
                                    <ul class="list-unstyled mb-0">
                                        @foreach($order->items as $item)
                                            <li>{{ $item->quantity }}x {{ $item->product_name_snapshot }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="small text-secondary">
                                    <span class="badge bg-light text-dark border">{{ $order->pickup_time }}</span>
                                </td>
                                <td class="fw-bold text-success small">
                                    Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($order->order_status === 'Menunggu Konfirmasi')
                                        <span class="badge bg-warning text-dark">Perlu Konfirmasi</span>
                                    @elseif($order->order_status === 'Dikonfirmasi')
                                        <span class="badge bg-info text-dark">Dikonfirmasi</span>
                                    @elseif($order->order_status === 'Sedang Diproses')
                                        <span class="badge bg-primary">Sedang Diproses</span>
                                    @elseif($order->order_status === 'Siap Diambil')
                                        <span class="badge bg-success">Siap Diambil</span>
                                    @elseif($order->order_status === 'Menunggu Konfirmasi Pembeli')
                                        <span class="badge bg-secondary">Menunggu Pembeli</span>
                                    @elseif($order->order_status === 'Selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($order->order_status === 'Menunggu Persetujuan Pembatalan')
                                        <span class="badge bg-danger">Minta Batal</span>
                                    @else
                                        <span class="badge bg-light text-dark border">{{ $order->order_status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('seller.orders.show', $order->id) }}" class="btn btn-sm btn-umc rounded-pill px-3">
                                        Kelola <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 text-muted"></i>
                Tidak ada pesanan pada kategori filter ini.
            </div>
        @endif
    </div>
</div>
@endsection
