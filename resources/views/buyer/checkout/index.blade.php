@extends('layouts.app')

@section('title', 'Checkout Pesanan')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('buyer.cart') }}" class="btn btn-sm btn-outline-secondary rounded-pill me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h3 class="fw-bold text-dark mb-0">Checkout & Pemesanan</h3>
            </div>

            <form action="{{ route('buyer.checkout.process') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <!-- Left Column: Order details & pickup time -->
                    <div class="col-lg-7">
                        <!-- UMKM Info Card -->
                        <div class="card card-custom p-4 border mb-4">
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 small align-self-start mb-2">
                                <i class="bi bi-shop me-1"></i> Mitra Toko UMKM
                            </span>
                            <h5 class="fw-bold text-dark mb-1">{{ $cart->umkm->business_name }}</h5>
                            <p class="text-secondary small mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Lokasi Pengambilan: {{ $cart->umkm->address }}</p>
                            <p class="text-muted small mb-0"><i class="bi bi-clock me-1"></i> Jam Operasional: {{ $cart->umkm->operating_hours }}</p>
                        </div>

                        <!-- Pickup Time & Notes Card (FR-026 & FR-027) -->
                        <div class="card card-custom p-4 border mb-4">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-calendar-event text-success me-2"></i>Rencana Pengambilan & Catatan</h5>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-dark">Waktu Pengambilan yang Diinginkan <span class="text-danger">*</span></label>
                                <input type="text" name="pickup_time" class="form-control" list="pickupOptions" placeholder="Contoh: 12:15 WIB (Setelah Sholat Dzuhur)" value="{{ old('pickup_time', '12:00 WIB (Istirahat Kuliah)') }}" required>
                                <datalist id="pickupOptions">
                                    <option value="10:00 WIB (Selesai Kuliah Pagi)">
                                    <option value="12:00 WIB (Istirahat Kuliah / Dzuhur)">
                                    <option value="13:30 WIB (Sebelum Masuk Kelas)">
                                    <option value="15:30 WIB (Sore Hari)">
                                    <option value="17:00 WIB (Selesai Praktikum)">
                                </datalist>
                                <small class="text-muted">Waktu perkiraan Anda datang mengambil makanan di lokasi toko UMKM.</small>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold text-dark">Catatan Pesanan untuk Penjual (Opsional)</label>
                                <textarea name="buyer_note" class="form-control" rows="3" placeholder="Contoh: Sambal dipisah, jangan pakai bawang goreng, es teh manis sedang...">{{ old('buyer_note') }}</textarea>
                                <small class="text-muted">Catatan khusus terkait cara penyajian atau permintaan spesifik.</small>
                            </div>
                        </div>

                        <!-- Payment Method Card (FR-034) -->
                        <div class="card card-custom p-4 border mb-4">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-credit-card text-success me-2"></i>Pilihan Metode Pembayaran Digital</h5>
                            
                            <div class="form-check p-3 border rounded-3 mb-2 bg-light">
                                <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" id="qris" value="QRIS" checked>
                                <label class="form-check-label w-100" for="qris">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-dark"><i class="bi bi-qr-code-scan text-primary me-1"></i> QRIS Dinamis (Rekomendasi)</strong>
                                            <small class="text-muted">Bisa scan dari GoPay, OVO, DANA, ShopeePay, BCA, Mandiri, dll.</small>
                                        </div>
                                        <span class="badge bg-success text-white small">Instan</span>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check p-3 border rounded-3">
                                <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" id="va" value="Virtual Account BSI / Mandiri">
                                <label class="form-check-label w-100" for="va">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-dark"><i class="bi bi-bank text-primary me-1"></i> Virtual Account Bank</strong>
                                            <small class="text-muted">Pembayaran via transfer Bank Syariah Indonesia (BSI), Mandiri, atau bank lain.</small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Order Summary & Split Payment Breakdown -->
                    <div class="col-lg-5">
                        <div class="card card-custom p-4 border sticky-top" style="top: 90px;">
                            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">Ringkasan Pembayaran</h5>

                            <!-- Items List -->
                            <div class="mb-3">
                                @foreach($cart->items as $item)
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-light">
                                        <div>
                                            <strong class="d-block text-dark small">{{ $item->product ? $item->product->product_name : 'Produk' }}</strong>
                                            <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</small>
                                        </div>
                                        <span class="fw-semibold text-dark small">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Calculations with Split Payment Snapshot (BR-007, BR-008, BR-009) -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Subtotal Produk:</span>
                                    <span class="fw-bold text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">
                                        Biaya Penanganan:
                                        @if($feeSetting->fee_type === 'percentage')
                                            <span class="badge bg-light text-secondary border small">{{ $feeSetting->fee_value }}%</span>
                                        @else
                                            <span class="badge bg-light text-secondary border small">Tetap</span>
                                        @endif
                                    </span>
                                    <span class="fw-semibold text-dark">Rp {{ number_format($handlingFee, 0, ',', '.') }}</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-dark fs-6">Total Pembayaran:</span>
                                    <span class="fw-bold text-success fs-4">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Split Payment Transparency Box (BR-011) -->
                            <div class="p-3 bg-light rounded-3 border small mb-4">
                                <strong class="d-block text-dark mb-1"><i class="bi bi-pie-chart text-success me-1"></i> Alokasi Pembagian Dana (Split Payment):</strong>
                                <div class="d-flex justify-content-between text-muted mb-1">
                                    <span>• Hak Penjual ({{ $cart->umkm->business_name }}):</span>
                                    <strong class="text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between text-muted">
                                    <span>• Hak Platform UMC (Biaya Layanan):</span>
                                    <strong class="text-dark">Rp {{ number_format($handlingFee, 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-umc w-100 py-3 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-lock-fill me-1"></i> Konfirmasi & Bayar Sekarang
                            </button>
                            <small class="text-muted text-center d-block mt-2" style="font-size: 0.75rem;">
                                Transaksi aman & terverifikasi payment gateway
                            </small>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
