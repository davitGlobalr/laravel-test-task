<?php

namespace Tests\Feature\Api;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;


/**
 *
 */
class TicketStatisticsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_ticket_statistics(): void
    {
        $customer = Customer::factory()->create();

        Ticket::factory()->create(['customer_id' => $customer->id, 'created_at' => now()]);
        Ticket::factory()->create(['customer_id' => $customer->id, 'created_at' => now()->subDays(2)]);

        $response = $this->getJson(route('tickets.statistics'));

        $response->assertStatus(200);
        $this->assertGreaterThanOrEqual(1, $response->json('day'));
        $this->assertGreaterThanOrEqual(2, $response->json('week'));
        $this->assertGreaterThanOrEqual(2, $response->json('month'));
    }
}
