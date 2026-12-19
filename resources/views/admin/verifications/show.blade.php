@extends('layouts.app')

@section('title', 'Periksa Berkas Pendaftaran - ' . $registration->business_name)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('admin.verifications') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean
                </a>
                <span class="badge bg-light text-dark border px-3 py-2 small">
                    Pendaftaran #REG-{{ $registration->id }}
                </span>
            </div>

            <!-- Top Decision Bar (FR-005, FR-006, Decision #3) -->
            <div class="card card-custom p-4 border mb-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <small class="text-muted d-block">Status Pendaftaran:</small>
                        <h4 class="fw-bold mb-0">
                            @if($registration->registration_status === 'Disetujui')
                                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle me-1"></i> Disetujui (Toko Aktif)</span>
                            @elseif($registration->registration_status === 'Perlu Perbaikan')
                                <span class="badge bg-info text-white px-3 py-2 rounded-pill">Perlu Perbaikan Data</span>
                            @elseif($registration->registration_status === 'Ditolak')
                                <span class="badge bg-danger px-3 py-2 rounded-pill">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Keputusan Admin</span>
                            @endif
                        </h4>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if($registration->registration_status !== 'Disetujui')
                            <!-- Setujui Pendaftaran (FR-006) -->
                            <form action="{{ route('admin.verifications.approve', $registration->id) }}" method="POST" onsubmit="return confirm('Setujui dan aktifkan toko UMKM ini?');">
                                @csrf
                                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-check-lg me-1"></i> Setujui & Aktifkan Toko
                                </button>
                            </form>

                            <!-- Minta Perbaikan -->
                            <button type="button" class="btn btn-outline-info rounded-pill px-3 py-2" data-bs-toggle="modal" data-bs-target="#revisionModal">
                                Minta Perbaikan Data
                            </button>

                            <!-- Tolak Pendaftaran -->
                            <button type="button" class="btn btn-outline-danger rounded-pill px-3 py-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                Tolak
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Details Section -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card card-custom p-4 border h-100">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-badge text-success me-2"></i>Data Pemilik Usaha</h6>
                        <div class="small">
                            <div class="mb-2"><strong>Nama Pemilik:</strong> {{ $registration->owner_name }}</div>
                            <div class="mb-2"><strong>Email Akun:</strong> {{ $registration->user->email }}</div>
                            <div class="mb-2"><strong>Nomor WhatsApp:</strong> {{ $registration->phone }}</div>
                            <div class="mb-2"><strong>Status Akun Login:</strong> <span class="badge bg-light text-dark border">{{ $registration->user->account_status }}</span></div>
                            <div class="mb-2"><strong>Waktu Mendaftar:</strong> {{ $registration->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-custom p-4 border h-100">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shop text-success me-2"></i>Informasi Toko UMKM</h6>
                        <div class="small">
                            <div class="mb-2"><strong>Nama Toko:</strong> {{ $registration->business_name }}</div>
                            <div class="mb-2"><strong>Kategori:</strong> <span class="badge bg-light text-primary border">{{ $registration->business_category }}</span></div>
                            <div class="mb-2"><strong>Jam Operasional:</strong> {{ $registration->operating_hours }}</div>
                            <div class="mb-2"><strong>Alamat Lokasi:</strong> {{ $registration->business_address }}</div>
                            <div class="p-2 bg-light rounded-3 mt-2 border">
                                <strong>Deskripsi Usaha:</strong><br>
                                {{ $registration->business_description }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Supporting Documents Card (FR-003, FR-005) -->
            <div class="card card-custom p-4 border mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-file-earmark-check text-success me-2"></i>Dokumen Pendukung & Legalitas Usaha</h6>
                @if($registration->documents->count() > 0)
                    <div class="list-group">
                        @foreach($registration->documents as $doc)
                            <div class="list-group-item d-flex justify-content-between align-items-center p-3 border rounded-3 mb-2">
                                <div>
                                    <strong class="d-block text-dark small"><i class="bi bi-file-text me-1"></i> {{ $doc->document_type }}</strong>
                                    <small class="text-muted">Nama Berkas: {{ $doc->document_file }}</small>
                                </div>
                                <span class="badge bg-light text-dark border px-3 py-1">Tersedia untuk Verifikasi</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mb-0">Tidak ada lampiran berkas pendukung tambahan.</p>
                @endif
            </div>

            @if($registration->rejection_reason)
                <div class="alert alert-danger p-3 rounded-3 small">
                    <strong>Catatan Riwayat Verifikasi Sebelumnya:</strong><br>
                    {{ $registration->rejection_reason }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Tolak Pendaftaran -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">Tolak Pendaftaran UMKM</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.verifications.reject', $registration->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="small text-secondary mb-3">Berikan alasan mengapa pendaftaran toko ini tidak dapat disetujui (misalnya dokumen tidak sah, lokasi di luar jangkauan kampus, dsb).</p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Sebutkan alasan penolakan secara jelas..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Minta Perbaikan -->
<div class="modal fade" id="revisionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-info text-white border-0">
                <h5 class="modal-title fw-bold">Minta Perbaikan Data / Dokumen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.verifications.revision', $registration->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="small text-secondary mb-3">Sampaikan kepada pemilik toko bagian mana yang perlu dilengkapi atau diperbaiki sebelum disetujui.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Perbaikan <span class="text-danger">*</span></label>
                        <textarea name="revision_note" class="form-control" rows="3" placeholder="Contoh: Mohon lengkapi jam operasional hari Sabtu dan perjelas foto lokasi toko..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white rounded-pill px-4">Kirim Permintaan Perbaikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
