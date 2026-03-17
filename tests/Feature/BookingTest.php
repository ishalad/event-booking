<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_book_ticket()
    {
        $user = User::factory()->create([
            'role' => 'customer'
        ]);

        $ticket = Ticket::factory()->create([
            'quantity' => 10
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson("/api/tickets/{$ticket->id}/bookings", [
            'quantity' => 2
        ]);

        $response->assertStatus(201);
    }

    public function test_customer_cannot_book_insufficient_tickets()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $event = Event::factory()->create();
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'quantity' => 5]);

        $response = $this->actingAs($customer, 'sanctum')
                        ->postJson("/api/tickets/{$ticket->id}/bookings", [
                            'quantity' => 10
                        ]);

        $response->assertStatus(400)
                ->assertJson(['message' => 'Not enough tickets']);
    }

    public function test_customer_cannot_double_book_same_ticket()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $event = Event::factory()->create();
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'quantity' => 10]);

        // First booking
        Booking::factory()->create([
            'user_id' => $customer->id,
            'ticket_id' => $ticket->id,
            'status' => 'confirmed'
        ]);

        // Attempt second booking
        $response = $this->actingAs($customer, 'sanctum')
                        ->postJson("/api/tickets/{$ticket->id}/bookings", [
                            'quantity' => 1
                        ]);

        $response->assertStatus(400)
                ->assertJson(['message' => 'You have already booked this ticket']);
    }

    public function test_customer_can_view_own_bookings()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);
        $event = Event::factory()->create();
        $ticket = Ticket::factory()->create(['event_id' => $event->id]);

        Booking::factory()->create([
            'user_id' => $customer->id,
            'ticket_id' => $ticket->id
        ]);

        Booking::factory()->create([
            'user_id' => $otherCustomer->id,
            'ticket_id' => $ticket->id
        ]);

        $response = $this->actingAs($customer, 'sanctum')
                        ->getJson('/api/bookings');

        $response->assertStatus(200)
                ->assertJsonCount(1);
    }

    public function test_customer_can_cancel_booking()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $event = Event::factory()->create();
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'quantity' => 10]);
        $booking = Booking::factory()->create([
            'user_id' => $customer->id,
            'ticket_id' => $ticket->id,
            'quantity' => 2,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($customer, 'sanctum')
                        ->putJson("/api/bookings/{$booking->id}/cancel");

        $response->assertStatus(200)
                ->assertJson(['message' => 'Cancelled']);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled'
        ]);

        $ticket->refresh();
        $this->assertEquals(12, $ticket->quantity); // Quantity restored
    }

    public function test_customer_cannot_cancel_others_booking()
    {
        $customer1 = User::factory()->create(['role' => 'customer']);
        $customer2 = User::factory()->create(['role' => 'customer']);
        $booking = Booking::factory()->create(['user_id' => $customer2->id]);

        $response = $this->actingAs($customer1, 'sanctum')
                        ->putJson("/api/bookings/{$booking->id}/cancel");

        $response->assertStatus(404);
    }
}
