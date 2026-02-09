<?php

namespace Database\Factories;

use App\Enums\TicketStatus;
use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $status = fake()->randomElement(TicketStatus::cases());

        return [
            'customer_id' => Customer::factory(),
            'subject' => fake()->sentence(5),
            'message' => fake()->paragraph(2),
            'status' => $status->value,
            'created_at' => fake()->dateTimeBetween('-1 month')->format('Y-m-d H:i:s'),
            'answered_at' => $status === TicketStatus::PROCESSED
                ? fake()->dateTimeBetween('-1 month')
                : null,
        ];
    }
}
