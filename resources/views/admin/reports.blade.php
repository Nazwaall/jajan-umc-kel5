@extends('layouts.app')

@section('title', 'Laporan Sistem & Pendapatan Platform')

@section('content')
<div class="container-fluid px-2 px-lg-3 py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-bar-graph-fill me-2" style="color: #D32F2F;"></i>Laporan Transaksi &amp; Pendapatan Platform</h3>
            <small class="text-muted">Rekap transaksi, pembagian split payment UMKM &amp; platform, serta ekspor PDF/Excel</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.reports.export_pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-umc rounded-pill px-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Ekspor PDF
            </a>
            <a href="{{ route('admin.reports.export_excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-outline-umc rounded-pill px-3">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel (.xlsx)
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Date Filter Form -->
    <div class="card card-custom p-3 mb-4">
        <form action="{{ route('admin.reports') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white">Dari:</span>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white">Sampai:</span>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-umc rounded-pill px-3">
                    <i class="bi bi-funnel me-1"></i> Filter Periode
                </button>
                <a href="{{ route('admin.reports') }}" class="btn btn-sm btn-outline-umc rounded-pill px-3">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 h-100">
                <small class="text-muted fw-semibold">Transaksi Lunas (Periode)</small>
                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $totalPaidCount }}</h3>
                <small class="text-muted">Pembayaran terverifikasi</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 h-100">
                <small class="text-muted fw-semibold">Total Nilai Gross</small>
                <h4 class="fw-bold text-dark mb-0 mt-1">Rp {{ number_format($totalGross, 0, ',', '.') }}</h4>
                <small class="text-muted">Keseluruhan dana masuk</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 h-100">
                <small class="text-muted fw-semibold">Alokasi Hak UMKM</small>
                <h4 class="fw-bold text-dark mb-0 mt-1">Rp {{ number_format($totalUmkmShare, 0, ',', '.') }}</h4>
                <small class="text-muted">Bagian seluruh toko mitra</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card card-custom p-4 h-100" style="background: #FEF2F2;">
                <small class="fw-semibold" style="color: #991B1B;">Pendapatan Biaya Penanganan</small>
                <h4 class="fw-bold mb-0 mt-1" style="color: #D32F2F;">Rp {{ number_format($totalPlatformFee, 0, ',', '.') }}</h4>
                <small class="text-muted">Hak pendapatan platform UMC</small>
            </div>
        </div>
    </div>

    <!-- Report Table -->
    <div class="card card-custom p-4">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-table me-2" style="color: #D32F2F;"></i>Data Transaksi Periode Terpilih</h5>
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="small text-muted" style="background: #FEF2F2;">
                        <tr>
                            <th>Kode Order</th>
                            <th>Tanggal</th>
                            <th>Toko UMKM</th>
                            <th>Pembeli</th>
                            <th>Hak UMKM</th>
                            <th>Biaya Platform</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $ord)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.transactions.show', $ord->id) }}" class="fw-bold text-decoration-none">
                                        {{ $ord->order_code }}
                                    </a>
                                </td>
                                <td class="small text-muted">{{ $ord->created_at->format('d M Y, H:i') }}</td>
                                <td class="small fw-semibold">{{ $ord->umkm ? $ord->umkm->business_name : '-' }}</td>
                                <td class="small">{{ $ord->buyer ? $ord->buyer->name : '-' }}</td>
                                <td class="small">Rp {{ number_format($ord->subtotal, 0, ',', '.') }}</td>
                                <td class="small fw-semibold" style="color: #D32F2F;">Rp {{ number_format($ord->handling_fee, 0, ',', '.') }}</td>
                                <td class="fw-bold text-dark small">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1" style="background: #FEF2F2; color: #B71C1C; border: 1px solid #FECACA;">
                                        {{ $ord->order_status }}
                                    </span>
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
            <p class="text-muted small mb-0">Tidak ada transaksi pada periode tanggal tersebut.</p>
        @endif
    </div>
</div>
@endsection
