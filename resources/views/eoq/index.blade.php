@extends('layouts.app')

@section('title', 'Algoritma EOQ & Data Kebutuhan')

@section('content')
<div class="page-heading">
    <div>
        <h1>Analisis EOQ</h1>
        <p>Rekomendasi jumlah pemesanan dan estimasi biaya</p>
    </div>
    <div class="page-actions">
        <form action="{{ route('eoq.calculate.all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-brand">
                <i class="bi bi-arrow-clockwise"></i> Hitung Ulang Semua EOQ
            </button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <section class="card-custom formula-panel h-100 mb-0" aria-labelledby="eoq-formula-title">
            <h2 class="h5 mb-3" id="eoq-formula-title">Rumus EOQ</h2>
            <p class="eoq-formula">Q* = √((2 × D × S) / H)</p>
            <dl class="row g-2 small mb-0">
                <div class="col-md-4">
                    <dt>D · Permintaan tahunan</dt>
                    <dd class="mb-0 text-muted">Penjualan dalam satu tahun</dd>
                </div>
                <div class="col-md-4">
                    <dt>S · Biaya pemesanan</dt>
                    <dd class="mb-0 text-muted">Biaya per pesanan</dd>
                </div>
                <div class="col-md-4">
                    <dt>H · Biaya penyimpanan</dt>
                    <dd class="mb-0 text-muted">Biaya per unit per tahun</dd>
                </div>
            </dl>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="card-custom h-100 mb-0" aria-labelledby="eoq-reorder-title">
            <h2 class="h5 mb-3" id="eoq-reorder-title">Ringkasan pemesanan</h2>
            <dl class="row g-3 mb-0">
                <div class="col-sm-6">
                    <dt class="small text-muted">Produk perlu dipesan</dt>
                    <dd class="metric-value">{{ $reorderNeededProducts->count() }}</dd>
                </div>
                <div class="col-sm-6">
                    <dt class="small text-muted">Estimasi biaya</dt>
                    <dd class="metric-value">{{ formatRupiah($totalEstimatedReorderCost) }}</dd>
                </div>
            </dl>
            @if($reorderNeededProducts->isNotEmpty())
                <a href="{{ route('eoq.index', ['only_reorder' => 1]) }}" class="btn btn-quiet btn-sm mt-3">Filter stok kritis</a>
            @endif
        </section>
    </div>
</div>

<div class="table-card-custom">
    <div class="table-card-header">
        <div class="d-flex align-items-center gap-3">
            <h5 class="fw-bold text-dark m-0">Tabel Rekomendasi Pemesanan Optimal (EOQ)</h5>
            @if($onlyReorder)
                <a href="{{ route('eoq.index') }}" class="badge bg-secondary text-white text-decoration-none">
                    Tampilkan Semua Produk [x]
                </a>
            @endif
        </div>
        <div>
            <form action="{{ route('eoq.index') }}" method="GET" class="d-flex gap-2">
                <input type="hidden" name="only_reorder" value="{{ $onlyReorder ? 1 : 0 }}">
                <select name="kategori_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $kategoriId == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle m-0">
            <thead class="table-light text-muted small">
                <tr>
                    <th class="ps-4">Produk & SKU</th>
                    <th>Stok Sekarang / Min</th>
                    <th>Demand Tahunan (D)</th>
                    <th>Biaya Pesan (S)</th>
                    <th>Biaya Simpan (H)</th>
                    <th class="table-success text-success">Jumlah Order EOQ (Q*)</th>
                    <th>Frekuensi Order</th>
                    <th>Estimasi Biaya Order</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                    <tr class="{{ $prod->stok_saat_ini <= $prod->stok_minimum ? 'table-danger-subtle' : '' }}">
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $prod->nama_barang }}</div>
                            <div class="text-muted small">
                                <code>{{ $prod->kode_barang }}</code> &bull; {{ $prod->kategori->nama ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold {{ $prod->stok_saat_ini <= $prod->stok_minimum ? 'text-danger' : 'text-dark' }}">
                                {{ $prod->stok_saat_ini }} {{ $prod->satuan }}
                            </div>
                            <div class="text-muted" style="font-size: 0.75rem;">Min: {{ $prod->stok_minimum }} {{ $prod->satuan }}</div>
                        </td>
                        <td>
                            <span class="fw-bold">{{ $prod->eoq->annual_demand }}</span> {{ $prod->satuan }}/th
                        </td>
                        <td class="text-muted small">{{ formatRupiah($prod->eoq->ordering_cost) }}</td>
                        <td class="text-muted small">{{ formatRupiah($prod->eoq->holding_cost) }}</td>
                        <td class="table-success">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                {{ $prod->eoq->eoq_qty }} {{ $prod->satuan }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-bold">{{ $prod->eoq->order_frequency }}x</span> / tahun
                        </td>
                        <td class="fw-bold text-dark">
                            {{ formatRupiah($prod->estimated_reorder_cost) }}
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('eoq.calculate.single', $prod) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-light border" title="Hitung Ulang">
                                    <i class="bi bi-arrow-repeat text-success"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">Tidak ada data produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
