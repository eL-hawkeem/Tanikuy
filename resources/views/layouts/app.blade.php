<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Tanikuy</title>
    @include('components.interface-styles')
    <link rel="stylesheet" href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}">
    @stack('styles')
</head>
<body>
    @php
        $currentUser = auth()->user();
        $profileInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($currentUser->name, 0, 1));
        $notificationFilters = collect($notifications ?? [])->countBy('type');
        $flashLabels = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning'];
    @endphp

    <aside class="offcanvas-lg offcanvas-start sidebar-wrapper" id="appSidebar" tabindex="-1" aria-labelledby="sidebarTitle">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-brand" id="sidebarTitle">
                <span class="brand-mark" aria-hidden="true"><i class="bi bi-asterisk"></i></span>
                Tanikuy
            </a>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas"
                    data-bs-target="#appSidebar" aria-label="Tutup menu"></button>
        </div>
        <nav class="sidebar-navigation" aria-label="Menu utama">
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Penjualan</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('transactions.create') }}" class="sidebar-menu-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}">
                            <i class="bi bi-cart-plus" aria-hidden="true"></i>
                            <span>Kasir</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('transactions.index') }}" class="sidebar-menu-link {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.show') ? 'active' : '' }}">
                            <i class="bi bi-receipt" aria-hidden="true"></i>
                            <span>Riwayat Penjualan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Persediaan</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('products.index') }}" class="sidebar-menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                            <span>{{ auth()->user()->isAdmin() ? 'Kelola Barang' : 'Katalog Barang' }}</span>
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="sidebar-menu-item">
                            <a href="{{ route('categories.index') }}" class="sidebar-menu-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                <i class="bi bi-tags" aria-hidden="true"></i>
                                <span>Kategori Produk</span>
                            </a>
                        </li>
                        <li class="sidebar-menu-item">
                            <a href="{{ route('suppliers.index') }}" class="sidebar-menu-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                                <i class="bi bi-truck" aria-hidden="true"></i>
                                <span>Pemasok</span>
                            </a>
                        </li>
                    @endif
                    <li class="sidebar-menu-item">
                        <a href="{{ route('stock.index') }}" class="sidebar-menu-link {{ request()->routeIs('stock.*') ? 'active' : '' }}">
                            <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
                            <span>Pantau Stok</span>
                            @if($lowStockCount > 0)
                                <span class="sidebar-menu-badge">{{ $lowStockCount }}</span>
                            @endif
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="sidebar-menu-item">
                            <a href="{{ route('eoq.index') }}" class="sidebar-menu-link {{ request()->routeIs('eoq.*') ? 'active' : '' }}">
                                <i class="bi bi-cpu" aria-hidden="true"></i>
                                <span>Rekomendasi Pemesanan</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="sidebar-menu-section">
                    <div class="sidebar-menu-title">Laporan</div>
                    <ul class="sidebar-menu-list">
                        <li class="sidebar-menu-item">
                            <a href="{{ route('reports.sales') }}" class="sidebar-menu-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i>
                                <span>Laporan Bisnis</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-menu-section">
                    <div class="sidebar-menu-title">Administrasi</div>
                    <ul class="sidebar-menu-list">
                        <li class="sidebar-menu-item">
                            <a href="{{ route('users.index') }}" class="sidebar-menu-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="bi bi-people" aria-hidden="true"></i>
                                <span>Kelola Pengguna</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
        </nav>
        <div class="sidebar-account d-flex align-items-center gap-2">
            <span class="profile-initial flex-shrink-0" aria-hidden="true">{{ $profileInitial }}</span>
            <div class="min-w-0 flex-grow-1">
                <div class="text-truncate fw-semibold small" title="{{ $currentUser->name }}">{{ $currentUser->name }}</div>
                <div class="text-truncate small">{{ $currentUser->email }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm" type="submit" aria-label="Keluar">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </aside>

    <main class="app-main">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-quiet toolbar-button d-lg-none" data-bs-toggle="offcanvas"
                        data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu">
                    <i class="bi bi-list fs-5" aria-hidden="true"></i>
                </button>
                @unless(request()->routeIs('transactions.create'))
                    <a href="{{ route('transactions.create') }}" class="btn btn-forest d-none d-lg-inline-flex">
                        <i class="bi bi-plus-circle" aria-hidden="true"></i> Transaksi Baru
                    </a>
                @endunless
            </div>

            <time class="d-none d-lg-inline text-muted small" datetime="{{ now()->toDateString() }}">
                <i class="bi bi-calendar3 text-success me-1" aria-hidden="true"></i>
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </time>

            <div class="d-flex align-items-center gap-2">
                @unless(request()->routeIs('dashboard', 'transactions.create', 'transactions.index'))
                    <a href="{{ route('transactions.create') }}" class="btn btn-forest d-lg-none">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        Transaksi Baru
                    </a>
                @endunless

                <div class="dropdown">
                    <button class="btn btn-light toolbar-button position-relative" type="button" id="notificationBellBtn"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi">
                        <i class="bi bi-bell fs-6" aria-hidden="true"></i>
                        @if(($urgentNotificationCount ?? 0) > 0)
                            <span class="visually-hidden">{{ $urgentNotificationCount }} stok kritis</span>
                            <span aria-hidden="true" class="position-absolute top-0 end-0 mt-1 me-1 p-1 bg-danger border border-white rounded-circle"></span>
                        @elseif(($notificationCount ?? 0) > 0)
                            <span class="visually-hidden">Ada notifikasi</span>
                            <span aria-hidden="true" class="position-absolute top-0 end-0 mt-1 me-1 p-1 bg-success border border-white rounded-circle"></span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu shadow-sm" aria-labelledby="notificationBellBtn">
                        <div class="notification-header px-3 py-2 fw-semibold">
                            <i class="bi bi-bell me-1" aria-hidden="true"></i> Notifikasi
                        </div>
                        @if($notificationFilters->has('critical') || $notificationFilters->has('transaction'))
                            <div class="px-3 py-2 border-bottom d-flex flex-wrap gap-1" role="group" aria-label="Filter notifikasi">
                                <button type="button" class="btn btn-sm notif-filter-btn active" data-filter="all" aria-pressed="true">Semua</button>
                                @if($notificationFilters->has('critical'))
                                    <button type="button" class="btn btn-sm notif-filter-btn" data-filter="critical" aria-pressed="false">Stok kritis</button>
                                @endif
                                @if($notificationFilters->has('transaction'))
                                    <button type="button" class="btn btn-sm notif-filter-btn" data-filter="transaction" aria-pressed="false">Penjualan</button>
                                @endif
                            </div>
                        @endif
                        <div class="notification-list-body">
                            @forelse($notifications ?? [] as $notification)
                                <a href="{{ $notification['url'] }}" class="dropdown-item d-flex align-items-start gap-2 px-3 py-2 border-bottom notif-item"
                                   data-notification-type="{{ $notification['type'] }}">
                                    <span class="notification-icon bg-light d-inline-grid flex-shrink-0 align-items-center text-center {{ $notification['icon_color'] }}">
                                        <i class="{{ $notification['icon'] }}" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0">
                                        <strong class="d-block small fw-semibold">{{ $notification['title'] }}</strong>
                                        <span class="d-block small text-muted">{{ $notification['message'] }}</span>
                                        <span class="d-block small text-muted mt-1">{{ $notification['time'] }}</span>
                                    </span>
                                </a>
                            @empty
                                <p class="p-3 m-0 text-muted small">Belum ada notifikasi.</p>
                            @endforelse
                        </div>
                        <div class="p-2 border-top d-flex flex-wrap gap-2">
                            <a href="{{ route('stock.index') }}" class="btn btn-quiet btn-sm flex-fill">Pantau Stok</a>
                            <a href="{{ route('transactions.index') }}" class="btn btn-quiet btn-sm flex-fill">Riwayat Penjualan</a>
                        </div>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light toolbar-button px-2 dropdown-toggle" type="button" id="accountMenu"
                            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $currentUser->name }}">
                        <span class="profile-initial" aria-hidden="true">{{ $profileInitial }}</span>
                        <span class="d-none d-sm-inline text-truncate profile-name">{{ $currentUser->name }}</span>
                        <span class="badge rounded-pill d-none d-xl-inline {{ $currentUser->isAdmin() ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                            {{ $currentUser->isAdmin() ? 'Admin' : 'Kasir' }}
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="accountMenu">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold">{{ $currentUser->name }}</div>
                            <div class="small text-muted">{{ $currentUser->role_label }}</div>
                            <div class="small text-muted">{{ $currentUser->email }}</div>
                        </li>
                        @if($currentUser->isAdmin())
                            <li><a class="dropdown-item py-2" href="{{ route('users.index') }}">Kelola Pengguna</a></li>
                        @endif
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="app-content">
            @foreach($flashLabels as $key => $variant)
                @if(session()->has($key))
                    <div class="alert alert-{{ $variant }} alert-dismissible py-2" role="alert">
                        {{ session($key) }}
                        <button type="button" class="btn-close py-3" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
            @endforeach

            @yield('content')
        </div>
    </main>

    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @if(request()->routeIs('dashboard'))
        <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    @endif
    <script>
        const notificationFilterButtons = document.querySelectorAll('.notif-filter-btn');
        const notificationItems = document.querySelectorAll('.notif-item');

        notificationFilterButtons.forEach(button => {
            button.addEventListener('click', () => {
                notificationFilterButtons.forEach(filter => {
                    const selected = filter === button;
                    filter.classList.toggle('active', selected);
                    filter.setAttribute('aria-pressed', String(selected));
                });

                notificationItems.forEach(item => {
                    const visible = button.dataset.filter === 'all' || button.dataset.filter === item.dataset.notificationType;
                    item.classList.toggle('d-flex', visible);
                    item.hidden = !visible;
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
