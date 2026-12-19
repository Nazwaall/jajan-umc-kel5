<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Sistem & Pendapatan Platform - UMKM UMC</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1F2937; margin: 20px; }
        .header { border-bottom: 3px solid #D32F2F; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { color: #D32F2F; font-size: 18px; font-weight: bold; margin: 0; }
        .sub { color: #6B7280; font-size: 11px; margin-top: 3px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .summary-box { background: #FEF2F2; border: 1px solid #FECACA; padding: 10px 12px; width: 25%; }
        .summary-label { font-size: 9px; color: #6B7280; text-transform: uppercase; }
        .summary-value { font-size: 13px; font-weight: bold; color: #D32F2F; margin-top: 4px; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data-table th { background: #D32F2F; color: #FFFFFF; padding: 7px; text-align: left; font-size: 9.5px; border: 1px solid #B71C1C; }
        table.data-table td { padding: 6px 7px; border: 1px solid #E5E7EB; font-size: 9.5px; }
        table.data-table tr:nth-child(even) { background: #FFF9F9; }
        .text-right { text-align: right; }
        .footer { margin-top: 24px; font-size: 9px; color: #6B7280; border-top: 1px solid #E5E7EB; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">JAJANKU — LAPORAN TRANSAKSI &amp; PENDAPATAN PLATFORM</p>
        <div class="sub">
            <strong>Periode:</strong> {{ date('d M Y', strtotime($startDate)) }} s/d {{ date('d M Y', strtotime($endDate)) }}<br>
            <strong>Dicetak Oleh:</strong> Administrator UMC &bull; <strong>Tanggal Cetak:</strong> {{ now()->format('d M Y, H:i') }} WIB
        </div>
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-box">
                <div class="summary-label">Transaksi Lunas</div>
                <div class="summary-value">{{ $totalPaidCount }} Transaksi</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Total Nilai Gross</div>
                <div class="summary-value">Rp {{ number_format($totalGross, 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Alokasi Hak UMKM</div>
                <div class="summary-value">Rp {{ number_format($totalUmkmShare, 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Pendapatan Platform</div>
                <div class="summary-value">Rp {{ number_format($totalPlatformFee, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Order</th>
                <th>Tanggal</th>
                <th>Toko UMKM</th>
                <th>Pembeli</th>
                <th>Status Pesanan</th>
                <th class="text-right">Hak UMKM</th>
                <th class="text-right">Biaya Platform</th>
                <th class="text-right">Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $idx => $ord)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $ord->order_code }}</strong></td>
                    <td>{{ $ord->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $ord->umkm ? $ord->umkm->business_name : '-' }}</td>
                    <td>{{ $ord->buyer ? $ord->buyer->name : '-' }}</td>
                    <td>{{ $ord->order_status }} ({{ $ord->payment_status }})</td>
                    <td class="text-right">Rp {{ number_format($ord->subtotal, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($ord->handling_fee, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; color: #6B7280;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Marketplace Digital UMKM Universitas Muhammadiyah Cirebon &bull; Laporan Resmi Administrator Platform.
    </div>
</body>
</html>
