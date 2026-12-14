@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $canViewReorderRecommendations = auth()->user()->isAdmin();
    $chartStartInput = old('start_date');
    $chartEndInput = old('end_date');
@endphp

<div class="page-heading">
    <div>
        <h1>Dashboard Tanikuy</h1>
        <p>Ringkasan penjualan dan persediaan toko</p>
    </div>
    <div class="page-actions">
        @if($canViewReorderRecommendations)
            <a href="{{ route('eoq.index') }}" class="btn btn-quiet">Rekomendasi Pemesanan</a>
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
                <div>
                    <h2 class="h5 m-0" id="sales-chart-title">Tren penjualan</h2>
                    <p class="small text-muted m-0">
                        {{ $chart['start']->locale('id')->translatedFormat('d M Y') }}
                        @unless($chart['start']->isSameDay($chart['end']))
                            – {{ $chart['end']->locale('id')->translatedFormat('d M Y') }}
                        @endunless
                        · {{ $chart['unit_label'] }}
                    </p>
                </div>
                <nav class="chart-period-options" aria-label="Periode grafik penjualan">
                    @foreach(\App\Enums\SalesTrendPeriod::cases() as $period)
                        @continue($period === \App\Enums\SalesTrendPeriod::Custom)

                        <a class="btn btn-sm {{ $chartPeriod === $period ? 'btn-forest' : 'btn-quiet' }}"
                            href="{{ route('dashboard', ['period' => $period->value]) }}"
                            @if($chartPeriod === $period) aria-current="page" @endif>
                            {{ $period->label() }}
                        </a>
                    @endforeach
                </nav>
            </div>
            @error('period')
                <p class="small text-danger px-3 mt-2 mb-0" role="alert">{{ $message }}</p>
            @enderror
            <details class="chart-range"
                @if($chartPeriod === \App\Enums\SalesTrendPeriod::Custom || $errors->hasAny(['start_date', 'end_date'])) open @endif>
                <summary class="small fw-semibold">{{ \App\Enums\SalesTrendPeriod::Custom->label() }}</summary>
                <form action="{{ route('dashboard') }}" method="GET" class="chart-range-form">
                    <input type="hidden" name="period" value="{{ \App\Enums\SalesTrendPeriod::Custom->value }}">
                    <div>
                        <label for="chart-start-date" class="form-label">Tanggal mulai</label>
                        <input id="chart-start-date" name="start_date" type="date" required
                            class="form-control @error('start_date') is-invalid @enderror"
                            value="{{ is_string($chartStartInput) ? $chartStartInput : $chart['start']->toDateString() }}"
                            @error('start_date') aria-describedby="chart-start-error" @enderror>
                        @error('start_date')
                            <div id="chart-start-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="chart-end-date" class="form-label">Tanggal akhir</label>
                        <input id="chart-end-date" name="end_date" type="date" required
                            class="form-control @error('end_date') is-invalid @enderror"
                            value="{{ is_string($chartEndInput) ? $chartEndInput : $chart['end']->toDateString() }}"
                            @error('end_date') aria-describedby="chart-end-error" @enderror>
                        @error('end_date')
                            <div id="chart-end-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-brand">Terapkan</button>
                </form>
            </details>
            <div class="chart-panel">
                <div id="salesTrendChart" aria-label="Grafik omzet penjualan {{ $chart['unit_label'] }}"></div>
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
                            @if($canViewReorderRecommendations)
                                <th>Jumlah disarankan</th>
                            @endif
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($criticalProducts as $prod)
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
                                @if($canViewReorderRecommendations)
                                    @php($eoqCalc = app(\App\Services\EoqService::class)->calculate($prod))
                                    <td>
                                        <div class="fw-bold text-success">
                                            {{ $eoqCalc['eoq_qty'] }} {{ $prod->satuan }}
                                        </div>
                                        <div class="text-muted small text-nowrap">
                                            Estimasi biaya {{ formatRupiah($eoqCalc['eoq_qty'] * $prod->harga_beli) }}
                                        </div>
                                        <x-eoq-data-note :has-sales-history="$eoqCalc['has_sales_history']"
                                            :limited-sales-history="$eoqCalc['limited_sales_history']" />
                                    </td>
                                @endif
                                <td class="text-end pe-4">
                                    <a href="{{ route('stock.index') }}" class="btn btn-sm btn-light border" title="Lihat stok barang">
                                        Lihat stok
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canViewReorderRecommendations ? 6 : 5 }}" class="text-center py-4 text-muted">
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
    const chartLabels = @json($chart['labels']);
    const labelIndexes = new Map(chartLabels.map((label, index) => [label, index]));
    const sparseLabel = (value, limit) => {
        const step = Math.ceil(chartLabels.length / limit);
        return labelIndexes.get(value) % step === 0 ? value : '';
    };

    new ApexCharts(document.querySelector('#salesTrendChart'), {
        series: [{ name: 'Omzet', data: @json($chart['sales']) }],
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
        markers: { size: chartLabels.length > 31 ? 0 : 3, colors: [chartLime], strokeColors: chartForest, strokeWidth: 1 },
        dataLabels: { enabled: false },
        xaxis: {
            categories: chartLabels,
            labels: { rotate: 0, formatter: value => sparseLabel(value, 12) },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            min: 0,
            tickAmount: 4,
            labels: { formatter: value => compactNumber.format(value) }
        },
        grid: { borderColor: dashboardStyles.getPropertyValue('--line').trim() },
        tooltip: {
            x: { formatter: (_, { dataPointIndex }) => chartLabels[dataPointIndex] },
            y: { formatter: value => currency.format(value) }
        },
        responsive: [{
            breakpoint: 576,
            options: {
                chart: { height: 248 },
                xaxis: { labels: { formatter: value => sparseLabel(value, 6) } }
            }
        }]
    }).render();
</script>
@endpush
