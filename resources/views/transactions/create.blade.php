@extends('layouts.app')

@section('title', 'Kasir')

@section('content')
<div class="page-heading">
    <div>
        <h1>Kasir</h1>
        <p>Pilih produk untuk memulai transaksi</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('transactions.index') }}" class="btn btn-quiet">Riwayat Penjualan</a>
    </div>
</div>

<form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
    @csrf

    <div class="row g-3">
        <!-- Kolom Kiri: Katalog Barang POS (Grid Interaktif) -->
        <div class="col-lg-7 col-xxl-8">
            <div class="card-custom pos-catalog">
                
                <!-- Toolbar Pencarian & Kategori -->
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="posSearchInput" class="form-control border-start-0 ps-0" placeholder="Cari produk atau SKU" aria-label="Cari produk atau SKU" autocomplete="off">
                            <button class="btn btn-outline-secondary border-start-0 d-none" type="button" id="btnClearSearch" aria-label="Hapus pencarian">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end text-muted small">
                        <span>Menampilkan <strong id="visibleProductCount">{{ count($products) }}</strong> produk</span>
                    </div>
                </div>

                <!-- Category Filter Pills -->
                <div class="category-filter-bar d-flex gap-2 pb-2 mb-3" role="group" aria-label="Filter kategori">
                    <button type="button" class="category-pill active" aria-pressed="true" data-category="all">
                        <span>Semua</span>
                        <span class="category-count">{{ count($products) }}</span>
                    </button>
                    @foreach($categories as $cat)
                        @php
                            $catCount = $products->where('kategori_id', $cat->id)->count();
                        @endphp
                        @if($catCount > 0)
                            <button type="button" class="category-pill" aria-pressed="false" data-category="{{ $cat->id }}">
                                <span>{{ $cat->nama }}</span>
                                <span class="category-count">{{ $catCount }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>

                <!-- Product Grid Cards -->
                <div class="product-grid-container">
                    <div class="row row-cols-2 row-cols-md-3 row-cols-xxl-4 g-2" id="productGrid">
                        @forelse($products as $prod)
                            <div class="col product-card-col" 
                                 data-category="{{ $prod->kategori_id }}"
                                 data-search="{{ strtolower($prod->nama_barang . ' ' . $prod->kode_barang . ' ' . ($prod->kategori->nama ?? '')) }}">
                                
                                <button type="button" class="pos-product-card"
                                        data-id="{{ $prod->id }}" data-nama="{{ $prod->nama_barang }}"
                                        data-kode="{{ $prod->kode_barang }}" data-harga="{{ $prod->harga_jual }}"
                                        data-stok="{{ $prod->stok_saat_ini }}" data-satuan="{{ $prod->satuan }}"
                                        aria-label="Tambah {{ $prod->nama_barang }} ke keranjang"
                                        id="card-prod-{{ $prod->id }}">
                                    <span class="pos-product-media">
                                        @if($prod->gambar_url)
                                            <img src="{{ $prod->gambar_url }}" alt="" class="pos-product-img" loading="lazy" width="48" height="48">
                                        @else
                                            <span class="pos-product-img pos-product-placeholder" aria-hidden="true"><i class="bi bi-box-seam"></i></span>
                                        @endif
                                        <span class="pos-stock-label {{ $prod->stok_saat_ini <= $prod->stok_minimum ? 'status-badge-critical' : '' }}">
                                            Stok {{ $prod->stok_saat_ini }} {{ $prod->satuan }}
                                        </span>
                                        <span class="pos-quantity pos-in-cart-label d-none" id="badge-prod-{{ $prod->id }}">
                                            <span class="badge-qty">0</span> di keranjang
                                        </span>
                                    </span>
                                    <span class="pos-product-label">
                                        @if($prod->kategori)
                                            <span class="pos-category">
                                                <span style="background-color: {{ $prod->kategori->warna }}" aria-hidden="true"></span>
                                                {{ $prod->kategori->nama }}
                                            </span>
                                        @endif
                                        <span class="d-block small text-muted">{{ $prod->kode_barang }}</span>
                                        <strong class="d-block">{{ $prod->nama_barang }}</strong>
                                    </span>
                                    <span class="pos-product-footer">
                                        <span class="pos-product-price">
                                            {{ formatRupiah($prod->harga_jual) }} <small class="text-muted fw-normal">/ {{ $prod->satuan }}</small>
                                        </span>
                                        <span class="pos-product-add" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
                                    </span>
                                </button>
                            </div>
                        @empty
                            <div class="col-12 py-5 text-center text-muted">
                                Belum ada barang aktif dengan stok tersedia.
                            </div>
                        @endforelse
                    </div>

                    <!-- Empty State for Filter/Search -->
                    <div id="noProductMatch" class="d-none text-center py-5 text-muted">
                        <div class="fw-semibold text-dark">Tidak ada produk yang cocok</div>
                        <p class="small text-muted mb-0">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Keranjang Belanja & Rincian Pembayaran -->
        <div class="col-lg-5 col-xxl-4">
            <div class="card-custom pos-cart" id="pos-cart" tabindex="-1">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <h2 class="h5 m-0 d-flex align-items-center gap-2">
                        Keranjang <span class="pos-quantity" id="cartCountBadge">0</span>
                    </h2>
                    <button type="button" class="btn btn-sm btn-link text-danger d-none" id="btnClearCart" title="Kosongkan seluruh keranjang">
                        <i class="bi bi-trash"></i> Kosongkan
                    </button>
                </div>

                <!-- Container Item Keranjang -->
                <div class="cart-items-scroll mb-3" id="cartItemsContainer">
                    <!-- Default Empty State -->
                    <p id="emptyCartNotice" class="py-2 mb-0 small text-muted">Belum ada produk di keranjang.</p>

                    <!-- Dynamic Cart Item List -->
                    <div id="cartItemsList" class="d-flex flex-column gap-2"></div>
                </div>

                <!-- Detail Pelanggan & Metode Pembayaran -->
                <div class="border-top pt-3">
                    <div class="mb-3">
                        <label class="form-label" for="customerName">Nama pelanggan</label>
                        <input type="text" name="nama_pelanggan" id="customerName" class="form-control form-control-sm" placeholder="Contoh: Pak Slamet / Pelanggan Umum" value="{{ old('nama_pelanggan', 'Pelanggan Umum') }}">
                    </div>

                    <div class="mb-3">
                        <fieldset>
                            <legend class="form-label">Metode pembayaran</legend>
                            <div class="pos-payment-methods">
                            <input type="radio" class="btn-check" name="metode_pembayaran" id="pay_cash" value="cash" @checked(old('metode_pembayaran', 'cash') === 'cash')>
                            <label class="btn btn-outline-success btn-sm flex-fill fw-semibold py-2" for="pay_cash">
                                Tunai
                            </label>

                            <input type="radio" class="btn-check" name="metode_pembayaran" id="pay_transfer" value="transfer" @checked(old('metode_pembayaran') === 'transfer')>
                            <label class="btn btn-outline-success btn-sm flex-fill fw-semibold py-2" for="pay_transfer">
                                Transfer
                            </label>

                            <input type="radio" class="btn-check" name="metode_pembayaran" id="pay_qris" value="qris" @checked(old('metode_pembayaran') === 'qris')>
                            <label class="btn btn-outline-success btn-sm flex-fill fw-semibold py-2" for="pay_qris">
                                QRIS
                            </label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="diskonInput">Diskon (Rp)</label>
                        <input type="number" name="diskon" id="diskonInput" class="form-control form-control-sm" value="0" min="0" step="100">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="transactionNote">Catatan transaksi</label>
                        <input type="text" name="catatan" id="transactionNote" class="form-control form-control-sm" placeholder="Opsional" value="{{ old('catatan') }}">
                    </div>

                    <!-- Ringkasan Nominal Total -->
                    <div class="pos-total-box mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Subtotal</span>
                            <span class="fw-semibold text-dark" id="displaySubtotal">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Diskon</span>
                            <span class="fw-semibold text-danger" id="displayDiskon">- Rp 0</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Total bayar</span>
                            <span class="pos-total-value" id="displayTotal">Rp 0</span>
                        </div>
                    </div>

                    <!-- Tombol Checkout -->
                    <button type="submit" id="btnSubmitTx" class="btn btn-brand w-100" disabled>
                        Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="pos-mobile-summary" id="mobileCartSummary" hidden>
    <a class="btn btn-brand w-100 justify-content-between" href="#pos-cart">
        <span id="mobileCartLabel">Lihat keranjang</span>
        <span id="mobileCartTotal"></span>
    </a>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    let cart = [];

    const posCards = document.querySelectorAll('.pos-product-card');
    const posCols = document.querySelectorAll('.product-card-col');
    const posSearchInput = document.getElementById('posSearchInput');
    const btnClearSearch = document.getElementById('btnClearSearch');
    const categoryPills = document.querySelectorAll('.category-pill');
    const visibleProductCount = document.getElementById('visibleProductCount');
    const noProductMatch = document.getElementById('noProductMatch');

    const cartItemsList = document.getElementById('cartItemsList');
    const emptyCartNotice = document.getElementById('emptyCartNotice');
    const cartCountBadge = document.getElementById('cartCountBadge');
    const btnClearCart = document.getElementById('btnClearCart');

    const diskonInput = document.getElementById('diskonInput');
    const displaySubtotal = document.getElementById('displaySubtotal');
    const displayDiskon = document.getElementById('displayDiskon');
    const displayTotal = document.getElementById('displayTotal');
    const btnSubmitTx = document.getElementById('btnSubmitTx');
    const mobileCartSummary = document.getElementById('mobileCartSummary');
    const mobileCartLabel = document.getElementById('mobileCartLabel');
    const mobileCartTotal = document.getElementById('mobileCartTotal');

    let currentCategory = 'all';

    function formatIDR(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    // ==========================================
    // 1. FILTER & PENCARIAN PRODUK
    // ==========================================
    function filterProducts() {
        const query = (posSearchInput.value || '').trim().toLowerCase();
        let visibleCount = 0;

        posCols.forEach(col => {
            const colCategory = col.getAttribute('data-category');
            const colSearch = col.getAttribute('data-search') || '';

            const matchCat = (currentCategory === 'all' || colCategory === currentCategory);
            const matchSearch = (query === '' || colSearch.includes(query));

            if (matchCat && matchSearch) {
                col.classList.remove('d-none');
                visibleCount++;
            } else {
                col.classList.add('d-none');
            }
        });

        visibleProductCount.textContent = visibleCount;
        if (visibleCount === 0) {
            noProductMatch.classList.remove('d-none');
        } else {
            noProductMatch.classList.add('d-none');
        }

        btnClearSearch.classList.toggle('d-none', query === '');
    }

    posSearchInput.addEventListener('input', filterProducts);

    btnClearSearch.addEventListener('click', function () {
        posSearchInput.value = '';
        filterProducts();
        posSearchInput.focus();
    });

    categoryPills.forEach(pill => {
        pill.addEventListener('click', function () {
            categoryPills.forEach(p => {
                const selected = p === this;
                p.classList.toggle('active', selected);
                p.setAttribute('aria-pressed', String(selected));
            });
            currentCategory = this.getAttribute('data-category');
            filterProducts();
        });
    });

    // ==========================================
    // 2. LOGIKA KERANJANG BELANJA (CART)
    // ==========================================
    function updateCardBadges() {
        posCards.forEach(card => {
            const id = parseInt(card.getAttribute('data-id'));
            const badge = document.getElementById('badge-prod-' + id);
            const cartItem = cart.find(i => i.id === id);

            if (cartItem && cartItem.qty > 0) {
                card.classList.add('in-cart');
                if (badge) {
                    badge.classList.remove('d-none');
                    badge.querySelector('.badge-qty').textContent = cartItem.qty;
                }
            } else {
                card.classList.remove('in-cart');
                if (badge) {
                    badge.classList.add('d-none');
                }
            }
        });
    }

    function renderCart() {
        const totalItemsCount = cart.reduce((sum, item) => sum + item.qty, 0);
        cartCountBadge.textContent = totalItemsCount;
        mobileCartSummary.hidden = cart.length === 0;
        mobileCartLabel.textContent = 'Lihat keranjang (' + totalItemsCount + ')';

        if (cart.length === 0) {
            emptyCartNotice.classList.remove('d-none');
            cartItemsList.replaceChildren();
            btnClearCart.classList.add('d-none');
            btnSubmitTx.disabled = true;

            displaySubtotal.innerText = formatIDR(0);
            displayDiskon.innerText = '- ' + formatIDR(0);
            displayTotal.innerText = formatIDR(0);
            updateCardBadges();
            return;
        }

        emptyCartNotice.classList.add('d-none');
        btnClearCart.classList.remove('d-none');
        btnSubmitTx.disabled = false;

        let listHtml = '';
        let subtotal = 0;

        cart.forEach((item, index) => {
            const lineTotal = item.harga * item.qty;
            subtotal += lineTotal;

            listHtml += `
                <div class="pos-cart-line">
                    <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                    <input type="hidden" name="items[${index}][jumlah]" value="${item.qty}">
                    
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="fw-semibold small" data-cart-name></div>
                            <div class="text-muted small">
                                <span data-cart-code></span> &middot; ${formatIDR(item.harga)} / <span data-cart-unit></span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-light text-danger btn-stepper btn-remove-item" data-index="${index}" aria-label="Hapus dari keranjang">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-1 pt-1 border-top">
                        <!-- Stepper Qty -->
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-quiet btn-stepper btn-minus-qty" data-index="${index}" aria-label="Kurangi jumlah">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number" class="form-control form-control-sm text-center item-qty-input px-1"
                                   aria-label="Jumlah barang"
                                   data-index="${index}" 
                                   value="${item.qty}" 
                                   min="1" 
                                   max="${item.stok}">
                            <button type="button" class="btn btn-quiet btn-stepper btn-plus-qty" data-index="${index}" aria-label="Tambah jumlah">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        
                        <!-- Subtotal -->
                        <div class="fw-bold text-dark small">
                            ${formatIDR(lineTotal)}
                        </div>
                    </div>
                </div>
            `;
        });

        cartItemsList.innerHTML = listHtml;
        Array.from(cartItemsList.children).forEach((row, index) => {
            const item = cart[index];
            row.querySelector('[data-cart-name]').textContent = item.nama;
            row.querySelector('[data-cart-code]').textContent = item.kode;
            row.querySelector('[data-cart-unit]').textContent = item.satuan;
        });

        const diskon = parseFloat(diskonInput.value) || 0;
        const total = Math.max(0, subtotal - diskon);

        displaySubtotal.innerText = formatIDR(subtotal);
        displayDiskon.innerText = '- ' + formatIDR(diskon);
        displayTotal.innerText = formatIDR(total);
        mobileCartTotal.textContent = formatIDR(total);

        updateCardBadges();

        // Bind delete item
        document.querySelectorAll('.btn-remove-item').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.getAttribute('data-index'));
                cart.splice(idx, 1);
                renderCart();
            });
        });

        // Bind stepper minus
        document.querySelectorAll('.btn-minus-qty').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.getAttribute('data-index'));
                if (cart[idx].qty > 1) {
                    cart[idx].qty--;
                } else {
                    cart.splice(idx, 1);
                }
                renderCart();
            });
        });

        // Bind stepper plus
        document.querySelectorAll('.btn-plus-qty').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.getAttribute('data-index'));
                if (cart[idx].qty < cart[idx].stok) {
                    cart[idx].qty++;
                    renderCart();
                } else {
                    alert('Stok barang hanya tersedia: ' + cart[idx].stok + ' ' + cart[idx].satuan);
                }
            });
        });

        // Bind direct qty input
        document.querySelectorAll('.item-qty-input').forEach(input => {
            input.addEventListener('change', function () {
                const idx = parseInt(this.getAttribute('data-index'));
                let val = parseInt(this.value) || 1;
                if (val > cart[idx].stok) {
                    alert('Jumlah melebihi stok yang tersedia (' + cart[idx].stok + ')');
                    val = cart[idx].stok;
                }
                if (val < 1) val = 1;
                cart[idx].qty = val;
                renderCart();
            });
        });
    }

    // ==========================================
    // 3. EVENT KLIK PADA KARTU BARANG
    // ==========================================
    posCards.forEach(card => {
        card.addEventListener('click', function (e) {
            const id = parseInt(this.getAttribute('data-id'));
            const nama = this.getAttribute('data-nama');
            const kode = this.getAttribute('data-kode');
            const harga = parseFloat(this.getAttribute('data-harga'));
            const stok = parseInt(this.getAttribute('data-stok'));
            const satuan = this.getAttribute('data-satuan');

            if (stok <= 0) {
                alert('Stok barang ' + nama + ' sedang habis.');
                return;
            }

            const existing = cart.find(i => i.id === id);
            if (existing) {
                if (existing.qty + 1 > stok) {
                    alert('Tidak dapat menambah lagi. Stok hanya tersedia ' + stok + ' ' + satuan);
                    return;
                }
                existing.qty++;
            } else {
                cart.push({ id, nama, kode, harga, stok, satuan, qty: 1 });
            }

            renderCart();
        });
    });

    // Tombol Kosongkan Keranjang
    btnClearCart.addEventListener('click', function () {
        if (cart.length > 0 && confirm('Apakah Anda yakin ingin mengosongkan keranjang belanja?')) {
            cart = [];
            renderCart();
        }
    });

    // Input Diskon
    diskonInput.addEventListener('input', function () {
        renderCart();
    });

    // Shortcut Enter pada Search Input: Jika hasil pencarian hanya 1, otomatis tambahkan ke keranjang
    posSearchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const visibleCols = Array.from(posCols).filter(c => !c.classList.contains('d-none'));
            if (visibleCols.length === 1) {
                const card = visibleCols[0].querySelector('.pos-product-card');
                if (card) {
                    card.click();
                    posSearchInput.value = '';
                    filterProducts();
                }
            }
        }
    });
});
</script>
@endpush
