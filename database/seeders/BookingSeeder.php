<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Booking;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $tickets = Ticket::all();

        foreach ($customers as $customer) {
            Booking::factory()->count(2)->create([
                'user_id' => $customer->id,
                'ticket_id' => $tickets->random()->id,
            ]);
        }
    }
}
