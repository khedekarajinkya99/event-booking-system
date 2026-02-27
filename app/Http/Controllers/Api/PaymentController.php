<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Notifications\BookingConfirmed;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function pay($id)
    {
        $booking = Booking::findOrFail($id);

        // Process mock payment
        $status = $this->paymentService
                       ->process($booking);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => 100,
            'status' => $status
        ]);

        /*
        |--------------------------------------------------------------------------
        | CONFIRM BOOKING + SEND NOTIFICATION
        |--------------------------------------------------------------------------
        */

        if ($status === 'success') {

            // confirm booking
            $booking->update([
                'status' => 'confirmed'
            ]);

            // SEND NOTIFICATION HERE
            $booking->user
                ->notify(new BookingConfirmed($booking));
        }

        return response()->json($payment, 201);
    }

    public function show($id)
    {
        return Payment::findOrFail($id);
    }
}
