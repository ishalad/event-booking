<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_events()
    {
        $user = User::factory()->create(['role' => 'customer']);
        Event::factory()->count(3)->create();

        $response = $this->actingAs($user, 'sanctum')
                        ->getJson('/api/events');

        $response->assertStatus(200)
                ->assertJsonStructure(['data', 'current_page', 'per_page']);
    }

    public function test_user_can_filter_events_by_search()
    {
        $user = User::factory()->create(['role' => 'customer']);
        Event::factory()->create(['title' => 'Music Festival']);
        Event::factory()->create(['title' => 'Tech Conference']);

        $response = $this->actingAs($user, 'sanctum')
                        ->getJson('/api/events?search=Music');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    public function test_user_can_filter_events_by_date()
    {
        $user = User::factory()->create(['role' => 'customer']);
        Event::factory()->create(['date' => '2026-03-20']);
        Event::factory()->create(['date' => '2026-03-21']);

        $response = $this->actingAs($user, 'sanctum')
                        ->getJson('/api/events?date=2026-03-20');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    public function test_organizer_can_create_event()
    {
        $user = User::factory()->create([
            'role' => 'organizer'
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/events', [
            'title' => 'Concert',
            'description' => 'Music event',
            'date' => now(),
            'location' => 'Ahmedabad',
        ]);

        $response->assertStatus(201);
    }

    public function test_customer_cannot_create_event()
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer, 'sanctum')
                        ->postJson('/api/events', [
                            'title' => 'Test Event',
                            'description' => 'Test Description',
                            'date' => '2026-03-20 10:00:00',
                            'location' => 'Test Location'
                        ]);

        $response->assertStatus(403);
    }

    public function test_organizer_can_update_own_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer->id]);

        $response = $this->actingAs($organizer, 'sanctum')
                        ->putJson("/api/events/{$event->id}", [
                            'title' => 'Updated Title'
                        ]);

        $response->assertStatus(200)
                ->assertJson(['title' => 'Updated Title']);
    }

    public function test_organizer_cannot_update_others_event()
    {
        $organizer1 = User::factory()->create(['role' => 'organizer']);
        $organizer2 = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer2->id]);

        $response = $this->actingAs($organizer1, 'sanctum')
                        ->putJson("/api/events/{$event->id}", [
                            'title' => 'Updated Title'
                        ]);

        $response->assertStatus(403);
    }
}
