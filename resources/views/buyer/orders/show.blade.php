@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_code)

@section('content')
<div class="container-fluid px-2 px-lg-3 py-3">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('buyer.orders') }}" class="btn btn-sm btn-outline-umc rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Riwayat Pesanan
                </a>
                <span class="badge bg-white text-dark border px-3 py-2 small">
                    Kode: <strong style="color: #D32F2F;">{{ $order->order_code }}</strong>
                </span>
            </div>

            <!-- SPECIAL ACTION: Pembeli Konfirmasi Penerimaan Produk (Merah Putih) -->
            @if($order->order_status === 'Menunggu Konfirmasi Pembeli')
                <div class="card border-0 shadow p-4 mb-4 rounded-4 text-white" style="background: linear-gradient(135deg, #D32F2F 0%, #991B1B 100%);">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div>
                            <span class="badge bg-white text-danger px-3 py-1 rounded-pill fw-bold mb-2">Tindakan Diperlukan</span>
                            <h4 class="fw-bold mb-1 text-white">Pesanan Anda Telah Siap / Diserahkan</h4>
                            <p class="text-white text-opacity-75 mb-0 small">Penjual telah menandai pesanan selesai diserahkan di lokasi toko. Mohon konfirmasi bahwa Anda telah menerima produk.</p>
                        </div>
                        <form action="{{ route('buyer.orders.confirm_received', $order->order_code) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn bg-white text-danger fw-bold rounded-pill px-4 py-3 shadow">
                                <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi Pesanan Diterima
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Cancellation Pending Notice -->
            @if($order->order_status === 'Menunggu Persetujuan Pembatalan')
                <div class="alert alert-red-soft p-4 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-hourglass-split me-1" style="color: #D32F2F;"></i> Pengajuan Pembatalan Sedang Diperiksa</h5>
                    <p class="mb-2 text-secondary small">Anda telah mengajukan pembatalan untuk pesanan ini. Menunggu keputusan persetujuan dari pihak penjual.</p>
                    <div class="p-3 rounded-3 border small" style="background: #FEF2F2; border-color: #FECACA !important;">
                        <strong>Alasan yang Anda berikan:</strong> {{ $order->cancellation_reason }}
                    </div>
                </div>
            @endif

            <!-- Order Timeline Progress Bar -->
            <div class="card card-custom p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2" style="color: #D32F2F;"></i>Status Perjalanan Pesanan</h6>

                @php
                    $steps = [
                        'Menunggu Pembayaran' => 'Pembayaran',
                        'Menunggu Konfirmasi' => 'Konfirmasi Penjual',
                        'Dikonfirmasi' => 'Diterima',
                        'Sedang Diproses' => 'Diproses',
                        'Siap Diambil' => 'Siap Diambil',
                        'Menunggu Konfirmasi Pembeli' => 'Konfirmasi Anda',
                        'Selesai' => 'Selesai'
                    ];

                    $statusKeys = array_keys($steps);
                    $currentIndex = array_search($order->order_status, $statusKeys);
                    if ($currentIndex === false) {
                        $currentIndex = -1;
                    }
                @endphp

                @if(in_array($order->order_status, ['Dibatalkan', 'Ditolak']))
                    <div class="p-3 rounded-pill small mb-0 text-center text-white fw-semibold" style="background-color: #991B1B;">
                        <i class="bi bi-x-circle-fill me-1"></i> Pesanan ini berstatus <strong>{{ $order->order_status }}</strong>
                        @if($order->rejection_reason)
                            (Alasan: {{ $order->rejection_reason }})
                        @endif
                    </div>
                @else
                    <div class="d-flex flex-wrap justify-content-between align-items-center text-center position-relative my-2">
                        @foreach($steps as $key => $label)
                            @php
                                $stepIdx = array_search($key, $statusKeys);
                                $isDone = $currentIndex !== -1 && $stepIdx <= $currentIndex;
                                $isCurrent = $order->order_status === $key;
                            @endphp
                            <div class="d-flex flex-column align-items-center" style="z-index: 2; width: 14%;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mb-1 fw-bold {{ $isDone ? 'text-white shadow-sm' : 'bg-white text-muted border' }}"
                                     style="width: 34px; height: 34px; font-size: 0.85rem; {{ $isDone ? 'background-color: #D32F2F;' : 'border-color: #FECACA !important;' }}">
                                    @if($isDone)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        {{ $stepIdx + 1 }}
                                    @endif
                                </div>
                                <span class="small {{ $isCurrent ? 'fw-bold' : 'text-muted' }}" style="font-size: 0.72rem; {{ $isCurrent ? 'color: #D32F2F;' : '' }}">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Order Details Grid -->
            <div class="row g-4 mb-4">
                <div class="col-lg-7">
                    <div class="card card-custom p-4 h-100">
                        <div class="border-bottom pb-3 mb-3">
                            <span class="badge bg-white text-danger border border-danger-subtle small mb-1">Toko UMKM</span>
                            <h5 class="fw-bold text-dark mb-1">{{ $order->umkm->business_name }}</h5>
                            <small class="text-secondary"><i class="bi bi-geo-alt-fill me-1" style="color: #D32F2F;"></i> {{ $order->umkm->address }}</small>
                        </div>

                        <h6 class="fw-bold text-dark mb-2">Item Produk (Snapshot Transaksi)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="fw-semibold text-dark small">{{ $item->product_name_snapshot }}</td>
                                            <td class="text-center small">{{ $item->quantity }}</td>
                                            <td class="text-end small">Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                                            <td class="text-end small fw-bold" style="color: #D32F2F;">Rp {{ number_format($item->item_subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3 p-3 rounded-3 small border" style="background-color: #FEF2F2; border-color: #FECACA !important;">
                            <div class="mb-1"><strong>Waktu Pengambilan:</strong> {{ $order->pickup_time }}</div>
                            @if($order->buyer_note)
                                <div><strong>Catatan Pesanan:</strong> {{ $order->buyer_note }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card card-custom p-4 h-100">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Rincian Pembayaran</h6>

                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Subtotal Produk:</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Biaya Penanganan ({{ $order->handling_fee_type }}):</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($order->handling_fee, 0, ',', '.') }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold text-dark">Total:</span>
                            <span class="fw-bold fs-5" style="color: #D32F2F;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>

                        <div class="p-3 rounded-3 small mb-3 border" style="background-color: #FEF2F2; border-color: #FECACA !important;">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Metode:</span>
                                <strong>{{ $order->payment_method }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Status Bayar:</span>
                                <span class="badge {{ $order->payment_status === 'Berhasil' ? 'bg-danger text-white' : 'bg-white text-danger border border-danger' }}">{{ $order->payment_status }}</span>
                            </div>
                        </div>

                        <div class="border rounded-3 p-3 small mb-3 bg-white">
                            <strong class="d-block text-dark mb-1"><i class="bi bi-pie-chart me-1" style="color: #D32F2F;"></i> Pembagian Dana Transaksi:</strong>
                            <div class="d-flex justify-content-between text-muted mb-1">
                                <span>Bagian Toko UMKM:</span>
                                <strong class="text-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between text-muted">
                                <span>Bagian Platform Kampus:</span>
                                <strong class="text-dark">Rp {{ number_format($order->handling_fee, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                        @if(in_array($order->order_status, ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Sedang Diproses']))
                            <button type="button" class="btn btn-outline-danger w-100 rounded-pill btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal">
                                <i class="bi bi-x-circle me-1"></i> Ajukan Pembatalan Pesanan
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status History Log -->
            <div class="card card-custom p-4">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-journal-text me-2" style="color: #D32F2F;"></i>Catatan Riwayat Perubahan Status</h6>
                @include('layouts.partials.order-timeline', ['histories' => $order->statusHistories])
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajukan Pembatalan Pesanan -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow overflow-hidden">
            <div class="modal-header text-white border-0" style="background-color: #991B1B;">
                <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Ajukan Pembatalan Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('buyer.orders.cancel', $order->order_code) }}" method="POST">
                @csrf
                <div class="modal-body p-4 bg-white">
                    <p class="text-secondary small mb-3">
                        Sesuai ketentuan, pembatalan pesanan memerlukan persetujuan dari pihak penjual. Bila disetujui, dana pembayaran Anda akan diproses pengembalian (refund).
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea name="cancellation_reason" class="form-control" rows="3" placeholder="Sebutkan alasan Anda membatalkan pesanan ini secara jelas..." required minlength="5"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-white">
                    <button type="button" class="btn btn-outline-umc rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
