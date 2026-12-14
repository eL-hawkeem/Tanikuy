@extends('layouts.app')

@section('title', 'Laporan Laba Kotor')

@section('content')
<div class="page-heading">
    <div>
        <h1>Laporan Laba Kotor</h1>
        <p>Ringkasan penjualan dan harga pokok per periode</p>
    </div>
    <div class="page-actions d-print-none">
        <a href="{{ route('reports.sales') }}" class="btn btn-outline-secondary">
            <i class="bi bi-receipt"></i> Laporan Penjualan
        </a>
        <button type="button" class="btn btn-brand" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak Laporan
        </button>
    </div>
</div>

<dl class="metric-grid">
    <div class="metric-card">
        <dt>Penjualan</dt>
        <dd class="metric-value">{{ formatRupiah($totalSales) }}</dd>
    </div>
    <div class="metric-card">
        <dt>Total HPP</dt>
        <dd class="metric-value text-secondary">{{ formatRupiah($totalHpp) }}</dd>
    </div>
    <div class="metric-card">
        <dt>Laba kotor</dt>
        <dd class="metric-value text-success">{{ formatRupiah($totalGrossProfit) }}</dd>
    </div>
    <div class="metric-card">
        <dt>Margin laba</dt>
        <dd class="metric-value text-warning">{{ number_format($profitMargin, 1) }}%</dd>
    </div>
</dl>

<div class="table-card-custom">
    <div class="table-card-header">
        <form action="{{ route('reports.profit') }}" method="GET" class="row g-2 w-100 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light">Dari:</span>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light">Sampai:</span>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-sm btn-forest w-100">
                    <i class="bi bi-filter"></i> Analisis Periode
                </button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle m-0">
            <thead class="table-light text-muted small">
                <tr>
                    <th class="ps-4">Nama Produk</th>
                    <th class="text-center">Total Terjual</th>
                    <th>Total Omset</th>
                    <th>Total HPP Modal</th>
                    <th>Laba Kotor</th>
                    <th class="text-end pe-4">Margin (%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemProfits as $item)
                    @php
                        $itemMargin = $item->total_penjualan > 0 ? (($item->laba_kotor / $item->total_penjualan) * 100) : 0;
                    @endphp
                    <tr>
                        <td class="ps-4 fw-bold text-dark">
                            {{ $item->nama_barang }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">
                                {{ $item->total_qty }} {{ $item->satuan }}
                            </span>
                        </td>
                        <td class="fw-semibold text-dark">{{ formatRupiah($item->total_penjualan) }}</td>
                        <td class="text-muted small">{{ formatRupiah($item->total_hpp) }}</td>
                        <td class="fw-bold text-success fs-6">{{ formatRupiah($item->laba_kotor) }}</td>
                        <td class="text-end pe-4">
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                {{ number_format($itemMargin, 1) }}%
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada penjualan di periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($itemProfits->count() > 0)
                <tfoot class="table-light">
                    <tr>
                        <td class="ps-4 fw-bold fs-6">TOTAL:</td>
                        <td class="text-center fw-bold">{{ $itemProfits->sum('total_qty') }} Unit</td>
                        <td class="fw-bold">{{ formatRupiah($totalSales) }}</td>
                        <td class="fw-bold">{{ formatRupiah($totalHpp) }}</td>
                        <td class="fw-bold text-success fs-5">{{ formatRupiah($totalGrossProfit) }}</td>
                        <td class="text-end pe-4 fw-bold fs-6 text-success">{{ number_format($profitMargin, 1) }}%</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
