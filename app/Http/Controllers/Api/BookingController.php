<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Ticket;

class BookingController extends Controller
{
    public function index()
    {
        return Booking::where(
            'user_id',auth()->id()
        )->with('ticket.event')->get();
    }

    public function store($id, Request $request)
    {
        // FIRST check ticket
        $ticket = Ticket::findOrFail($id);

        // THEN validate request
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'ticket_id' => $ticket->id,
            'quantity' => $request->quantity,
            'status' => 'pending'
        ]);

        return response()->json($booking, 201);
    }

    public function cancel($id)
    {
        $booking=Booking::findOrFail($id);
        $booking->update(['status'=>'cancelled']);
        return $booking;
    }
}
