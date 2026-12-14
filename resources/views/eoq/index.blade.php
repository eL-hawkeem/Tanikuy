@extends('layouts.app')

@section('title', 'Rekomendasi Pemesanan')

@section('content')
<div class="page-heading">
    <h1>Rekomendasi Pemesanan</h1>
    <form action="{{ route('eoq.calculate.all') }}" method="POST" class="page-actions">
        @csrf
        <button type="submit" class="btn btn-brand">
            <i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Hitung Ulang Semua
        </button>
    </form>
</div>

<section class="card-custom" aria-labelledby="reorder-summary-title">
    <h2 class="h5 mb-3" id="reorder-summary-title">Ringkasan pemesanan</h2>
    <dl class="row g-3 mb-0">
        <div class="col-sm-6">
            <dt class="small text-muted">Produk perlu dipesan</dt>
            <dd class="metric-value">{{ $reorderNeededProducts->count() }}</dd>
        </div>
        <div class="col-sm-6">
            <dt class="small text-muted">Estimasi biaya barang yang perlu dipesan</dt>
            <dd class="metric-value">{{ formatRupiah($totalEstimatedReorderCost) }}</dd>
        </div>
    </dl>
</section>

<section class="table-card-custom" aria-labelledby="reorder-products-title">
    <div class="table-card-header">
        <h2 class="h5 m-0" id="reorder-products-title">Daftar produk</h2>
        <form action="{{ route('eoq.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <select name="kategori_id" class="form-select form-select-sm w-auto" aria-label="Kategori produk">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($kategoriId == $category->id)>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>
            <div class="form-check mb-0">
                <input type="checkbox" class="form-check-input" name="only_reorder" value="1"
                    id="only-reorder" @checked($onlyReorder)>
                <label for="only-reorder" class="form-check-label small">Perlu dipesan saja</label>
            </div>
            <button type="submit" class="btn btn-forest btn-sm">Terapkan</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle m-0">
            <thead>
                <tr>
                    <th scope="col" class="ps-4">Produk</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Jumlah disarankan</th>
                    <th scope="col" class="text-end">Estimasi biaya barang</th>
                    <th scope="col" class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold">{{ $product->nama_barang }}</div>
                            <div class="small text-muted">{{ $product->kode_barang }} · {{ $product->kategori->nama ?? 'Tanpa kategori' }}</div>
                            <details class="small mt-1">
                                <summary>Rincian perhitungan</summary>
                                <dl class="mt-1 mb-0">
                                    <dt>Perkiraan permintaan tahunan</dt>
                                    <dd>{{ $product->eoq->annual_demand }} {{ $product->satuan }}</dd>
                                    <dt>Biaya per pesanan</dt>
                                    <dd>{{ formatRupiah($product->eoq->ordering_cost) }}</dd>
                                    <dt>Biaya simpan per unit per tahun</dt>
                                    <dd>{{ formatRupiah($product->eoq->holding_cost) }}</dd>
                                    <dt>Frekuensi pemesanan</dt>
                                    <dd class="mb-0">{{ $product->eoq->order_frequency }} kali per tahun</dd>
                                </dl>
                            </details>
                        </td>
                        <td>
                            <div class="text-nowrap {{ $product->eoq->needs_reorder ? 'text-danger fw-semibold' : '' }}">
                                {{ $product->stok_saat_ini }} {{ $product->satuan }}
                            </div>
                            <div class="small text-muted text-nowrap">Minimum {{ $product->stok_minimum }} {{ $product->satuan }}</div>
                            @if($product->eoq->needs_reorder)
                                <span class="status-badge-critical mt-1">Perlu dipesan</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-success text-nowrap">{{ $product->eoq->eoq_qty }} {{ $product->satuan }}</div>
                            <x-eoq-data-note :has-sales-history="$product->eoq->has_sales_history"
                                :limited-sales-history="$product->eoq->limited_sales_history" />
                        </td>
                        <td class="text-end text-nowrap">{{ formatRupiah($product->estimated_reorder_cost) }}</td>
                        <td class="text-end pe-4">
                            <form action="{{ route('eoq.calculate.single', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-quiet btn-sm" aria-label="Hitung ulang untuk {{ $product->nama_barang }}">
                                    Hitung Ulang
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada produk yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<details class="card-custom formula-panel">
    <summary class="fw-semibold">Cara perhitungan</summary>
    <div class="mt-3">
        <p class="small">EOQ memperkirakan jumlah barang per pesanan berdasarkan permintaan, biaya pemesanan, dan biaya penyimpanan.</p>
        <p class="eoq-formula">Q* = √((2 × D × S) / H)</p>
        <dl class="row g-2 small mb-3">
            <div class="col-md-4">
                <dt>D · Permintaan tahunan</dt>
                <dd class="mb-0 text-muted">Perkiraan dari penjualan pada 12 bulan terakhir, atau dari stok minimum jika belum ada penjualan.</dd>
            </div>
            <div class="col-md-4">
                <dt>S · Biaya pemesanan</dt>
                <dd class="mb-0 text-muted">Biaya per pesanan.</dd>
            </div>
            <div class="col-md-4">
                <dt>H · Biaya penyimpanan</dt>
                <dd class="mb-0 text-muted">Biaya simpan per unit per tahun.</dd>
            </div>
        </dl>
        <p class="small text-muted mb-0">Estimasi biaya barang dihitung dari jumlah yang disarankan dikali harga beli per unit.</p>
    </div>
</details>
@endsection
