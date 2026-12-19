@extends('layouts.app')

@section('title', 'Dashboard Toko - ' . $umkm->business_name)

@section('content')
<div class="container py-4">
    <!-- Top Header -->
    <div class="card card-custom p-4 border mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-0">{{ $umkm->business_name }}</h3>
                    <small class="text-secondary">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $umkm->address }} |
                        <i class="bi bi-clock me-1"></i> {{ $umkm->operating_hours }}
                    </small>
                </div>
            </div>

            <!-- Open/Close quick toggle -->
            <div class="d-flex align-items-center gap-2">
                <span class="badge {{ $umkm->opening_status === 'open' ? 'bg-success' : 'bg-secondary' }} px-3 py-2 rounded-pill small">
                    Status Toko: {{ $umkm->opening_status === 'open' ? 'Buka' : 'Tutup' }}
                </span>
                <a href="{{ route('seller.profile') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                    <i class="bi bi-gear me-1"></i> Pengaturan Toko
                </a>
            </div>
        </div>
    </div>

    <!-- Metric Counters (FR-063) -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-3 border border-warning border-opacity-50 bg-warning bg-opacity-10 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">Menunggu Konfirmasi</small>
                        <h2 class="fw-bold text-dark mb-0">{{ $counts['waiting_confirmation'] }}</h2>
                    </div>
                    <div class="bg-warning text-dark rounded-circle p-3">
                        <i class="bi bi-bell-fill fs-4"></i>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Pesanan baru yang perlu Anda terima/tolak</small>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-3 border border-info border-opacity-50 bg-info bg-opacity-10 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">Sedang Diproses</small>
                        <h2 class="fw-bold text-dark mb-0">{{ $counts['processing'] + $counts['confirmed'] }}</h2>
                    </div>
                    <div class="bg-info text-white rounded-circle p-3">
                        <i class="bi bi-fire fs-4"></i>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Dikonfirmasi & sedang dibuat di dapur</small>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-3 border border-primary border-opacity-50 bg-primary bg-opacity-10 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">Siap Diambil</small>
                        <h2 class="fw-bold text-dark mb-0">{{ $counts['ready'] }}</h2>
                    </div>
                    <div class="bg-primary text-white rounded-circle p-3">
                        <i class="bi bi-bag-check fs-4"></i>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Menunggu pembeli datang ke toko</small>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-3 border border-success border-opacity-50 bg-success bg-opacity-10 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">Total Pendapatan Bersih</small>
                        <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</h4>
                    </div>
                    <div class="bg-success text-white rounded-circle p-3">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Hak penjualan dari {{ $counts['completed'] }} pesanan selesai</small>
            </div>
        </div>
    </div>

    <!-- Secondary Alert Counters -->
    <div class="row g-3 mb-4">
        @if($counts['waiting_buyer'] > 0)
            <div class="col-md-6">
                <div class="alert alert-primary d-flex align-items-center justify-content-between p-3 rounded-3 mb-0">
                    <div>
                        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                        <strong>{{ $counts['waiting_buyer'] }} Pesanan Menunggu Konfirmasi Penerimaan Pembeli</strong>
                    </div>
                    <a href="{{ route('seller.orders', ['status' => 'Menunggu Konfirmasi Pembeli']) }}" class="btn btn-sm btn-primary rounded-pill px-3">Lihat</a>
                </div>
            </div>
        @endif

        @if($counts['cancellation_requests'] > 0)
            <div class="col-md-6">
                <div class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-0">
                    <div>
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <strong>{{ $counts['cancellation_requests'] }} Pengajuan Pembatalan Perlu Respon Anda</strong>
                    </div>
                    <a href="{{ route('seller.orders', ['status' => 'Menunggu Persetujuan Pembatalan']) }}" class="btn btn-sm btn-danger rounded-pill px-3">Periksa</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Recent Orders Table -->
    <div class="card card-custom p-4 border">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-receipt text-success me-2"></i>Pesanan Masuk Terbaru</h5>
            <a href="{{ route('seller.orders') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                Lihat Semua Pesanan <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr class="small text-muted">
                            <th>Kode</th>
                            <th>Pembeli</th>
                            <th>Item Produk</th>
                            <th>Rencana Ambil</th>
                            <th>Subtotal Toko</th>
                            <th>Status Pesanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>
                                    <strong class="text-dark small">{{ $order->order_code }}</strong>
                                    <small class="text-muted d-block">{{ $order->created_at->format('H:i') }} WIB</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $order->buyer ? $order->buyer->name : 'Pembeli' }}</div>
                                    <small class="text-muted">{{ $order->buyer ? $order->buyer->phone : '-' }}</small>
                                </td>
                                <td class="small">
                                    {{ $order->items->count() }} macam item
                                </td>
                                <td class="small text-secondary">
                                    {{ $order->pickup_time }}
                                </td>
                                <td class="fw-bold text-success small">
                                    Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($order->order_status === 'Menunggu Konfirmasi')
                                        <span class="badge bg-warning text-dark">Perlu Konfirmasi</span>
                                    @elseif($order->order_status === 'Selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($order->order_status === 'Sedang Diproses')
                                        <span class="badge bg-info text-dark">Diproses</span>
                                    @elseif($order->order_status === 'Siap Diambil')
                                        <span class="badge bg-primary">Siap Diambil</span>
                                    @else
                                        <span class="badge bg-light text-dark border">{{ $order->order_status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('seller.orders.show', $order->id) }}" class="btn btn-sm btn-umc rounded-pill px-3">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Belum ada pesanan masuk ke toko Anda.
            </div>
        @endif
    </div>
</div>
@endsection
