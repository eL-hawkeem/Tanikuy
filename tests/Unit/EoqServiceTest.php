<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\EoqService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EoqServiceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_eoq_formula_calculation_is_mathematically_accurate(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::first();
        $this->assertNotNull($product);

        $eoqService = app(EoqService::class);
        $result = $eoqService->calculate($product);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('eoq_qty', $result);
        $this->assertArrayHasKey('annual_demand', $result);
        $this->assertArrayHasKey('order_frequency', $result);
        $this->assertArrayHasKey('total_optimal_cost', $result);

        $this->assertGreaterThan(0, $result['eoq_qty']);
        $this->assertGreaterThan(0, $result['annual_demand']);
    }

    public function test_eoq_distinguishes_missing_limited_and_sufficient_sales_history(): void
    {
        $category = Category::create(['nama' => 'Kategori Uji EOQ', 'slug' => 'uji-riwayat-eoq']);
        $product = Product::create([
            'kode_barang' => 'TK-EOQ-TEST',
            'nama_barang' => 'Produk Uji EOQ',
            'kategori_id' => $category->id,
            'stok_minimum' => 5,
            'biaya_pemesanan' => 10000,
            'biaya_penyimpanan' => 1000,
        ]);
        $service = app(EoqService::class);

        $result = $service->calculate($product);
        $this->assertFalse($result['has_sales_history']);
        $this->assertSame(60.0, $result['annual_demand']);

        $firstSaleDate = now()->subMonthsNoOverflow(4)->startOfDay();
        foreach ([$firstSaleDate, $firstSaleDate->copy()->addMonthsNoOverflow(3)] as $index => $date) {
            $sale = Transaction::create(['nomor_transaksi' => 'INV-EOQ-TEST-'.$index, 'tanggal' => $date]);
            $sale->details()->create([
                'product_id' => $product->id,
                'jumlah' => 2,
                'harga_satuan' => 10000,
                'subtotal' => 20000,
            ]);

            $result = $service->calculate($product);
            $this->assertTrue($result['has_sales_history']);
            $this->assertSame($index === 0, $result['limited_sales_history']);
        }
    }
}
