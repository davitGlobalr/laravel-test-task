<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;


/**
 *
 */
class TicketTest extends TestCase
{
    use DatabaseTransactions;


    public function test_ticket_create_success(): void
    {
        Notification::fake();

        $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('tickets.store'), [
            'name'    => 'Test Customer',
            'email'   => 'customer@example.com',
            'phone'   => '+19081234567',
            'subject' => 'Test subject',
            'message' => 'Test message',
            'attachment' => $file,
        ]);

        $response->assertStatus(201);
    }

    public function test_ticket_create_validation_fails(): void
    {
        $response = $this->postJson(route('tickets.store'), [
            'name' => 'Test Customer',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone', 'subject', 'message']);
    }
}
