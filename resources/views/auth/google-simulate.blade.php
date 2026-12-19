@extends('layouts.app')

@section('title', 'Masuk Akun Google (Simulasi)')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            <div class="card card-custom p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle d-inline-flex p-3 mb-3" style="background: #FEF2F2; color: #D32F2F;">
                        <i class="bi bi-google fs-1"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Simulasi Akun Google UMC</h4>
                    <p class="text-muted small">Pilih salah satu akun civitas akademika atau masukkan akun Google Anda untuk login otomatis.</p>
                </div>

                <!-- 1-Tap Presets -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Pilih Akun Mahasiswa:</label>

                    <form action="{{ route('auth.google.post') }}" method="POST" class="mb-2">
                        @csrf
                        <input type="hidden" name="email" value="ahmad.fauzi@student.umc.ac.id">
                        <input type="hidden" name="name" value="Ahmad Fauzi (Mahasiswa TI UMC)">
                        <button type="submit" class="btn btn-outline-umc w-100 p-2 text-start d-flex align-items-center rounded-3">
                            <div class="text-white rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 36px; height: 36px; background: #D32F2F;">
                                A
                            </div>
                            <div>
                                <strong class="d-block text-dark">Ahmad Fauzi</strong>
                                <small class="text-muted">ahmad.fauzi@student.umc.ac.id (Mahasiswa TI)</small>
                            </div>
                        </button>
                    </form>

                    <form action="{{ route('auth.google.post') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="dewi.lestari@student.umc.ac.id">
                        <input type="hidden" name="name" value="Dewi Lestari (Mahasiswi FEB UMC)">
                        <button type="submit" class="btn btn-outline-umc w-100 p-2 text-start d-flex align-items-center rounded-3">
                            <div class="text-white rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 36px; height: 36px; background: #991B1B;">
                                D
                            </div>
                            <div>
                                <strong class="d-block text-dark">Dewi Lestari</strong>
                                <small class="text-muted">dewi.lestari@student.umc.ac.id (Mahasiswi FEB)</small>
                            </div>
                        </button>
                    </form>
                </div>

                <div class="text-center position-relative my-4">
                    <hr class="text-muted">
                    <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">atau gunakan akun lain</span>
                </div>

                <!-- Custom Google Account -->
                <form action="{{ route('auth.google.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Google / Kampus</label>
                        <input type="email" name="email" class="form-control" placeholder="budi@student.umc.ac.id" required>
                    </div>
                    <button type="submit" class="btn btn-umc w-100 py-2 rounded-pill">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk dengan Akun Ini
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="text-muted small text-decoration-none">Kembali ke halaman login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
