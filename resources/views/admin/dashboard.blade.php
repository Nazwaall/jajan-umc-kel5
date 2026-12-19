@extends('layouts.app')

@section('title', 'Admin Dashboard - Jajanku')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-shield-check text-success me-2"></i>Admin Dashboard Marketplace</h3>
            <small class="text-muted">Universitas Muhammadiyah Cirebon - Panel Pengawasan & Manajemen Operasional</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.handling_fee') }}" class="btn btn-outline-success btn-sm rounded-pill">
                <i class="bi bi-gear-wide-connected me-1"></i> Atur Biaya Penanganan
            </a>
            <a href="{{ route('admin.verifications') }}" class="btn btn-warning btn-sm rounded-pill text-dark fw-bold">
                <i class="bi bi-patch-check me-1"></i> Verifikasi Penjual ({{ $pendingVerifications }})
            </a>
        </div>
    </div>

    <!-- Marketplace Main Statistics Cards (FR-068) -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 border bg-white h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">Total Pembeli Terdaftar</small>
                        <h3 class="fw-bold text-dark mb-0 mt-1">{{ $buyersCount }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Mahasiswa, Dosen & Civitas UMC</small>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 border bg-white h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">UMKM Aktif & Disetujui</small>
                        <h3 class="fw-bold text-dark mb-0 mt-1">{{ $activeUmkmCount }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="bi bi-shop-window fs-4"></i>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Kantin & usaha sekitar kampus</small>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 border bg-warning bg-opacity-10 border-warning border-opacity-50 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-dark fw-semibold">Menunggu Verifikasi</small>
                        <h3 class="fw-bold text-dark mb-0 mt-1">{{ $pendingVerifications }}</h3>
                    </div>
                    <div class="bg-warning text-dark rounded-circle p-3">
                        <i class="bi bi-hourglass-top fs-4"></i>
                    </div>
                </div>
                <small class="text-dark mt-2 d-block">Pendaftaran penjual baru</small>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 border bg-white h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">Total Transaksi Lunas</small>
                        <h3 class="fw-bold text-dark mb-0 mt-1">{{ $totalTransactionsCount }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 text-info rounded-circle p-3">
                        <i class="bi bi-receipt-cutoff fs-4"></i>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Via Split Payment Gateway</small>
            </div>
        </div>
    </div>

    <!-- Financial & Split Payment Highlights -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-4 border bg-white h-100">
                <small class="text-muted fw-semibold">Total Nilai Transaksi (Gross)</small>
                <h3 class="fw-bold text-dark mb-1">Rp {{ number_format($totalGrossVolume, 0, ',', '.') }}</h3>
                <small class="text-secondary">Akumulasi seluruh transaksi lunas di platform</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 border bg-success bg-opacity-10 border-success border-opacity-50 h-100">
                <small class="text-dark fw-semibold">Pendapatan Platform UMC (Biaya Penanganan)</small>
                <h3 class="fw-bold text-success mb-1">Rp {{ number_format($totalPlatformFeeRevenue, 0, ',', '.') }}</h3>
                <small class="text-secondary">
                    Pengaturan aktif: 
                    @if($activeFeeSetting->fee_type === 'percentage')
                        {{ $activeFeeSetting->fee_value }}% per transaksi
                    @else
                        Rp {{ number_format($activeFeeSetting->fee_value, 0, ',', '.') }} tetap per transaksi
                    @endif
                </small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 border bg-info bg-opacity-10 border-info border-opacity-50 h-100">
                <small class="text-dark fw-semibold">Hak Penjual / UMKM Dialokasikan</small>
                <h3 class="fw-bold text-primary mb-1">Rp {{ number_format($totalUmkmRevenue, 0, ',', '.') }}</h3>
                <small class="text-secondary">Dialokasikan ke rekening UMKM via Split Payment</small>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Pills -->
    <div class="card card-custom p-3 border mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.verifications') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-patch-check me-1"></i> Verifikasi Penjual
            </a>
            <a href="{{ route('admin.umkm') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-shop me-1"></i> Data UMKM
            </a>
            <a href="{{ route('admin.transactions') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-receipt me-1"></i> Semua Transaksi
            </a>
            <a href="{{ route('admin.split_payment') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-pie-chart me-1"></i> Monitoring Split Payment
            </a>
            <a href="{{ route('admin.refunds') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Monitoring Refund
            </a>
            <a href="{{ route('admin.handling_fee') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-cash-coin me-1"></i> Konfigurasi Biaya Penanganan
            </a>
        </div>
    </div>

    <!-- Split Columns: Pending Verifications & Recent Transactions -->
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card card-custom p-4 border h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-hourglass-split text-warning me-2"></i>Antrean Verifikasi Penjual</h5>
                    <a href="{{ route('admin.verifications') }}" class="small text-success text-decoration-none">Semua</a>
                </div>

                @if($pendingRegistrations->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($pendingRegistrations as $reg)
                            <div class="list-group-item px-0 py-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">{{ $reg->business_name }}</h6>
                                        <small class="text-muted d-block">Pemilik: {{ $reg->owner_name }} ({{ $reg->phone }})</small>
                                        <span class="badge bg-light text-secondary border small mt-1">{{ $reg->business_category }}</span>
                                    </div>
                                    <a href="{{ route('admin.verifications.show', $reg->id) }}" class="btn btn-sm btn-warning rounded-pill px-3">
                                        Periksa
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle fs-2 text-success d-block mb-1"></i>
                        Semua pendaftaran telah diverifikasi.
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-custom p-4 border h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-receipt text-success me-2"></i>Aktivitas Transaksi Terbaru</h5>
                    <a href="{{ route('admin.transactions') }}" class="small text-success text-decoration-none">Lihat Semua</a>
                </div>

                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Toko UMKM</th>
                                    <th>Pembeli</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $ord)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.transactions.show', $ord->id) }}" class="fw-bold text-decoration-none">
                                                {{ $ord->order_code }}
                                            </a>
                                        </td>
                                        <td>{{ $ord->umkm ? $ord->umkm->business_name : '-' }}</td>
                                        <td>{{ $ord->buyer ? $ord->buyer->name : '-' }}</td>
                                        <td class="fw-bold text-dark">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if($ord->order_status === 'Selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @elseif(in_array($ord->order_status, ['Dibatalkan', 'Ditolak']))
                                                <span class="badge bg-secondary">{{ $ord->order_status }}</span>
                                            @else
                                                <span class="badge bg-warning text-dark">{{ $ord->order_status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        Belum ada aktivitas transaksi.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
