@extends('layouts.app')

@section('title', 'Laporan Valuasi Stok')

@section('content')
<div class="page-heading">
    <div>
        <h1>Valuasi Persediaan</h1>
        <p>Nilai stok saat ini dan potensi penjualan</p>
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
        <dt>Total stok</dt>
        <dd class="metric-value">{{ number_format($totalStockUnits, 0, ',', '.') }} Unit</dd>
    </div>
    <div class="metric-card">
        <dt>Modal persediaan</dt>
        <dd class="metric-value text-primary">{{ formatRupiah($totalAssetCost) }}</dd>
    </div>
    <div class="metric-card">
        <dt>Potensi omzet</dt>
        <dd class="metric-value text-success">{{ formatRupiah($totalAssetPotential) }}</dd>
    </div>
    <div class="metric-card">
        <dt>Potensi laba</dt>
        <dd class="metric-value text-warning">{{ formatRupiah($potentialProfit) }}</dd>
    </div>
</dl>

<div class="table-card-custom">
    <div class="table-card-header">
        <h5 class="fw-bold text-dark m-0">Rincian Valuasi Stok per SKU</h5>
        <span class="badge bg-light text-dark border">{{ $products->count() }} Produk</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle m-0">
            <thead class="table-light text-muted small">
                <tr>
                    <th class="ps-4">Kode & Nama Barang</th>
                    <th>Kategori</th>
                    <th>Sisa Stok</th>
                    <th>Harga Beli (HPP)</th>
                    <th>Harga Jual</th>
                    <th>Total Nilai Modal</th>
                    <th class="text-end pe-4">Total Nilai Jual</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $prod)
                    @php
                        $assetCost = $prod->stok_saat_ini * (float)$prod->harga_beli;
                        $assetPotential = $prod->stok_saat_ini * (float)$prod->harga_jual;
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $prod->nama_barang }}</div>
                            <div class="text-muted small"><code>{{ $prod->kode_barang }}</code></div>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-light text-dark border">
                                {{ $prod->kategori->nama ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-bold">{{ $prod->stok_saat_ini }}</span> {{ $prod->satuan }}
                        </td>
                        <td class="text-muted small">{{ formatRupiah($prod->harga_beli) }}</td>
                        <td class="text-muted small">{{ formatRupiah($prod->harga_jual) }}</td>
                        <td class="fw-bold text-primary">{{ formatRupiah($assetCost) }}</td>
                        <td class="text-end pe-4 fw-bold text-success">{{ formatRupiah($assetPotential) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
