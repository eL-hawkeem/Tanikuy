<?php

namespace App\Http\Controllers;

use App\Enums\SalesTrendPeriod;
use App\Http\Requests\DashboardRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Services\SalesTrendService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        protected SalesTrendService $salesTrendService
    ) {}

    public function index(DashboardRequest $request)
    {
        // 1. KPI Stats
        $totalProducts = Product::where('status', 'active')->count();
        $totalCategories = Category::where('is_active', true)->count();
        $totalSuppliers = Supplier::where('status', 'active')->count();
        
        $todayRevenue = Transaction::where('status', 'completed')
            ->whereDate('tanggal', today())
            ->sum('total');

        $monthRevenue = Transaction::where('status', 'completed')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('total');

        $totalTransactionsMonth = Transaction::where('status', 'completed')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->count();

        // 2. Alert Produk Stok Kritis
        $criticalStock = Product::where('status', 'active')
            ->whereColumn('stok_saat_ini', '<=', 'stok_minimum');
        $criticalProductCount = (clone $criticalStock)->count();
        $criticalProducts = $criticalStock->with(['kategori', 'supplier'])
            ->orderBy('stok_saat_ini', 'asc')
            ->limit(6)
            ->get();

        // 3. Transaksi Terbaru
        $recentTransactions = Transaction::with('details.product')
            ->latest('tanggal')
            ->limit(6)
            ->get();

        $chartPeriod = $request->enum('period', SalesTrendPeriod::class, SalesTrendPeriod::Week);
        $chart = $this->salesTrendService->summarize(
            $chartPeriod,
            $request->validated('start_date'),
            $request->validated('end_date'),
        );

        // 5. Produk Terlaris (Top 5)
        $topProducts = TransactionDetail::query()
            ->join('products', 'products.id', '=', 'transaction_details.product_id')
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('transactions.status', 'completed')
            ->select(
                'products.nama_barang',
                'products.satuan',
                DB::raw('SUM(transaction_details.jumlah) as total_qty'),
                DB::raw('SUM(transaction_details.subtotal) as total_omset')
            )
            ->groupBy('products.id', 'products.nama_barang', 'products.satuan')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'todayRevenue',
            'monthRevenue',
            'totalTransactionsMonth',
            'criticalProductCount',
            'criticalProducts',
            'recentTransactions',
            'chart',
            'chartPeriod',
            'topProducts'
        ));
    }
}
