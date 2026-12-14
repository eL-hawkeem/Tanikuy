@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="page-heading">
    <div>
        <h1>Laporan Penjualan</h1>
        <p>Omzet dan jumlah transaksi per periode</p>
    </div>
    <div class="page-actions d-print-none">
        <a href="{{ route('reports.profit') }}" class="btn btn-outline-success">
            <i class="bi bi-graph-up-arrow"></i> Laporan Laba Kotor
        </a>
        <a href="{{ route('reports.stock') }}" class="btn btn-outline-secondary">
            <i class="bi bi-boxes"></i> Valuasi Inventaris
        </a>
        <button type="button" class="btn btn-brand" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak Laporan
        </button>
    </div>
</div>

<dl class="metric-grid metric-grid-three">
    <div class="metric-card">
        <dt>Total omzet</dt>
        <dd class="metric-value text-success">{{ formatRupiah($totalRevenue) }}</dd>
    </div>
    <div class="metric-card">
        <dt>Jumlah transaksi</dt>
        <dd class="metric-value">{{ $totalTransactions }} Transaksi</dd>
    </div>
    <div class="metric-card">
        <dt>Rata-rata per transaksi</dt>
        <dd class="metric-value">{{ formatRupiah($averageTx) }}</dd>
    </div>
</dl>

<div class="table-card-custom">
    <div class="table-card-header">
        <form action="{{ route('reports.sales') }}" method="GET" class="row g-2 w-100 align-items-center">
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
                    <i class="bi bi-filter"></i> Tampilkan Rekap
                </button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle m-0">
            <thead class="table-light text-muted small">
                <tr>
                    <th class="ps-4">Tanggal Transaksi</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Diskon Diberikan</th>
                    <th>Rata-rata Omset</th>
                    <th class="text-end pe-4">Total Omset Harian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dailyReports as $r)
                    <tr>
                        <td class="ps-4 fw-bold text-dark">
                            <i class="bi bi-calendar-event me-2 text-success"></i>
                            {{ formatTanggal($r->tgl, 'l, d F Y') }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-3 py-1">
                                {{ $r->total_tx }} Transaksi
                            </span>
                        </td>
                        <td class="text-muted">
                            {{ formatRupiah($r->total_diskon) }}
                        </td>
                        <td class="text-muted">
                            {{ formatRupiah($r->total_tx > 0 ? $r->omset / $r->total_tx : 0) }}
                        </td>
                        <td class="text-end pe-4 fw-bold text-success fs-6">
                            {{ formatRupiah($r->omset) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Tidak ada transaksi dalam periode yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($dailyReports->count() > 0)
                <tfoot class="table-light">
                    <tr>
                        <td class="ps-4 fw-bold fs-6">TOTAL PERIODE:</td>
                        <td class="fw-bold fs-6">{{ $totalTransactions }} Transaksi</td>
                        <td class="text-muted">-</td>
                        <td class="text-muted">-</td>
                        <td class="text-end pe-4 fw-bold fs-5 text-success">{{ formatRupiah($totalRevenue) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
