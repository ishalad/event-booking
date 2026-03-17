<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\TicketController;
use App\Http\Controllers\API\BookingController;
use App\Http\Controllers\API\PaymentController;


Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    Route::get('/me', function () {
        return response()->json(auth()->user());
    });

    /*
    |--------------------------------------------------------------------------
    | Events (Public + Organizer)
    |--------------------------------------------------------------------------
    */

    Route::get('/events', [EventController::class, 'index']); // public
    Route::get('/events/{id}', [EventController::class, 'show']); // public

    Route::middleware('role:organizer')->group(function () {
        Route::post('/events', [EventController::class, 'store']);
        Route::put('/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);

        // Tickets
        Route::post('/events/{event_id}/tickets', [TicketController::class, 'store']);
        Route::put('/tickets/{id}', [TicketController::class, 'update']);
        Route::delete('/tickets/{id}', [TicketController::class, 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | Bookings (Customer)
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:customer')->group(function () {
        Route::post('/tickets/{id}/bookings', [BookingController::class, 'store'])->middleware('no.double.booking');
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::put('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
    });

    /*
    |--------------------------------------------------------------------------
    | Payments
    |--------------------------------------------------------------------------
    */

    Route::post('/bookings/{id}/payment', [PaymentController::class, 'store']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);
});
