<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardSalesTrendTest extends TestCase
{
    use DatabaseTransactions;

    public function test_sales_trend_groups_completed_sales_by_selected_period(): void
    {
        $this->travelTo(Carbon::parse('2034-12-14 12:00:00'));
        $this->actingAs(User::factory()->create());

        foreach ([
            ['2034-11-30 23:59:59', 500],
            ['2034-12-09 23:59:59', 100],
            ['2034-12-14 00:10:00', 150],
            ['2034-12-14 00:45:00', 250],
            ['2034-12-14 11:59:59', 300],
            ['2034-12-14 11:30:00', 1000, 'cancelled'],
        ] as $index => $sale) {
            Transaction::create([
                'nomor_transaksi' => 'INV-TREND-TEST-'.$index,
                'tanggal' => $sale[0],
                'total' => $sale[1],
                'status' => $sale[2] ?? 'completed',
            ]);
        }

        $day = $this->get(route('dashboard', ['period' => 'day']))->assertOk()->viewData('chart');
        $this->assertCount(24, $day['sales']);
        $this->assertSame(400.0, $day['sales'][0]);
        $this->assertSame(0.0, $day['sales'][1]);
        $this->assertSame(300.0, $day['sales'][11]);
        $this->assertSame(700.0, array_sum($day['sales']));

        $week = $this->get(route('dashboard'))->assertOk()->viewData('chart');
        $this->assertSame([0.0, 100.0, 0.0, 0.0, 0.0, 0.0, 700.0], $week['sales']);

        $month = $this->get(route('dashboard', ['period' => 'month']))->assertOk()->viewData('chart');
        $this->assertCount(31, $month['sales']);
        $this->assertSame(800.0, array_sum($month['sales']));

        $year = $this->get(route('dashboard', ['period' => 'year']))->assertOk()->viewData('chart');
        $this->assertCount(12, $year['sales']);
        $this->assertSame(500.0, $year['sales'][10]);
        $this->assertSame(800.0, $year['sales'][11]);

        $custom = $this->get(route('dashboard', [
            'period' => 'custom',
            'start_date' => '2034-11-30',
            'end_date' => '2034-12-09',
        ]))->assertOk()->viewData('chart');
        $this->assertCount(10, $custom['sales']);
        $this->assertSame(500.0, $custom['sales'][0]);
        $this->assertSame(100.0, $custom['sales'][9]);
        $this->assertSame(600.0, array_sum($custom['sales']));
    }

    public function test_custom_dates_are_required_and_must_be_in_order(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard', ['period' => 'custom']))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors(['start_date', 'end_date']);

        $this->get(route('dashboard', [
            'period' => 'custom',
            'start_date' => '2034-12-14',
            'end_date' => '2034-12-09',
        ]))->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('end_date');
    }
}
