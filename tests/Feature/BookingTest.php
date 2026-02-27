<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Event;

class BookingTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */

    use RefreshDatabase;

    public function test_customer_can_book_ticket()
    {

        // create customer
        $user = User::factory()
            ->create(['role'=>'customer']);

        // create event
        $event = Event::factory()->create();

        // create ticket linked to event
        $ticket = Ticket::factory()->create([
            'event_id' => $event->id
        ]);

        // login token
        $token =
            $user->createToken('api')
                 ->plainTextToken;

        // call API
        $response =
            $this->withHeader(
                'Authorization',
                "Bearer $token"
            )->postJson(
                "/api/tickets/$ticket->id/bookings",
                [
                    'quantity'=>2
                ]
            );

        $response->assertStatus(201);
    }

    public function test_booking_fails_for_invalid_ticket()
    {
        $user = User::factory()->create([
            'role' => 'customer'
        ]);

        $token =
            $user->createToken('api')
                ->plainTextToken;

        $response =
            $this->withHeader(
                'Authorization',
                "Bearer $token"
            )->postJson(
                '/api/tickets/999/bookings'
            );

        $response->assertStatus(404);
    }
}
