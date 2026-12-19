@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran Penjual')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-patch-check-fill text-warning me-2"></i>Verifikasi Pendaftaran Penjual</h3>
            <small class="text-muted">Periksa keabsahan identitas, informasi toko, dan dokumen pendukung UMKM</small>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
        </a>
    </div>

    <!-- Filter Status -->
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('admin.verifications') }}" class="btn btn-sm rounded-pill {{ !$status ? 'btn-success' : 'btn-outline-secondary' }}">
            Semua Pendaftaran
        </a>
        <a href="{{ route('admin.verifications', ['status' => 'Menunggu Persetujuan']) }}" class="btn btn-sm rounded-pill {{ $status === 'Menunggu Persetujuan' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark' }}">
            Menunggu Persetujuan
        </a>
        <a href="{{ route('admin.verifications', ['status' => 'Disetujui']) }}" class="btn btn-sm rounded-pill {{ $status === 'Disetujui' ? 'btn-success' : 'btn-outline-secondary' }}">
            Disetujui
        </a>
        <a href="{{ route('admin.verifications', ['status' => 'Perlu Perbaikan']) }}" class="btn btn-sm rounded-pill {{ $status === 'Perlu Perbaikan' ? 'btn-info text-white' : 'btn-outline-info' }}">
            Perlu Perbaikan
        </a>
        <a href="{{ route('admin.verifications', ['status' => 'Ditolak']) }}" class="btn btn-sm rounded-pill {{ $status === 'Ditolak' ? 'btn-danger' : 'btn-outline-danger' }}">
            Ditolak
        </a>
    </div>

    <div class="card card-custom p-4 border">
        @if($registrations->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Nama Toko UMKM</th>
                            <th>Pemilik Usaha</th>
                            <th>Kategori</th>
                            <th>Tanggal Daftar</th>
                            <th>Status Verifikasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $reg)
                            <tr>
                                <td>
                                    <strong class="text-dark small d-block">{{ $reg->business_name }}</strong>
                                    <small class="text-muted">{{ Str::limit($reg->business_address, 45) }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $reg->owner_name }}</div>
                                    <small class="text-muted"><i class="bi bi-telephone"></i> {{ $reg->phone }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $reg->business_category }}</span></td>
                                <td class="small text-muted">{{ $reg->created_at->format('d M Y, H:i') }} WIB</td>
                                <td>
                                    @if($reg->registration_status === 'Disetujui')
                                        <span class="badge bg-success rounded-pill px-3 py-1">Disetujui</span>
                                    @elseif($reg->registration_status === 'Perlu Perbaikan')
                                        <span class="badge bg-info text-white rounded-pill px-3 py-1">Perlu Perbaikan</span>
                                    @elseif($reg->registration_status === 'Ditolak')
                                        <span class="badge bg-danger rounded-pill px-3 py-1">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Menunggu Persetujuan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.verifications.show', $reg->id) }}" class="btn btn-sm btn-umc rounded-pill px-3">
                                        Periksa Berkas
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $registrations->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                Tidak ada data pendaftaran penjual.
            </div>
        @endif
    </div>
</div>
@endsection
