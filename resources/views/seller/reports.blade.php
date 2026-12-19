@extends('layouts.app')

@section('title', 'Laporan Penjualan & Settlement')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-graph-up-arrow text-danger me-2"></i>Laporan Penjualan &amp; Settlement</h3>
            <small class="text-muted">Toko: {{ $umkm->business_name }}</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('seller.reports.export_pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-umc rounded-pill px-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Ekspor PDF
            </a>
            <a href="{{ route('seller.reports.export_excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-outline-umc rounded-pill px-3">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel (.xlsx)
            </a>
            <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Date Filter Form -->
    <div class="card card-custom p-3 border mb-4">
        <form action="{{ route('seller.reports') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light">Dari:</span>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light">Sampai:</span>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                    <i class="bi bi-funnel me-1"></i> Filter Periode
                </button>
                <a href="{{ route('seller.reports') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-custom p-4 border bg-success bg-opacity-10">
                <small class="text-muted fw-semibold">Total Pendapatan Bersih (Pesanan Selesai)</small>
                <h2 class="fw-bold text-success mb-1">Rp {{ number_format($totalCompletedSales, 0, ',', '.') }}</h2>
                <small class="text-secondary">Periode: {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom p-4 border bg-primary bg-opacity-10">
                <small class="text-muted fw-semibold">Jumlah Transaksi Selesai</small>
                <h2 class="fw-bold text-primary mb-1">{{ $totalCompletedOrders }} Transaksi</h2>
                <small class="text-secondary">Semua pesanan yang telah dikonfirmasi diterima pembeli</small>
            </div>
        </div>
    </div>

    <!-- Settlement Overview (FR-067) -->
    <div class="card card-custom p-4 border mb-4">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-bank text-success me-2"></i>Status Pencairan Dana (Settlement Payment Gateway)</h5>
        @if($distributions->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>ID Distribusi</th>
                            <th>Kode Transaksi</th>
                            <th>Hak Dana UMKM</th>
                            <th>Status Settlement</th>
                            <th>Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distributions as $dist)
                            <tr>
                                <td class="small text-muted">#DIST-{{ $dist->id }}</td>
                                <td>
                                    <strong class="text-dark small">{{ $dist->payment && $dist->payment->order ? $dist->payment->order->order_code : '-' }}</strong>
                                </td>
                                <td class="fw-bold text-success">
                                    Rp {{ number_format($dist->distribution_amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($dist->settlement_status === 'Berhasil')
                                        <span class="badge bg-success rounded-pill px-3 py-1">Berhasil Diselesaikan</span>
                                    @elseif($dist->settlement_status === 'Diproses')
                                        <span class="badge bg-primary rounded-pill px-3 py-1">Sedang Diproses</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Menunggu Settlement</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    {{ $dist->settled_at ? $dist->settled_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted small mb-0">Belum ada riwayat settlement untuk toko Anda.</p>
        @endif
    </div>

    <!-- Completed Orders Table -->
    <div class="card card-custom p-4 border">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-receipt text-success me-2"></i>Rincian Transaksi Selesai</h5>
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Kode</th>
                            <th>Pembeli</th>
                            <th>Waktu Transaksi</th>
                            <th>Total Belanja</th>
                            <th>Hak Bersih UMKM</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $ord)
                            <tr>
                                <td><strong class="text-dark small">{{ $ord->order_code }}</strong></td>
                                <td class="small">{{ $ord->buyer ? $ord->buyer->name : 'Pembeli' }}</td>
                                <td class="small text-muted">{{ $ord->completed_at ? $ord->completed_at->format('d M Y, H:i') : $ord->created_at->format('d M Y, H:i') }}</td>
                                <td class="small">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                <td class="fw-bold text-success small">Rp {{ number_format($ord->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        @else
            <p class="text-muted small mb-0">Tidak ada transaksi selesai pada periode ini.</p>
        @endif
    </div>
</div>
@endsection
