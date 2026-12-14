@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <h1>Dashboard Tanikuy</h1>
        <p>Ringkasan penjualan dan persediaan toko</p>
    </div>
    <div class="page-actions">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('eoq.index') }}" class="btn btn-quiet">Analisis EOQ</a>
        @endif
        <a href="{{ route('transactions.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Transaksi Baru
        </a>
    </div>
</div>

<dl class="metric-grid">
    <div class="metric-card metric-forest">
        <dt>Stok kritis</dt>
        <dd class="metric-value">{{ $criticalProductCount }} produk</dd>
        <dd class="small mb-0">
            @if($criticalProductCount > 0)
                <a href="{{ route('stock.index', ['status_stok' => 'critical']) }}">Lihat stok kritis <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
            @else
                Stok dalam batas aman
            @endif
        </dd>
    </div>
    <div class="metric-card">
        <dt class="d-flex align-items-center justify-content-between gap-1">
            Penjualan bulan ini <span class="metric-icon metric-icon-green" aria-hidden="true"><i class="bi bi-wallet2"></i></span>
        </dt>
        <dd class="metric-value">{{ formatRupiah($monthRevenue) }}</dd>
        <dd class="small text-muted mb-0">{{ $totalTransactionsMonth }} transaksi selesai</dd>
    </div>
    <div class="metric-card">
        <dt class="d-flex align-items-center justify-content-between gap-1">
            Penjualan hari ini <span class="metric-icon metric-icon-lime" aria-hidden="true"><i class="bi bi-cash-stack"></i></span>
        </dt>
        <dd class="metric-value">{{ formatRupiah($todayRevenue) }}</dd>
        <dd class="small text-muted mb-0">{{ now()->locale('id')->translatedFormat('d F Y') }}</dd>
    </div>
    <div class="metric-card">
        <dt class="d-flex align-items-center justify-content-between gap-1">
            Produk aktif <span class="metric-icon metric-icon-blue" aria-hidden="true"><i class="bi bi-box-seam"></i></span>
        </dt>
        <dd class="metric-value">{{ $totalProducts }}</dd>
        <dd class="small text-muted mb-0">{{ $totalCategories }} kategori · {{ $totalSuppliers }} pemasok</dd>
    </div>
</dl>

<div class="row g-3">
    <div class="col-xl-8">
        <section class="table-card-custom" aria-labelledby="sales-chart-title">
            <div class="table-card-header">
                <h2 class="h5 m-0" id="sales-chart-title">Tren penjualan</h2>
                <span class="small text-muted">14 hari terakhir</span>
            </div>
            <div class="chart-panel">
                <div id="salesTrendChart" aria-label="Grafik omzet penjualan harian selama 14 hari"></div>
            </div>
        </section>

        <section class="table-card-custom" aria-labelledby="critical-stock-title">
            <div class="table-card-header">
                <h2 class="h5 m-0" id="critical-stock-title">Stok kritis</h2>
                <a href="{{ route('stock.index', ['status_stok' => 'critical']) }}" class="small fw-semibold">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0" aria-labelledby="critical-stock-title">
                    <thead class="table-light text-muted small">
                        <tr>
                            <th class="ps-4">Produk</th>
                            <th>Kategori</th>
                            <th>Stok saat ini</th>
                            <th>Stok minimum</th>
                            <th>Rekomendasi EOQ</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($criticalProducts as $prod)
                            @php
                                $eoqCalc = app(\App\Services\EoqService::class)->calculate($prod);
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $prod->nama_barang }}</div>
                                    <div class="text-muted small">{{ $prod->kode_barang }}</div>
                                </td>
                                <td>
                                    {{ $prod->kategori->nama ?? '—' }}
                                </td>
                                <td>
                                    <span class="status-badge-critical">
                                        {{ $prod->stok_saat_ini }} {{ $prod->satuan }}
                                    </span>
                                </td>
                                <td class="text-muted small">
                                    {{ $prod->stok_minimum }} {{ $prod->satuan }}
                                </td>
                                <td>
                                    <div class="fw-bold text-success">
                                        Pesan {{ $eoqCalc['eoq_qty'] }} {{ $prod->satuan }}
                                    </div>
                                    <div class="text-muted small text-nowrap">
                                        Estimasi biaya {{ formatRupiah($eoqCalc['eoq_qty'] * $prod->harga_beli) }}
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('stock.index') }}" class="btn btn-sm btn-light border" title="Lihat stok barang">
                                        Lihat stok
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Tidak ada produk dengan stok kritis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="col-xl-4">
        <section class="table-card-custom" aria-labelledby="top-products-title">
            <div class="table-card-header">
                <h2 class="h5 m-0" id="top-products-title">Produk terlaris</h2>
            </div>
            <ol class="list-unstyled mb-0 px-3">
                @forelse($topProducts as $index => $top)
                    <li class="dashboard-list-item py-2 d-flex align-items-start justify-content-between gap-2">
                        <div class="min-w-0 d-flex gap-1">
                            <span class="dashboard-rank {{ $loop->first ? 'dashboard-rank-first' : '' }}">{{ $index + 1 }}</span>
                            <div class="min-w-0">
                                <strong class="d-block text-truncate" title="{{ $top->nama_barang }}">{{ $top->nama_barang }}</strong>
                                <span class="text-muted small">{{ formatRupiah($top->total_omset) }}</span>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark border text-nowrap">{{ $top->total_qty }} {{ $top->satuan }}</span>
                    </li>
                @empty
                    <li class="py-3 small text-muted">Belum ada penjualan.</li>
                @endforelse
            </ol>
        </section>

        <section class="table-card-custom" aria-labelledby="recent-sales-title">
            <div class="table-card-header">
                <h2 class="h5 m-0" id="recent-sales-title">Transaksi terbaru</h2>
                <a href="{{ route('transactions.index') }}" class="small fw-semibold">Lihat semua</a>
            </div>
            <ul class="list-unstyled mb-0 px-3">
                @forelse($recentTransactions as $tx)
                    <li class="dashboard-list-item py-2">
                        <div class="d-flex flex-wrap justify-content-between gap-1">
                            <a href="{{ route('transactions.show', $tx) }}" class="fw-semibold small">{{ $tx->nomor_transaksi }}</a>
                            <strong class="small text-success">{{ formatRupiah($tx->total) }}</strong>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between gap-1 text-muted small">
                            <span>{{ $tx->nama_pelanggan ?? 'Umum' }} · {{ strtoupper($tx->metode_pembayaran) }}</span>
                            <span>{{ $tx->tanggal->locale('id')->diffForHumans() }}</span>
                        </div>
                    </li>
                @empty
                    <li class="py-3 small text-muted">Belum ada transaksi.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dashboardStyles = getComputedStyle(document.documentElement);
    const chartForest = dashboardStyles.getPropertyValue('--forest').trim();
    const chartLime = dashboardStyles.getPropertyValue('--brand-lime').trim();
    const currency = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
    const compactNumber = new Intl.NumberFormat('id-ID', { notation: 'compact', maximumFractionDigits: 1 });

    new ApexCharts(document.querySelector('#salesTrendChart'), {
        series: [{ name: 'Omzet', data: @json($chartSales) }],
        chart: {
            type: 'area',
            height: 288,
            fontFamily: dashboardStyles.getPropertyValue('--bs-body-font-family'),
            foreColor: dashboardStyles.getPropertyValue('--muted').trim(),
            toolbar: { show: false },
            animations: { enabled: false }
        },
        colors: [chartForest],
        fill: { type: 'solid', opacity: 0.12 },
        stroke: { curve: 'straight', width: 2 },
        markers: { size: 3, colors: [chartLime], strokeColors: chartForest, strokeWidth: 1 },
        dataLabels: { enabled: false },
        xaxis: {
            categories: @json($chartLabels),
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            min: 0,
            tickAmount: 4,
            labels: { formatter: value => compactNumber.format(value) }
        },
        grid: { borderColor: dashboardStyles.getPropertyValue('--line').trim() },
        tooltip: { y: { formatter: value => currency.format(value) } },
        responsive: [{
            breakpoint: 576,
            options: {
                chart: { height: 248 },
                xaxis: { labels: { rotate: 0, formatter: (value, _, info) => info?.i % 2 === 1 ? '' : value } }
            }
        }]
    }).render();
</script>
@endpush
