@extends('layouts.app')

@section('title', 'Pendaftaran Penjual UMKM UMC')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom p-4 p-md-5">
                <div class="border-bottom pb-3 mb-4">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold mb-2">
                        <i class="bi bi-shop me-1"></i> Formulir Mitra UMKM
                    </span>
                    <h3 class="fw-bold text-dark mb-1">Registrasi Mandiri Penjual / UMKM</h3>
                    <p class="text-muted small mb-0">Daftarkan usaha Anda di lingkungan Universitas Muhammadiyah Cirebon untuk mulai memasarkan produk kepada civitas akademika.</p>
                </div>

                <div class="alert alert-info border-0 rounded-3 mb-4 small">
                    <i class="bi bi-info-circle-fill me-2 fs-6"></i>
                    <strong>Ketentuan Verifikasi:</strong> Setelah formulir ini dikirimkan, status akun Anda adalah <em>Menunggu Persetujuan Admin</em>. Akun dan toko baru dapat dioperasikan setelah diverifikasi dan disetujui oleh Administrator Kampus UMC.
                </div>

                <form action="{{ route('seller.register.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Bagian 1: Data Pemilik Usaha -->
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-person-badge text-success me-2"></i>1. Identitas Pemilik Usaha</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap Pemilik <span class="text-danger">*</span></label>
                            <input type="text" name="owner_name" class="form-control" placeholder="Contoh: Siti Aminah" value="{{ old('owner_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="08123456789" value="{{ old('phone') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat Email Login <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="nama@gmail.com atau @umc.ac.id" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group umc-input-group">
                                <input type="password" id="regPassword" name="password" class="form-control ps-3" placeholder="Min. 6 karakter" required>
                                <button type="button" class="umc-eye-btn" data-toggle-password="regPassword" aria-label="Lihat atau sembunyikan kata sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Ulangi Sandi <span class="text-danger">*</span></label>
                            <div class="input-group umc-input-group">
                                <input type="password" id="regPasswordConfirm" name="password_confirmation" class="form-control ps-3" placeholder="Konfirmasi" required>
                                <button type="button" class="umc-eye-btn" data-toggle-password="regPasswordConfirm" aria-label="Lihat atau sembunyikan konfirmasi sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2: Data UMKM -->
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-shop text-success me-2"></i>2. Informasi Usaha / Toko</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Toko / UMKM <span class="text-danger">*</span></label>
                            <input type="text" name="business_name" class="form-control" placeholder="Contoh: Kantin Berkah UMC" value="{{ old('business_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori Usaha <span class="text-danger">*</span></label>
                            <select name="business_category" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Makanan & Minuman">Makanan & Minuman</option>
                                <option value="Minuman & Camilan">Minuman & Camilan</option>
                                <option value="ATK & Percetakan">ATK & Percetakan</option>
                                <option value="Jasa & Fotocopy">Jasa & Fotocopy</option>
                                <option value="Souvenir & Merchandise">Souvenir & Merchandise</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Toko <span class="text-danger">*</span></label>
                            <textarea name="business_description" class="form-control" rows="3" placeholder="Jelaskan produk yang Anda tawarkan, keunggulan, atau menu andalan..." required>{{ old('business_description') }}</textarea>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Alamat / Lokasi Toko di Sekitar UMC <span class="text-danger">*</span></label>
                            <input type="text" name="business_address" class="form-control" placeholder="Contoh: Kantin Gedung FT UMC Kampus 1, Jl. Fatahillah No. 40" value="{{ old('business_address') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                            <input type="text" name="operating_hours" class="form-control" placeholder="Contoh: 08:00 - 17:00 WIB" value="{{ old('operating_hours', '08:00 - 17:00 WIB') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto Toko / Banner UMKM (Opsional)</label>
                            <input type="file" name="business_photo" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
                        </div>
                    </div>

                    <!-- Bagian 3: Dokumen Legalitas / Pendukung -->
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-file-earmark-check text-success me-2"></i>3. Dokumen Pendukung & Legalitas</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Dokumen Pendukung <span class="text-danger">*</span></label>
                            <select name="document_type" class="form-select" required>
                                <option value="KTP Pemilik Usaha">KTP Pemilik Usaha</option>
                                <option value="Nomor Induk Berusaha (NIB)">Nomor Induk Berusaha (NIB)</option>
                                <option value="Surat Izin Tempat Usaha (SITU)">Surat Izin Tempat Usaha (SITU)</option>
                                <option value="Kartu Tanda Mahasiswa (KTM - Usaha Mahasiswa)">KTM (Bila Usaha Milik Mahasiswa UMC)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Unggah File Dokumen (PDF/Gambar)</label>
                            <input type="file" name="document_file" class="form-control" accept=".pdf,image/*">
                            <small class="text-muted">Format: PDF, JPG, PNG. Maks: 5MB</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
                        </a>
                        <button type="submit" class="btn btn-umc rounded-pill px-5 py-2">
                            <i class="bi bi-send-check me-1"></i> Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
