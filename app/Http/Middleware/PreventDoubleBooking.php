<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Booking;
use Symfony\Component\HttpFoundation\Response;

class PreventDoubleBooking
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ticketId = $request->route('id'); // from /tickets/{id}/bookings

        $exists = Booking::where('user_id', auth()->id())
            ->where('ticket_id', $ticketId)
            ->where('status', 'confirmed')
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'You have already booked this ticket'
            ], 400);
        }

        return $next($request);
    }
}
