@extends('layouts.app')

@section('title', 'Monitoring Pengembalian Dana (Refunds)')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-counterclockwise text-danger me-2"></i>Monitoring Pengembalian Dana (Refund)</h3>
            <small class="text-muted">Pantau pengembalian dana transaksi akibat pembatalan atau penolakan pesanan</small>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
        </a>
    </div>

    <div class="card card-custom p-4 border">
        @if($refunds->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Pembeli</th>
                            <th>Toko UMKM</th>
                            <th>Nominal Refund</th>
                            <th>Alasan Pengembalian</th>
                            <th>Status Refund</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($refunds as $ref)
                            <tr>
                                <td>
                                    <strong class="text-dark small">{{ $ref->order ? $ref->order->order_code : '-' }}</strong>
                                    <small class="text-muted d-block">{{ $ref->created_at->format('d M, H:i') }} WIB</small>
                                </td>
                                <td>{{ $ref->order && $ref->order->buyer ? $ref->order->buyer->name : '-' }}</td>
                                <td>{{ $ref->order && $ref->order->umkm ? $ref->order->umkm->business_name : '-' }}</td>
                                <td class="fw-bold text-danger">Rp {{ number_format($ref->refund_amount, 0, ',', '.') }}</td>
                                <td class="small text-secondary">{{ Str::limit($ref->refund_reason, 50) }}</td>
                                <td>
                                    @if($ref->refund_status === 'Refund Berhasil')
                                        <span class="badge bg-success rounded-pill px-3 py-1">Refund Berhasil</span>
                                    @elseif($ref->refund_status === 'Refund Diproses')
                                        <span class="badge bg-primary rounded-pill px-3 py-1">Sedang Diproses</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1">{{ $ref->refund_status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($ref->refund_status !== 'Refund Berhasil')
                                        <form action="{{ route('admin.refunds.process', $ref->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                                                Proses Selesai
                                            </button>
                                        </form>
                                    @else
                                        <small class="text-muted"><i class="bi bi-check-all text-success"></i> Selesai</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 d-flex justify-content-center">
                {{ $refunds->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="bi bi-check2-circle fs-2 text-success d-block mb-2"></i>
                Tidak ada data refund yang sedang tertunda.
            </div>
        @endif
    </div>
</div>
@endsection
