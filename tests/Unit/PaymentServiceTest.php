<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Ticket;
use App\Services\PaymentService;
use PHPUnit\Framework\TestCase;

class PaymentServiceTest extends TestCase
{
    public function test_payment_service_returns_valid_status()
    {
        $service = new PaymentService();

        $ticket = Ticket::factory()->make(['price' => 50]);
        $booking = Booking::factory()->make([
            'quantity' => 2
        ]);
        $booking->ticket = $ticket;

        $result = $service->process($booking);

        $this->assertContains($result, ['success', 'failed']);
    }

    public function test_calculate_amount_returns_correct_total()
    {
        $service = new PaymentService();

        $ticket = Ticket::factory()->make(['price' => 25.50]);
        $booking = Booking::factory()->make(['quantity' => 3]);
        $booking->ticket = $ticket;

        $amount = $service->calculateAmount($booking);

        $this->assertEquals(76.50, $amount);
    }

    public function test_payment_fails_for_zero_amount()
    {
        $service = new PaymentService();

        $ticket = Ticket::factory()->make(['price' => 0]);
        $booking = Booking::factory()->make(['quantity' => 1]);
        $booking->ticket = $ticket;

        $result = $service->process($booking);

        $this->assertEquals('failed', $result);
    }

    public function test_payment_success_rate_based_on_amount()
    {
        $service = new PaymentService();

        // Test high amount (lower success rate)
        $ticket = Ticket::factory()->make(['price' => 200]);
        $booking = Booking::factory()->make(['quantity' => 1]);
        $booking->ticket = $ticket;

        // Run multiple times to check success rate is lower for high amounts
        $successCount = 0;
        for ($i = 0; $i < 100; $i++) {
            if ($service->process($booking) === 'success') {
                $successCount++;
            }
        }

        // Should be around 85% success rate for high amounts
        $this->assertGreaterThan(70, $successCount);
        $this->assertLessThan(95, $successCount);
    }
}
