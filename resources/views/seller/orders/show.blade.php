@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_code)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('seller.orders') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan
                </a>
                <span class="badge bg-light text-dark border px-3 py-2 small">
                    Kode: <strong>{{ $order->order_code }}</strong>
                </span>
            </div>

            <!-- ACTION BAR BASED ON ORDER STATUS -->
            <div class="card card-custom p-4 border mb-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <small class="text-muted d-block">Status Pesanan Saat Ini:</small>
                        <h4 class="fw-bold text-dark mb-0">
                            @if($order->order_status === 'Menunggu Konfirmasi')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Konfirmasi Penjual</span>
                            @elseif($order->order_status === 'Dikonfirmasi')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Dikonfirmasi (Siap Dimasak/Diproses)</span>
                            @elseif($order->order_status === 'Sedang Diproses')
                                <span class="badge bg-primary px-3 py-2 rounded-pill">Sedang Diproses di Toko</span>
                            @elseif($order->order_status === 'Siap Diambil')
                                <span class="badge bg-success px-3 py-2 rounded-pill">Siap Diambil di Lokasi</span>
                            @elseif($order->order_status === 'Menunggu Konfirmasi Pembeli')
                                <span class="badge bg-secondary px-3 py-2 rounded-pill">Telah Diserahkan (Menunggu Konfirmasi Pembeli)</span>
                            @elseif($order->order_status === 'Selesai')
                                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check-all me-1"></i> Selesai Penuh</span>
                            @elseif($order->order_status === 'Menunggu Persetujuan Pembatalan')
                                <span class="badge bg-danger px-3 py-2 rounded-pill">Pengajuan Pembatalan Pembeli</span>
                            @else
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">{{ $order->order_status }}</span>
                            @endif
                        </h4>
                    </div>

                    <!-- Action Buttons for Seller -->
                    <div class="d-flex flex-wrap gap-2">
                        @if($order->order_status === 'Menunggu Konfirmasi')
                            <!-- Terima Pesanan FR-049 -->
                            <form action="{{ route('seller.orders.confirm', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-check2-circle me-1"></i> Terima Pesanan
                                </button>
                            </form>
                            <!-- Tolak Pesanan FR-050 -->
                            <button type="button" class="btn btn-outline-danger rounded-pill px-3 py-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                Tolak Pesanan
                            </button>
                        @elseif($order->order_status === 'Dikonfirmasi')
                            <!-- Mulai Proses FR-051 -->
                            <form action="{{ route('seller.orders.process', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-fire me-1"></i> Mulai Proses Pesanan
                                </button>
                            </form>
                        @elseif($order->order_status === 'Sedang Diproses')
                            <!-- Tandai Siap Diambil FR-052 -->
                            <form action="{{ route('seller.orders.ready', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-bag-check me-1"></i> Tandai Siap Diambil
                                </button>
                            </form>
                        @elseif($order->order_status === 'Siap Diambil')
                            <!-- Tandai Selesai FR-053 & Decision #2 -->
                            <form action="{{ route('seller.orders.finish', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2">
                                    <i class="bi bi-hand-thumbs-up me-1"></i> Tandai Selesai Diserahkan
                                </button>
                            </form>
                        @elseif($order->order_status === 'Menunggu Persetujuan Pembatalan')
                            <!-- Decision #4: Seller approves or rejects cancellation -->
                            <button type="button" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#handleCancelModal">
                                <i class="bi bi-exclamation-octagon me-1"></i> Tinjau Pengajuan Batal
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Buyer Details & Notes Card -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card card-custom p-4 border h-100">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person text-success me-2"></i>Informasi Pembeli</h6>
                        <div class="small">
                            <div class="mb-2"><strong>Nama:</strong> {{ $order->buyer ? $order->buyer->name : 'Pembeli' }}</div>
                            <div class="mb-2"><strong>Telepon:</strong> {{ $order->buyer ? $order->buyer->phone : '-' }}</div>
                            <div class="mb-2"><strong>Email:</strong> {{ $order->buyer ? $order->buyer->email : '-' }}</div>
                            <div class="mb-2"><strong>Waktu Rencana Ambil:</strong> <span class="badge bg-warning text-dark">{{ $order->pickup_time }}</span></div>
                            @if($order->buyer_note)
                                <div class="p-2 bg-light rounded-3 mt-2 border">
                                    <strong>Catatan Pembeli:</strong><br>
                                    {{ $order->buyer_note }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-custom p-4 border h-100">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-cash-coin text-success me-2"></i>Rincian Keuangan UMKM</h6>
                        <div class="small">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Nilai Produk (Hak UMKM):</span>
                                <strong class="text-success fs-5">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-muted">
                                <span>Biaya Penanganan Platform:</span>
                                <span>Rp {{ number_format($order->handling_fee, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 text-muted">
                                <span>Total Dibayar Pembeli:</span>
                                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>

                            <div class="p-3 bg-light rounded-3 border">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Status Pembayaran:</span>
                                    <span class="badge bg-success">Lunas ({{ $order->payment_method }})</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Status Settlement Dana:</span>
                                    @php
                                        $dist = $order->payment ? $order->payment->distributions->where('recipient_type', 'umkm')->first() : null;
                                    @endphp
                                    <span class="badge bg-info text-dark">{{ $dist ? $dist->settlement_status : 'Tercatat' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ordered Items Table -->
            <div class="card card-custom p-4 border mb-4">
                <h6 class="fw-bold text-dark mb-3">Daftar Produk yang Dipesan</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light small text-muted">
                            <tr>
                                <th>Nama Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Total Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $item->product_name_snapshot }}</td>
                                    <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold text-success">Rp {{ number_format($item->item_subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total Pendapatan Toko:</th>
                                <th class="text-end text-success fs-5">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Audit Trail / Order History Log -->
            <div class="card card-custom p-4 border">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2" style="color: #D32F2F;"></i>Riwayat Status Transaksi</h6>
                @include('layouts.partials.order-timeline', ['histories' => $order->statusHistories])
            </div>
        </div>
    </div>
</div>

<!-- Modal Tolak Pesanan FR-050 -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">Tolak Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('seller.orders.reject', $order->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="small text-secondary mb-3">Pesanan yang ditolak akan secara otomatis memicu prosedur pengembalian dana (refund) kepada pembeli dan memulihkan stok produk.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Contoh: Stok bahan baku habis, toko sedang melayani pesanan katering mendadak..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak & Kembalikan Dana</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Handle Cancellation Decision FR-059 & FR-060 -->
<div class="modal fade" id="handleCancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-warning bg-opacity-25 border-0">
                <h5 class="modal-title fw-bold text-dark">Tinjau Pengajuan Pembatalan Pembeli</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('seller.orders.handle_cancellation', $order->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-light border small mb-3">
                        <strong>Alasan dari Pembeli:</strong><br>
                        {{ $order->cancellation_reason ?? 'Tidak ada keterangan spesifik' }}
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih Keputusan <span class="text-danger">*</span></label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="action" id="act_approve" value="approve" checked>
                            <label class="form-check-label small" for="act_approve">
                                <strong>Setujui Pembatalan</strong> (Pesanan dibatalkan & dana pembeli direfund)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="action" id="act_reject" value="reject">
                            <label class="form-check-label small" for="act_reject">
                                <strong>Tolak Pembatalan</strong> (Pesanan tetap dilanjutkan dan diproses)
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Respon untuk Pembeli</label>
                        <textarea name="seller_response" class="form-control" rows="2" placeholder="Berikan penjelasan respon Anda..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
