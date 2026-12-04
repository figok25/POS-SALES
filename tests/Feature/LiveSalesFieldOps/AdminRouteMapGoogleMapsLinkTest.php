<?php

namespace Tests\Feature\LiveSalesFieldOps;

use App\Models\SalesVisitPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\SetsUpSalesFixtures;
use Tests\TestCase;

/**
 * Admin > Sales > Rute Toko per Sales: popup penanda toko di peta memuat
 * link "Buka di Google Maps" ke koordinat toko tersebut.
 */
class AdminRouteMapGoogleMapsLinkTest extends TestCase
{
    use RefreshDatabase;
    use SetsUpSalesFixtures;

    public function test_marker_popup_data_contains_google_maps_link_for_customer_coordinates(): void
    {
        $admin = $this->makeAdminUser();
        [, $sales] = $this->makeSalesUser();
        $customer = $this->makeCustomer($sales->id);
        $customer->update(['latitude' => -8.0954321, 'longitude' => 112.1609876]);

        $anchor = Carbon::parse('2026-10-05');
        SalesVisitPlan::create(['sales_id' => $sales->id, 'day_of_week' => $anchor->dayOfWeekIso, 'customer_id' => $customer->id, 'sequence' => 1]);

        $response = $this->actingAs($admin)->get(route('admin.sales.route-map.index', [
            'sales_id' => $sales->id,
            'date' => $anchor->toDateString(),
        ]));

        $response->assertOk();
        // @json meng-escape "/" menjadi "\/".
        $response->assertSee('https:\/\/www.google.com\/maps?q=-8.0954321,112.1609876', false);
        $response->assertSee('Buka di Google Maps');
    }
}
