<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Ticket;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customers = User::where('role','customer')->get();

        $tickets = Ticket::all();

        Booking::factory()
            ->count(20)
            ->make()
            ->each(function($booking)
            use($customers,$tickets){

                $booking->user_id =
                    $customers->random()->id;

                $booking->ticket_id =
                    $tickets->random()->id;

                $booking->save();
            });
    }
}
