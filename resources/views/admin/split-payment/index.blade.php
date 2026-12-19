@extends('layouts.app')

@section('title', 'Monitoring Split Payment & Settlement')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-pie-chart-fill text-success me-2"></i>Monitoring Split Payment & Settlement</h3>
            <small class="text-muted">Pantau pembagian pembayaran antara hak UMKM dan platform serta pencairan dana settlement</small>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
        </a>
    </div>

    <!-- Summary Metrics (FR-075, FR-076) -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-4 border bg-white h-100">
                <small class="text-muted fw-semibold">Total Hak Dana UMKM (Telah Dialokasikan)</small>
                <h3 class="fw-bold text-primary mb-1">Rp {{ number_format($totalUmkmDistributed, 0, ',', '.') }}</h3>
                <small class="text-secondary">Porsi nilai produk untuk seluruh mitra toko</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 border bg-success bg-opacity-10 border-success border-opacity-50 h-100">
                <small class="text-dark fw-semibold">Total Pendapatan Biaya Penanganan</small>
                <h3 class="fw-bold text-success mb-1">Rp {{ number_format($totalPlatformRevenue, 0, ',', '.') }}</h3>
                <small class="text-secondary">Porsi hak platform UMC</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 border bg-warning bg-opacity-10 border-warning border-opacity-50 h-100">
                <small class="text-dark fw-semibold">Menunggu Settlement</small>
                <h3 class="fw-bold text-dark mb-1">{{ $pendingSettlementsCount }} Alokasi</h3>
                <small class="text-secondary">Perlu verifikasi penyelesaian pencairan dana</small>
            </div>
        </div>
    </div>

    <!-- Distributions Table -->
    <div class="card card-custom p-4 border">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-receipt text-success me-2"></i>Daftar Alokasi Pembagian Dana Transaksi</h5>
        @if($distributions->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>ID Distribusi</th>
                            <th>Kode Transaksi</th>
                            <th>Penerima Dana</th>
                            <th>Nominal Alokasi</th>
                            <th>Status Settlement</th>
                            <th>Waktu Transaksi</th>
                            <th class="text-center">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distributions as $dist)
                            <tr>
                                <td class="small text-muted">#SPLIT-{{ $dist->id }}</td>
                                <td>
                                    <strong class="text-dark small">
                                        {{ $dist->payment && $dist->payment->order ? $dist->payment->order->order_code : '-' }}
                                    </strong>
                                </td>
                                <td>
                                    @if($dist->recipient_type === 'umkm')
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                                            <i class="bi bi-shop me-1"></i> UMKM: {{ $dist->payment && $dist->payment->order && $dist->payment->order->umkm ? $dist->payment->order->umkm->business_name : 'UMKM' }}
                                        </span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                                            <i class="bi bi-mortarboard me-1"></i> Platform UMC (Biaya Layanan)
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-bold {{ $dist->recipient_type === 'umkm' ? 'text-dark' : 'text-success' }}">
                                    Rp {{ number_format($dist->distribution_amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($dist->settlement_status === 'Berhasil')
                                        <span class="badge bg-success rounded-pill px-3 py-1">Selesai (Berhasil)</span>
                                    @elseif($dist->settlement_status === 'Diproses')
                                        <span class="badge bg-info text-white rounded-pill px-3 py-1">Sedang Diproses</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Menunggu Settlement</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $dist->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-center">
                                    @if($dist->settlement_status !== 'Berhasil')
                                        <form action="{{ route('admin.split_payment.settle', $dist->id) }}" method="POST" onsubmit="return confirm('Tandai settlement dana ini berhasil?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 small">
                                                <i class="bi bi-check2 me-1"></i> Selesaikan
                                            </button>
                                        </form>
                                    @else
                                        <small class="text-muted"><i class="bi bi-check-all text-success"></i> Selesai</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $distributions->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                Belum ada data distribusi split payment.
            </div>
        @endif
    </div>
</div>
@endsection
