@extends('layouts.app')

@section('title', 'Manajemen Transaksi Marketplace')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-receipt-cutoff text-success me-2"></i>Seluruh Transaksi Marketplace</h3>
            <small class="text-muted">Pengawasan transaksi, status pesanan, pembayaran, dan biaya penanganan platform</small>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
        </a>
    </div>

    <!-- Filter Buttons -->
    <div class="d-flex gap-2 mb-4 overflow-auto pb-2">
        <a href="{{ route('admin.transactions') }}" class="btn btn-sm rounded-pill {{ !$status && !$paymentStatus ? 'btn-success' : 'btn-outline-secondary' }}">
            Semua Transaksi
        </a>
        <a href="{{ route('admin.transactions', ['status' => 'Selesai']) }}" class="btn btn-sm rounded-pill {{ $status === 'Selesai' ? 'btn-success' : 'btn-outline-secondary' }}">
            Pesanan Selesai
        </a>
        <a href="{{ route('admin.transactions', ['status' => 'Menunggu Konfirmasi']) }}" class="btn btn-sm rounded-pill {{ $status === 'Menunggu Konfirmasi' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">
            Menunggu Konfirmasi
        </a>
        <a href="{{ route('admin.transactions', ['payment_status' => 'Berhasil']) }}" class="btn btn-sm rounded-pill {{ $paymentStatus === 'Berhasil' ? 'btn-info text-white' : 'btn-outline-info' }}">
            Pembayaran Lunas
        </a>
    </div>

    <div class="card card-custom p-4 border">
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Toko UMKM</th>
                            <th>Pembeli</th>
                            <th>Subtotal UMKM</th>
                            <th>Biaya Platform</th>
                            <th>Total Gross</th>
                            <th>Status Pesanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $ord)
                            <tr>
                                <td>
                                    <strong class="text-dark small d-block">{{ $ord->order_code }}</strong>
                                    <small class="text-muted">{{ $ord->created_at->format('d M, H:i') }} WIB</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border small">{{ $ord->umkm ? $ord->umkm->business_name : '-' }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $ord->buyer ? $ord->buyer->name : 'Pembeli' }}</div>
                                    <small class="text-muted">{{ $ord->buyer ? $ord->buyer->email : '-' }}</small>
                                </td>
                                <td class="small fw-semibold text-dark">
                                    Rp {{ number_format($ord->subtotal, 0, ',', '.') }}
                                </td>
                                <td class="small fw-semibold text-success">
                                    Rp {{ number_format($ord->handling_fee, 0, ',', '.') }}
                                </td>
                                <td class="small fw-bold text-dark">
                                    Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($ord->order_status === 'Selesai')
                                        <span class="badge bg-success rounded-pill px-3 py-1">Selesai</span>
                                    @elseif(in_array($ord->order_status, ['Dibatalkan', 'Ditolak']))
                                        <span class="badge bg-secondary rounded-pill px-3 py-1">{{ $ord->order_status }}</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1">{{ $ord->order_status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.transactions.show', $ord->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                        Detail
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
                Tidak ada data transaksi ditemukan.
            </div>
        @endif
    </div>
</div>
@endsection
