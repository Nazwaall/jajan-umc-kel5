@extends('layouts.app')

@section('title', 'Pengaturan Biaya Penanganan Platform')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-0"><i class="bi bi-cash-coin text-success me-2"></i>Pengaturan Biaya Penanganan</h3>
                    <small class="text-muted">Konfigurasi pendapatan platform dari setiap transaksi checkout di Marketplace UMKM UMC</small>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Dashboard
                </a>
            </div>

            <!-- Active Configuration Card (FR-043, FR-044, BR-007, BR-008) -->
            <div class="card card-custom p-4 p-md-5 border mb-4">
                <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block">Pengaturan Biaya Saat Ini (Aktif):</small>
                        <h4 class="fw-bold text-success mb-0">
                            @if($activeSetting->fee_type === 'percentage')
                                {{ $activeSetting->fee_value }}% (Persentase dari Subtotal)
                            @else
                                Rp {{ number_format($activeSetting->fee_value, 0, ',', '.') }} (Nominal Tetap per Transaksi)
                            @endif
                        </h4>
                    </div>
                    <span class="badge bg-success rounded-pill px-3 py-2">Aktif Berlaku</span>
                </div>

                <h5 class="fw-bold text-dark mb-3">Perbarui Pengaturan Biaya Penanganan</h5>
                <p class="text-muted small mb-4">
                    Sesuai aturan bisnis, perubahan pengaturan biaya penanganan disimpan sebagai versi baru dan tidak akan mengubah snapshot transaksi yang telah dibuat sebelumnya.
                </p>

                <form action="{{ route('admin.handling_fee.update') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Biaya Penanganan <span class="text-danger">*</span></label>
                            <select name="fee_type" class="form-select" required>
                                <option value="fixed" {{ $activeSetting->fee_type === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Fixed Fee / Rp)</option>
                                <option value="percentage" {{ $activeSetting->fee_type === 'percentage' ? 'selected' : '' }}>Persentase (% dari Subtotal)</option>
                            </select>
                            <small class="text-muted">Pilih apakah biaya bernilai tetap (cth: Rp 2.000) atau persentase (cth: 4%).</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nilai Nominal / Persentase <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="fee_value" class="form-control" placeholder="Contoh: 2000 atau 4" value="{{ old('fee_value', $activeSetting->fee_value) }}" required min="0">
                            <small class="text-muted">Bila persentase, ketik angka tanpa tanda persen (cth: 4).</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end pt-3 border-top">
                        <button type="submit" class="btn btn-umc rounded-pill px-5">
                            <i class="bi bi-save me-1"></i> Simpan & Terapkan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Version History Log Table (FR-046) -->
            <div class="card card-custom p-4 border">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-secondary me-2"></i>Riwayat Perubahan Biaya Penanganan</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Jenis</th>
                                <th>Nilai Biaya</th>
                                <th>Status</th>
                                <th>Waktu Mulai Berlaku</th>
                                <th>Ditetapkan Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $item)
                                <tr>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $item->fee_type === 'percentage' ? 'Persentase' : 'Tetap' }}</span>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        {{ $item->fee_type === 'percentage' ? $item->fee_value . '%' : 'Rp ' . number_format($item->fee_value, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Arsip</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $item->created_at->format('d M Y, H:i') }} WIB</td>
                                    <td>{{ $item->creator ? $item->creator->name : 'Admin' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
