<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
     public function store(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request, $id) {

            $ticket = Ticket::lockForUpdate()->findOrFail($id);

            if ($ticket->quantity < $request->quantity) {
                return response()->json(['message' => 'Not enough tickets'], 400);
            }

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'ticket_id' => $id,
                'quantity' => $request->quantity,
                'status' => 'pending',
            ]);

            $ticket->decrement('quantity', $request->quantity);

            return response()->json($booking, 201);
        });
    }

    public function index()
    {
        return response()->json(
            Booking::with('ticket.event')
                ->where('user_id', auth()->id())
                ->get()
        );
    }

    public function cancel($id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

        $booking->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Cancelled']);
    }
}
