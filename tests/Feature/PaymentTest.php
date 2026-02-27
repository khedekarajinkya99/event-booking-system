<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Booking;

class PaymentTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */

    use RefreshDatabase;

    public function test_payment_can_be_processed()
    {
        $user =
         User::factory()
         ->create();

        $booking =
         Booking::factory()
         ->create([
           'user_id'=>$user->id
         ]);

        $token =
         $user->createToken('api')
              ->plainTextToken;

        $response =
        $this->withHeader(
            'Authorization',
            "Bearer $token"
        )->postJson(
          "/api/bookings/$booking->id/payment"
        );

        $response->assertStatus(201);
    }
}
