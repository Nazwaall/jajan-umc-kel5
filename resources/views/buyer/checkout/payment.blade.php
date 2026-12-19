@extends('layouts.app')

@section('title', 'Instruksi Pembayaran ' . $order->order_code)

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card card-custom p-4 p-md-5 text-center shadow">
                <div class="mb-3">
                    <span class="badge px-3 py-2 rounded-pill fw-bold small" style="background: #FEF2F2; color: #B71C1C; border: 1px solid #FECACA;">
                        <i class="bi bi-hourglass-split me-1"></i> Menunggu Pembayaran
                    </span>
                </div>

                <h4 class="fw-bold text-dark mb-1">Selesaikan Pembayaran</h4>
                <p class="text-muted small mb-4">Kode Transaksi: <strong class="text-dark">{{ $order->order_code }}</strong></p>

                <!-- Amount Box -->
                <div class="p-3 rounded-4 border mb-4" style="background: #FEF2F2; border-color: #FECACA !important;">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="letter-spacing: 0.5px;">Total Tagihan Pembayaran</small>
                    <span class="display-6 fw-bold" style="color: #D32F2F;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>

                <!-- QRIS Simulator UI (Merah Putih) -->
                @if($order->payment_method === 'QRIS')
                    <div class="mb-4">
                        <div class="p-3 bg-white border rounded-4 d-inline-block shadow-sm mb-3" style="border-color: #FECACA !important;">
                            <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="200" height="200" fill="white"/>
                                <rect x="20" y="20" width="50" height="50" stroke="#7F1D1D" stroke-width="8"/>
                                <rect x="35" y="35" width="20" height="20" fill="#D32F2F"/>
                                <rect x="130" y="20" width="50" height="50" stroke="#7F1D1D" stroke-width="8"/>
                                <rect x="145" y="35" width="20" height="20" fill="#D32F2F"/>
                                <rect x="20" y="130" width="50" height="50" stroke="#7F1D1D" stroke-width="8"/>
                                <rect x="35" y="145" width="20" height="20" fill="#D32F2F"/>
                                <rect x="85" y="85" width="30" height="30" rx="6" fill="#D32F2F"/>
                                <text x="100" y="105" font-size="14" font-weight="bold" fill="white" text-anchor="middle">UMC</text>
                                <rect x="85" y="25" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="105" y="35" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="85" y="55" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="25" y="85" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="45" y="95" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="65" y="85" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="135" y="85" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="155" y="95" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="135" y="115" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="85" y="135" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="105" y="145" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="85" y="165" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="135" y="145" width="10" height="10" fill="#7F1D1D"/>
                                <rect x="155" y="165" width="10" height="10" fill="#7F1D1D"/>
                            </svg>
                        </div>
                        <p class="small text-muted mb-0">Pindai QRIS di atas menggunakan aplikasi e-Wallet atau Mobile Banking Anda</p>
                    </div>
                @else
                    <div class="mb-4 p-3 rounded-3 text-start border" style="background: #FEF2F2; border-color: #FECACA !important;">
                        <small class="text-muted d-block">Nomor Virtual Account:</small>
                        <h4 class="fw-bold mb-2" style="color: #D32F2F;">9360 0999 {{ rand(1000, 9999) }}</h4>
                        <small class="text-muted">Nama Rekening: <strong>Marketplace UMKM UMC ({{ $order->order_code }})</strong></small>
                    </div>
                @endif

                <!-- Split Payment Transparency Breakdown -->
                <div class="p-3 bg-white rounded-3 text-start small border mb-4" style="border-color: #FECACA !important;">
                    <strong class="d-block text-dark mb-1"><i class="bi bi-shield-check me-1" style="color: #D32F2F;"></i> Pembagian Dana Otomatis (Split Payment):</strong>
                    <div class="d-flex justify-content-between text-muted">
                        <span>Penerima UMKM ({{ $order->umkm->business_name }}):</span>
                        <strong class="text-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between text-muted">
                        <span>Biaya Penanganan Platform UMC:</span>
                        <strong class="text-dark">Rp {{ number_format($order->handling_fee, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <!-- Simulator Button -->
                <form action="{{ route('buyer.checkout.simulate_success', $order->order_code) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-umc w-100 py-3 rounded-pill fw-bold shadow-sm mb-2">
                        <i class="bi bi-check2-circle me-1"></i> Simulasikan Pembayaran Berhasil
                    </button>
                    <small class="text-muted d-block">
                        *Klik tombol ini untuk mensimulasikan notifikasi sukses dari payment gateway
                    </small>
                </form>

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('buyer.orders.show', $order->order_code) }}" class="text-decoration-none small fw-semibold" style="color: #D32F2F;">
                        <i class="bi bi-eye me-1"></i> Lihat Status Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
