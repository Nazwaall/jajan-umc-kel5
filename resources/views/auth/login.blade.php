@extends('layouts.app')

@section('title', 'Masuk Akun')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            <div class="card card-custom p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle d-inline-flex p-3 mb-2" style="background: #FEF2F2; color: #D32F2F;">
                        <i class="bi bi-person-circle fs-1"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Selamat Datang</h3>
                    <p class="text-muted small">Masuk ke akun Jajanku (Marketplace UMKM Universitas Muhammadiyah Cirebon)</p>
                </div>

                <!-- Google OAuth 1-Click Login (Red & White Style) -->
                <div class="mb-4">
                    <a href="{{ route('auth.google') }}" class="btn btn-outline-umc w-100 py-2 d-flex align-items-center justify-content-center shadow-sm rounded-pill fw-semibold">
                        <i class="bi bi-google me-2"></i>
                        Masuk dengan Akun Google
                    </a>
                    <div class="text-center position-relative my-4">
                        <hr class="text-muted">
                        <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">atau email password</span>
                    </div>
                </div>

                <!-- Email & Password Form -->
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <div class="input-group umc-input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="nama@umc.ac.id" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Kata Sandi</label>
                        <div class="input-group umc-input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="loginPassword" name="password" class="form-control" placeholder="••••••••" required>
                            <button type="button" class="umc-eye-btn" data-toggle-password="loginPassword" aria-label="Lihat atau sembunyikan kata sandi" title="Lihat / Sembunyikan Kata Sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                    </div>

                    <button type="submit" class="btn btn-umc w-100 py-2 rounded-pill mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="border-top pt-3 text-center">
                    <p class="small text-muted mb-2">Belum memiliki toko UMKM?</p>
                    <a href="{{ route('seller.register') }}" class="btn btn-outline-umc rounded-pill w-100 py-2 small">
                        <i class="bi bi-shop me-1"></i> Registrasi Mandiri Toko UMKM
                    </a>
                </div>

                <!-- Preset Demo Accounts Guide -->
                <div class="mt-4 p-3 rounded-3 border" style="background: #FEF2F2; border-color: #FECACA !important;">
                    <small class="fw-bold d-block text-dark mb-2"><i class="bi bi-lightning-charge-fill me-1" style="color: #D32F2F;"></i> Masuk Cepat Demo (1-Klik):</small>
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        <a href="{{ route('quick.login', 'buyer') }}" class="btn btn-sm btn-umc rounded-pill px-3" style="font-size: 0.75rem;">Pembeli</a>
                        <a href="{{ route('quick.login', 'seller1') }}" class="btn btn-sm btn-outline-umc rounded-pill px-3" style="font-size: 0.75rem;">Penjual 1</a>
                        <a href="{{ route('quick.login', 'seller2') }}" class="btn btn-sm btn-outline-umc rounded-pill px-3" style="font-size: 0.75rem;">Penjual 2</a>
                        <a href="{{ route('quick.login', 'admin') }}" class="btn btn-sm btn-outline-umc rounded-pill px-3" style="font-size: 0.75rem;">Admin</a>
                    </div>
                    <small class="text-muted d-block" style="font-size: 0.74rem;">Atau login manual (Password: <code>password</code>): <code>admin@umc.ac.id</code>, <code>kantin.siti@umc.ac.id</code>, <code>ahmad.fauzi@student.umc.ac.id</code></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
