@extends('layouts.app')

@section('title', 'Manajemen UMKM Kampus UMC')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-shop text-success me-2"></i>Daftar Toko UMKM Kampus UMC</h3>
            <small class="text-muted">Kelola data mitra usaha, status verifikasi, dan pantau operasional toko</small>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
        </a>
    </div>

    <div class="card card-custom p-4 border">
        @if($umkms->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Nama Toko UMKM</th>
                            <th>Pemilik (Seller)</th>
                            <th>Kategori</th>
                            <th>Jam Buka</th>
                            <th>Status Operasional</th>
                            <th>Jumlah Produk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($umkms as $u)
                            <tr>
                                <td>
                                    <strong class="text-dark d-block">{{ $u->business_name }}</strong>
                                    <small class="text-muted">{{ Str::limit($u->address, 50) }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $u->seller ? $u->seller->name : '-' }}</div>
                                    <small class="text-muted">{{ $u->phone }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $u->category }}</span></td>
                                <td class="small text-secondary">{{ $u->operating_hours }}</td>
                                <td>
                                    @if($u->opening_status === 'open')
                                        <span class="badge bg-success rounded-pill px-3 py-1">Buka</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill px-3 py-1">Tutup</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                        {{ $u->products->count() }} Menu
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $umkms->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                Belum ada data toko UMKM aktif.
            </div>
        @endif
    </div>
</div>
@endsection
