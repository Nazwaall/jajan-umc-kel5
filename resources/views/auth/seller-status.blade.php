@extends('layouts.app')

@section('title', 'Status Pendaftaran Penjual')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-custom p-4 p-md-5">
                <div class="text-center mb-4">
                    @if($registration && $registration->registration_status === 'Disetujui')
                        <div class="bg-success text-white rounded-circle d-inline-flex p-3 mb-3 shadow">
                            <i class="bi bi-check-circle-fill fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-success">Pendaftaran Disetujui!</h3>
                        <p class="text-muted">Toko UMKM Anda telah aktif dan dapat langsung digunakan untuk menerima pesanan.</p>
                    @elseif($registration && $registration->registration_status === 'Perlu Perbaikan')
                        <div class="bg-warning text-dark rounded-circle d-inline-flex p-3 mb-3 shadow">
                            <i class="bi bi-exclamation-circle-fill fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-warning">Perlu Perbaikan Data</h3>
                        <p class="text-muted">Admin telah memeriksa formulir Anda dan meminta beberapa perbaikan data/dokumen.</p>
                    @elseif($registration && $registration->registration_status === 'Ditolak')
                        <div class="bg-danger text-white rounded-circle d-inline-flex p-3 mb-3 shadow">
                            <i class="bi bi-x-circle-fill fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-danger">Pendaftaran Belum Disetujui</h3>
                        <p class="text-muted">Mohon maaf, pendaftaran toko Anda ditolak oleh administrator.</p>
                    @else
                        <div class="bg-primary text-white rounded-circle d-inline-flex p-3 mb-3 shadow">
                            <i class="bi bi-hourglass-split fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-primary">Menunggu Persetujuan Admin</h3>
                        <p class="text-muted">Data pendaftaran dan dokumen toko Anda sedang dalam antrean verifikasi tim Admin UMC.</p>
                    @endif
                </div>

                @if($registration)
                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="row g-2 small">
                            <div class="col-5 text-muted">Nama Pemilik:</div>
                            <div class="col-7 fw-semibold">{{ $registration->owner_name }}</div>
                            <div class="col-5 text-muted">Nama Toko:</div>
                            <div class="col-7 fw-semibold">{{ $registration->business_name }}</div>
                            <div class="col-5 text-muted">Kategori Usaha:</div>
                            <div class="col-7">{{ $registration->business_category }}</div>
                            <div class="col-5 text-muted">Tanggal Daftar:</div>
                            <div class="col-7">{{ $registration->created_at->format('d M Y, H:i') }} WIB</div>
                            <div class="col-5 text-muted">Status:</div>
                            <div class="col-7">
                                @if($registration->registration_status === 'Disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($registration->registration_status === 'Perlu Perbaikan')
                                    <span class="badge bg-warning text-dark">Perlu Perbaikan</span>
                                @elseif($registration->registration_status === 'Ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-primary">Menunggu Verifikasi</span>
                                @endif
                            </div>
                        </div>

                        @if($registration->rejection_reason)
                            <div class="alert alert-danger mt-3 mb-0 small">
                                <strong>Catatan dari Admin:</strong><br>
                                {{ $registration->rejection_reason }}
                            </div>
                        @endif
                    </div>
                @endif

                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                    @if($registration && $registration->registration_status === 'Disetujui')
                        <a href="{{ route('seller.dashboard') }}" class="btn btn-success rounded-pill px-4 py-2">
                            <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard Toko Sekarang
                        </a>
                    @else
                        <a href="{{ route('buyer.catalog') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-shop me-1"></i> Lihat Katalog Publik
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4 w-100">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </form>
                    @endif
                </div>

                <div class="text-center mt-4">
                    <small class="text-muted">Butuh bantuan verifikasi cepat? Hubungi pengelola unit usaha UMC di <strong>admin@umc.ac.id</strong></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
