<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get references
        $customerUser = User::where('role', 'user')->first();
        if (!$customerUser) {
            $customerUser = User::create([
                'name' => 'Customer Test',
                'email' => 'customer@test.com',
                'password' => bcrypt('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        $foStaff = User::where('role', 'front_office')->first();
        if (!$foStaff) {
            $foStaff = User::create([
                'name' => 'Front Office',
                'email' => 'fo@hotel.com',
                'password' => bcrypt('password123'),
                'role' => 'front_office',
                'email_verified_at' => now(),
            ]);
        }

        $rooms = Room::all();
        if ($rooms->isEmpty()) {
            return;
        }

        // 2. Create some customers
        $names = ['Ahmad Yusuf', 'Siti Rahma', 'Budi Santoso', 'Dewi Lestari', 'Eko Prasetyo'];
        $customers = [];
        foreach ($names as $idx => $name) {
            $customers[] = Customer::create([
                'name' => $name,
                'identity_number' => '317101234567000' . ($idx + 1),
                'phone' => '0812345678' . $idx,
                'email' => strtolower(str_replace(' ', '', $name)) . '@gmail.com',
                'address' => 'Jl. Merdeka No. ' . ($idx + 10) . ', Jakarta',
            ]);
        }

        // 3. Create some past, current, and future Reservations (for charts)
        // Let's create reservations over the last 7 days to populate the daily chart
        $roomTypes = $rooms->unique('type')->values();
        
        for ($i = 0; $i < 15; $i++) {
            $createdDaysAgo = $i % 7; // spread over 7 days
            $createdAt = Carbon::now()->subDays($createdDaysAgo)->setTime(rand(9, 21), rand(0, 59));
            $checkIn = Carbon::now()->addDays(rand(1, 10));
            $checkOut = $checkIn->copy()->addDays(rand(1, 4));
            $room = $roomTypes->random();

            Reservation::create([
                'user_id' => $customerUser->id,
                'booking_name' => $customers[$i % count($customers)]->name,
                'room_id' => $room->id,
                'check_in_date' => $checkIn->toDateString(),
                'check_out_date' => $checkOut->toDateString(),
                'total_nights' => $checkIn->diffInDays($checkOut),
                'total_price' => $room->price * $checkIn->diffInDays($checkOut),
                'status' => $i === 0 ? 'Pending' : 'Confirmed',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        // 4. Create active and completed bookings (occupying physical rooms)
        // Let's occupy a few rooms right now to populate occupied statistics
        $singleRoom = Room::where('type', 'Kamar Single Standard')->where('status', Room::STATUS_AVAILABLE)->first();
        if ($singleRoom) {
            $singleRoom->update(['status' => Room::STATUS_OCCUPIED]);
            Booking::create([
                'booking_code' => 'BK-' . strtoupper(Str::random(8)),
                'customer_id' => $customers[0]->id,
                'room_id' => $singleRoom->id,
                'user_id' => $foStaff->id,
                'check_in_date' => Carbon::today()->toDateString(),
                'check_out_date' => Carbon::today()->addDays(2)->toDateString(),
                'check_in_at' => Carbon::now()->subHours(5),
                'total_nights' => 2,
                'total_price' => $singleRoom->price * 2,
                'include_breakfast' => true,
                'status' => Booking::STATUS_CHECKED_IN,
                'payment_status' => Booking::PAYMENT_UNPAID,
            ]);
        }

        $doubleRoom = Room::where('type', 'Kamar Double Deluxe')->where('status', Room::STATUS_AVAILABLE)->first();
        if ($doubleRoom) {
            $doubleRoom->update(['status' => Room::STATUS_OCCUPIED]);
            Booking::create([
                'booking_code' => 'BK-' . strtoupper(Str::random(8)),
                'customer_id' => $customers[1]->id,
                'room_id' => $doubleRoom->id,
                'user_id' => $foStaff->id,
                'check_in_date' => Carbon::today()->toDateString(),
                'check_out_date' => Carbon::today()->addDays(3)->toDateString(),
                'check_in_at' => Carbon::now()->subHours(2),
                'total_nights' => 3,
                'total_price' => $doubleRoom->price * 3,
                'include_breakfast' => false,
                'status' => Booking::STATUS_CHECKED_IN,
                'payment_status' => Booking::PAYMENT_UNPAID,
            ]);
        }

        // Create a completed booking in this month (for revenue statistics)
        $suiteRoom = Room::where('type', 'Suite Keluarga')->first();
        if ($suiteRoom) {
            Booking::create([
                'booking_code' => 'BK-' . strtoupper(Str::random(8)),
                'customer_id' => $customers[2]->id,
                'room_id' => $suiteRoom->id,
                'user_id' => $foStaff->id,
                'check_in_date' => Carbon::now()->subDays(5)->toDateString(),
                'check_out_date' => Carbon::now()->subDays(2)->toDateString(),
                'check_in_at' => Carbon::now()->subDays(5)->subHours(4),
                'check_out_at' => Carbon::now()->subDays(2)->subHours(2),
                'total_nights' => 3,
                'total_price' => $suiteRoom->price * 3,
                'include_breakfast' => true,
                'status' => Booking::STATUS_CHECKED_OUT,
                'payment_status' => Booking::PAYMENT_PAID,
                'total_charges' => 0,
            ]);
        }
    }
}
