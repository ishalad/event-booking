<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use App\Notifications\BookingConfirmed;

class PaymentController extends Controller
{
     public function store($id, PaymentService $paymentService)
    {
        $booking = Booking::findOrFail($id);

        $status = $paymentService->process($booking);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $paymentService->calculateAmount($booking),
            'status' => $status,
        ]);

        if ($status === 'success') {
            $booking->update(['status' => 'confirmed']);
            $booking->user->notify(new BookingConfirmed($booking));
        }

        return response()->json($payment);
    }

    public function show($id)
    {
        return response()->json(Payment::findOrFail($id));
    }
}
