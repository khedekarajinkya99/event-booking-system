<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Booking;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'booking_id' => Booking::factory(),
            'amount' => fake()->numberBetween(500,3000),
            'status' => fake()->randomElement([
                'success',
                'failed',
                'refunded'
            ]),
        ];
    }
}
