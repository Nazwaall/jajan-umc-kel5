<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - {{ $umkm->business_name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1F2937; margin: 20px; }
        .header { border-bottom: 3px solid #D32F2F; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { color: #D32F2F; font-size: 18px; font-weight: bold; margin: 0; }
        .sub { color: #6B7280; font-size: 11px; margin-top: 3px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .summary-box { background: #FEF2F2; border: 1px solid #FECACA; padding: 10px 14px; width: 50%; }
        .summary-label { font-size: 10px; color: #6B7280; text-transform: uppercase; }
        .summary-value { font-size: 15px; font-weight: bold; color: #D32F2F; margin-top: 4px; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data-table th { background: #D32F2F; color: #FFFFFF; padding: 8px; text-align: left; font-size: 10px; border: 1px solid #B71C1C; }
        table.data-table td { padding: 7px 8px; border: 1px solid #E5E7EB; font-size: 10px; }
        table.data-table tr:nth-child(even) { background: #FFF9F9; }
        .text-right { text-align: right; }
        .footer { margin-top: 24px; font-size: 9px; color: #6B7280; border-top: 1px solid #E5E7EB; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">JAJANKU — LAPORAN PENJUALAN UMKM</p>
        <div class="sub">
            <strong>Toko:</strong> {{ $umkm->business_name }} ({{ $umkm->category }})<br>
            <strong>Periode:</strong> {{ date('d M Y', strtotime($startDate)) }} s/d {{ date('d M Y', strtotime($endDate)) }}<br>
            <strong>Dicetak Pada:</strong> {{ now()->format('d M Y, H:i') }} WIB
        </div>
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-box">
                <div class="summary-label">Total Pendapatan Bersih UMKM</div>
                <div class="summary-value">Rp {{ number_format($totalCompletedSales, 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Jumlah Transaksi Selesai</div>
                <div class="summary-value">{{ $totalCompletedOrders }} Transaksi</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal Selesai</th>
                <th>Pembeli</th>
                <th>Item Produk</th>
                <th class="text-right">Total Bayar</th>
                <th class="text-right">Hak Bersih UMKM</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $idx => $ord)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $ord->order_code }}</strong></td>
                    <td>{{ ($ord->completed_at ?? $ord->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $ord->buyer ? $ord->buyer->name : 'Pembeli' }}</td>
                    <td>
                        @foreach($ord->items as $item)
                            {{ $item->quantity }}x {{ $item->product_name_snapshot }}@if(!$loop->last), @endif
                        @endforeach
                    </td>
                    <td class="text-right">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($ord->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #6B7280;">Tidak ada transaksi selesai pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Marketplace Digital UMKM Universitas Muhammadiyah Cirebon &bull; Dokumen ini dihasilkan otomatis oleh sistem.
    </div>
</body>
</html>

