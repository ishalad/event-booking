<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    public function test_payment_process()
    {
        $user = \App\Models\User::factory()->create();

        $booking = \App\Models\Booking::factory()->create([
            'user_id' => $user->id
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson("/api/bookings/{$booking->id}/payment");

        $response->assertStatus(200);
    }
}
