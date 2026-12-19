@extends('layouts.app')

@section('title', 'Profil & Pengaturan Toko')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom p-4 p-md-5 border">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <div>
                        <h4 class="fw-bold text-dark mb-0"><i class="bi bi-gear-fill text-success me-2"></i>Pengaturan Toko UMKM</h4>
                        <small class="text-muted">Atur informasi operasional, kontak, dan alamat toko</small>
                    </div>
                    <a href="{{ route('seller.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Dashboard
                    </a>
                </div>

                <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Toko UMKM <span class="text-danger">*</span></label>
                            <input type="text" name="business_name" class="form-control" value="{{ old('business_name', $umkm->business_name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status Toko <span class="text-danger">*</span></label>
                            <select name="opening_status" class="form-select fw-semibold" required>
                                <option value="open" {{ $umkm->opening_status === 'open' ? 'selected' : '' }}>Buka (Menerima Pesanan)</option>
                                <option value="closed" {{ $umkm->opening_status === 'closed' ? 'selected' : '' }}>Tutup Sementara</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori Usaha <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control" value="{{ old('category', $umkm->category) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $umkm->phone) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jam Operasional Toko <span class="text-danger">*</span></label>
                        <input type="text" name="operating_hours" class="form-control" value="{{ old('operating_hours', $umkm->operating_hours) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Lokasi Toko di Sekitar UMC <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" required>{{ old('address', $umkm->address) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Deskripsi Toko</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $umkm->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Ganti Foto Toko / Banner</label>
                        <input type="file" name="business_photo" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-umc rounded-pill px-5">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
