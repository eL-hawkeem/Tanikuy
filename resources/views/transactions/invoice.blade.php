<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur {{ $transaction->nomor_transaksi }} — Tanikuy</title>
    @include('components.interface-styles')
    <style>
        body {
            font-family: var(--bs-body-font-family);
            margin: 0;
            padding: 20px;
            color: var(--ink);
            background: #ffffff;
            font-size: 13px;
        }
        .invoice-box {
            max-width: 640px;
            margin: auto;
            border: 1px solid var(--line);
            padding: clamp(12px, 4vw, 24px);
            border-radius: 12px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--forest);
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 24px;
            font-weight: 650;
            color: var(--forest);
        }
        .invoice-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 16px;
            margin-bottom: 16px;
        }
        .invoice-meta dt {
            color: var(--muted);
            font-weight: 500;
        }
        .invoice-meta dd {
            margin: 0;
            overflow-wrap: anywhere;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .items-table th {
            background: var(--subtle);
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid var(--line);
            font-size: 12px;
        }
        .items-table td {
            padding: 8px;
            border-bottom: 1px solid var(--line);
        }
        .text-end { text-align: right; }
        .total-box {
            background: var(--subtle);
            padding: 12px 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--muted);
        }
        .invoice-table-scroll { overflow-x: auto; }
        .items-table :is(th, td):not(:first-child) { white-space: nowrap; }
        .items-table td:first-child { overflow-wrap: anywhere; }
        @media (max-width: 575.98px) {
            body { padding: 12px; }
            .header { gap: 8px; }
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .invoice-table-scroll { overflow: visible; }
            .invoice-box { border: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print text-center mb-3">
        <button type="button" class="btn btn-brand" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Cetak atau Simpan PDF</button>
    </div>

    <main class="invoice-box">
        <div class="header">
            <div>
                <div class="brand">Tanikuy</div>
            </div>
            <div style="text-align: right;">
                <h1 class="fs-6 fw-semibold mb-1">Faktur penjualan</h1>
                <div style="color: var(--forest); font-weight: bold;">{{ $transaction->nomor_transaksi }}</div>
            </div>
        </div>

        <dl class="invoice-meta">
            <div>
                <dt>Tanggal</dt>
                <dd>{{ $transaction->tanggal->locale('id')->translatedFormat('d F Y, H:i') }}</dd>
            </div>
            <div>
                <dt>Pembeli</dt>
                <dd>{{ $transaction->nama_pelanggan ?? 'Pelanggan Umum' }}</dd>
            </div>
            <div>
                <dt>Metode pembayaran</dt>
                <dd>{{ strtoupper($transaction->metode_pembayaran) }}</dd>
            </div>
            <div>
                <dt>Kasir</dt>
                <dd>{{ $transaction->user->name ?? 'Kasir Tanikuy' }}</dd>
            </div>
            <div>
                <dt>Status</dt>
                <dd>{{ $transaction->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}</dd>
            </div>
        </dl>

        <div class="invoice-table-scroll">
        <table class="items-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th style="text-align: center;">Jumlah</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product->nama_barang ?? 'Item' }}</strong><br>
                            <small style="color: var(--muted);">{{ $item->product->kode_barang ?? '' }}</small>
                        </td>
                        <td>{{ formatRupiah($item->harga_satuan) }}</td>
                        <td style="text-align: center;">{{ $item->jumlah }} {{ $item->product->satuan ?? '' }}</td>
                        <td class="text-end">{{ formatRupiah($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        </div>

        <div class="total-box">
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                <span>Subtotal:</span>
                <span>{{ formatRupiah($transaction->subtotal) }}</span>
            </div>
            @if($transaction->diskon > 0)
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; color: var(--sys-red);">
                    <span>Diskon:</span>
                    <span>- {{ formatRupiah($transaction->diskon) }}</span>
                </div>
            @endif
            <div style="display: flex; justify-content: space-between; font-size: 15px; font-weight: bold; border-top: 1px solid var(--line); padding-top: 6px;">
                <span>Total Bayar:</span>
                <span style="color: var(--forest);">{{ formatRupiah($transaction->total) }}</span>
            </div>
        </div>

        <div class="footer">
            Terima kasih telah berbelanja produk pertanian di Tanikuy.<br>
            Barang yang sudah dibeli tidak dapat ditukar kecuali ada perjanjian sebelumnya.
        </div>
    </main>
</body>
</html>
