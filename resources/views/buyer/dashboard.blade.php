@extends('layouts.app')

@section('title', 'Beranda Pembeli')

@section('content')
<div class="container-fluid px-2 px-lg-3">
    <!-- Hero Greeting Banner -->
    <div class="p-4 p-md-5 rounded-4 shadow-sm text-white mb-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 65%, #8E1616 100%);">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-white text-danger px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                    <i class="bi bi-house-heart-fill me-1"></i> Beranda Pembeli • Jajanku UMC
                </span>
                <h2 class="fw-bold mb-2 text-white">Halo, {{ $user->name }}!</h2>
                <p class="text-white text-opacity-75 mb-4">
                    Pantau pesanan aktif, lihat ringkasan aktivitas belanja Anda, dan pesan menu favorit dari UMKM sekitar Kampus UMC.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('buyer.catalog') }}" class="btn bg-white text-danger fw-bold rounded-pill px-4 shadow-sm">
                        <i class="bi bi-grid-fill me-1"></i> Jelajahi Katalog UMKM
                    </a>
                    <a href="{{ route('buyer.cart') }}" class="btn btn-outline-light fw-semibold rounded-pill px-4">
                        <i class="bi bi-cart3 me-1"></i> Keranjang ({{ $cartCount }})
                    </a>
                    <a href="{{ route('buyer.orders') }}" class="btn btn-outline-light fw-semibold rounded-pill px-4">
                        <i class="bi bi-bag-check me-1"></i> Pesanan Saya
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block">
                <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-4 text-white">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small text-white-50 fw-semibold">Total Belanja Anda</span>
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                    <h3 class="fw-extrabold mb-1 text-white">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</h3>
                    <small class="text-white-50">Dari {{ $stats['total_orders'] }} transaksi tercatat</small>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('buyer.orders') }}" class="text-decoration-none">
                <div class="card card-custom p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Total Pesanan</small>
                            <h3 class="fw-bold text-dark mb-0 mt-1">{{ $stats['total_orders'] }}</h3>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #FEF2F2; color: #D32F2F;">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('buyer.orders', ['status' => 'active']) }}" class="text-decoration-none">
                <div class="card card-custom p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Pesanan Aktif</small>
                            <h3 class="fw-bold mb-0 mt-1" style="color: #D32F2F;">{{ $stats['active_orders'] }}</h3>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #FEF2F2; color: #D32F2F;">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('buyer.orders', ['status' => 'completed']) }}" class="text-decoration-none">
                <div class="card card-custom p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Pesanan Selesai</small>
                            <h3 class="fw-bold text-dark mb-0 mt-1">{{ $stats['completed_orders'] }}</h3>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #FEF2F2; color: #D32F2F;">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-semibold d-block">Total Belanja</small>
                        <h4 class="fw-bold mb-0 mt-1" style="color: #D32F2F;">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</h4>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #FEF2F2; color: #D32F2F;">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-graph-up-arrow me-2" style="color: #D32F2F;"></i>Aktivitas Belanja 7 Hari Terakhir</h5>
                        <small class="text-muted">Arahkan kursor ke grafik untuk melihat detail transaksi harian</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-umc active" id="btnChartSpending">Nominal (Rp)</button>
                        <button type="button" class="btn btn-outline-umc" id="btnChartCount">Jumlah Pesanan</button>
                    </div>
                </div>
                <div style="height: 250px;">
                    <canvas id="buyerActivityChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-custom p-4 h-100 d-flex flex-column">
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-pie-chart-fill me-2" style="color: #D32F2F;"></i>Status Pesanan</h5>
                <small class="text-muted mb-3">Ringkasan seluruh pesanan Anda</small>
                <div class="flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 210px;">
                    @if($stats['total_orders'] > 0)
                        <canvas id="buyerStatusChart"></canvas>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-pie-chart fs-1 d-block mb-2" style="color: #FECACA;"></i>
                            <small>Belum ada data pesanan untuk ditampilkan</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card card-custom p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-2" style="color: #D32F2F;"></i>Pesanan Terbaru</h5>
                <small class="text-muted">5 transaksi terakhir Anda di Jajanku UMC</small>
            </div>
            <a href="{{ route('buyer.orders') }}" class="btn btn-sm btn-outline-umc rounded-pill px-3">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Toko UMKM</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td class="fw-bold text-dark">{{ $order->order_code }}</td>
                                <td>{{ $order->umkm ? $order->umkm->business_name : 'UMKM UMC' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $order->items->sum('quantity') }} item</span></td>
                                <td class="fw-bold" style="color: #D32F2F;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $isDone = $order->order_status === 'Selesai';
                                        $isCancel = in_array($order->order_status, ['Dibatalkan', 'Ditolak']);
                                    @endphp
                                    <span class="badge rounded-pill px-3 py-1 {{ $isDone ? 'bg-danger text-white' : ($isCancel ? 'bg-secondary text-white' : 'bg-white text-danger border border-danger') }}">
                                        {{ $order->order_status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('buyer.orders.show', $order->order_code) }}" class="btn btn-sm btn-outline-umc rounded-pill px-3">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4 text-muted">
                <i class="bi bi-bag-x fs-1 d-block mb-2" style="color: #FECACA;"></i>
                <p class="mb-2">Anda belum memiliki pesanan.</p>
                <a href="{{ route('buyer.catalog') }}" class="btn btn-sm btn-umc rounded-pill px-4">Mulai Pesan Sekarang</a>
            </div>
        @endif
    </div>

    <!-- Recommended Products -->
    @if($recommendedProducts->count() > 0)
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-stars me-2" style="color: #D32F2F;"></i>Rekomendasi Menu Untuk Anda</h5>
                <a href="{{ route('buyer.catalog') }}" class="text-decoration-none small fw-semibold">Lihat Katalog <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                @foreach($recommendedProducts as $prod)
                    <div class="col-lg-4 col-md-6">
                        <div class="card card-custom h-100 p-3 text-center d-flex flex-column">
                            @if($prod->product_photo)
                                <div class="rounded-3 overflow-hidden mb-3" style="height: 165px; background-color: #FEF2F2;">
                                    <img src="{{ asset('storage/' . $prod->product_photo) }}" alt="{{ $prod->product_name }}" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                            @else
                                <div class="rounded-3 p-3 mb-3 d-flex align-items-center justify-content-center" style="height: 165px; background-color: #FEF2F2;">
                                    <i class="bi bi-bag-heart fs-1" style="color: #D32F2F;"></i>
                                </div>
                            @endif
                            <span class="badge bg-white text-muted border small mb-1 text-truncate">{{ $prod->umkm->business_name }}</span>
                            <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $prod->product_name }}</h6>
                            <p class="fw-bold mb-3" style="color: #D32F2F;">Rp {{ number_format($prod->price, 0, ',', '.') }}</p>
                            <div class="mt-auto">
                                <a href="{{ route('buyer.umkm.detail', $prod->umkm_id) }}" class="btn btn-sm btn-umc w-100 rounded-pill">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels = @json($chartLabels);
    const spendingData = @json($chartSpending);
    const countData = @json($chartCounts);

    const activityCtx = document.getElementById('buyerActivityChart');
    if (activityCtx) {
        let mode = 'spending';
        const activityChart = new Chart(activityCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Belanja (Rp)',
                    data: spendingData,
                    borderColor: '#D32F2F',
                    backgroundColor: 'rgba(211, 47, 47, 0.12)',
                    borderWidth: 3,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#D32F2F',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                if (mode === 'spending') {
                                    return 'Belanja: Rp ' + Number(ctx.raw).toLocaleString('id-ID');
                                }
                                return 'Pesanan: ' + ctx.raw + ' transaksi';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                if (mode === 'spending') {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                                return value;
                            }
                        }
                    }
                }
            }
        });

        const btnSpending = document.getElementById('btnChartSpending');
        const btnCount = document.getElementById('btnChartCount');

        btnSpending.addEventListener('click', function () {
            mode = 'spending';
            btnSpending.className = 'btn btn-umc active';
            btnCount.className = 'btn btn-outline-umc';
            activityChart.data.datasets[0].label = 'Total Belanja (Rp)';
            activityChart.data.datasets[0].data = spendingData;
            activityChart.update();
        });

        btnCount.addEventListener('click', function () {
            mode = 'count';
            btnCount.className = 'btn btn-umc active';
            btnSpending.className = 'btn btn-outline-umc';
            activityChart.data.datasets[0].label = 'Jumlah Pesanan';
            activityChart.data.datasets[0].data = countData;
            activityChart.update();
        });
    }

    const statusCtx = document.getElementById('buyerStatusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Aktif / Diproses', 'Selesai', 'Dibatalkan / Ditolak'],
                datasets: [{
                    data: [
                        {{ $stats['active_orders'] }},
                        {{ $stats['completed_orders'] }},
                        {{ $stats['cancelled_orders'] }}
                    ],
                    backgroundColor: ['#F59E0B', '#D32F2F', '#9CA3AF'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 14 }
                    }
                }
            }
        });
    }
})();
</script>
@endsection
