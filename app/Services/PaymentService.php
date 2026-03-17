<?php

namespace App\Services;

use App\Models\Booking;

class PaymentService
{
    public function process(Booking $booking): string
    {
        // Validate booking amount
        $amount = $booking->ticket->price * $booking->quantity;

        if ($amount <= 0) {
            return 'failed';
        }

        // Simulate payment processing with realistic success rate
        // Higher amounts have slightly lower success rate
        $successRate = $amount > 100 ? 0.85 : 0.95;

        return rand(0, 100) / 100 <= $successRate ? 'success' : 'failed';
    }

    public function calculateAmount(Booking $booking): float
    {
        return $booking->ticket->price * $booking->quantity;
    }
}