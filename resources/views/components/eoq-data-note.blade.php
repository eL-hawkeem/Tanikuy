@props(['hasSalesHistory', 'limitedSalesHistory'])

@if(!$hasSalesHistory)
    <div class="small mt-1">
        <span class="status-badge-warning">Data belum cukup</span>
        <div class="text-muted mt-1">Perkiraan dari stok minimum</div>
    </div>
@elseif($limitedSalesHistory)
    <div class="small mt-1">
        <span class="status-badge-warning">Data terbatas</span>
        <div class="text-muted mt-1">Riwayat penjualan kurang dari 3 bulan</div>
    </div>
@endif
