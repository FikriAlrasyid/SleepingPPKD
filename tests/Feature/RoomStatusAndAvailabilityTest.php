<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomStatusAndAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed database selectively without ReservationSeeder to keep initial state clean
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\RoomSeeder::class);
        $this->seed(\Database\Seeders\ChargeSettingSeeder::class);
    }

    /**
     * Test that the /staff/room-status page aggregates rooms by type correctly.
     */
    public function test_room_status_aggregates_by_type_without_duplicates(): void
    {
        $foStaff = User::where('role', 'front_office')->first();
        $this->assertNotNull($foStaff);

        // Fetch Room Status page as FO staff
        $response = $this->actingAs($foStaff)->get(route('staff.room-status.index'));
        $response->assertStatus(200);

        // We expect only 4 unique room types to be listed (from the RoomSeeder)
        $roomsData = $response->viewData('rooms');
        $this->assertCount(4, $roomsData);

        // Verify total quantity for a type is 25, not 1
        $standardRoom = $roomsData->firstWhere('type', 'Kamar Single Standard');
        $this->assertEquals(25, $standardRoom->quantity);
    }

    /**
     * Test that room availability checks count overlapping direct walk-in bookings.
     */
    public function test_availability_api_counts_overlapping_walk_in_bookings(): void
    {
        $room = Room::where('type', 'Kamar Single Standard')->first();
        $this->assertNotNull($room);

        $checkInStr = Carbon::today()->addDays(2)->toDateString();
        $checkOutStr = Carbon::today()->addDays(5)->toDateString();

        // 1. Initial availability check via API (expect all 25 units available)
        $response = $this->get("/api/rooms/{$room->id}/availability?check_in_date={$checkInStr}&check_out_date={$checkOutStr}");
        $response->assertStatus(200);
        $response->assertJsonPath('available_units', 25);

        // 2. Create a customer
        $customer = Customer::create([
            'name' => 'John Walkin',
            'phone' => '08123456789',
        ]);

        // 3. Create a direct overlapping Booking (walk-in guest checked_in)
        $bookingRoom = Room::where('type', 'Kamar Single Standard')->orderBy('id', 'desc')->first();
        Booking::create([
            'booking_code' => 'BK-TEST1234',
            'customer_id' => $customer->id,
            'room_id' => $bookingRoom->id,
            'user_id' => User::first()->id,
            'check_in_date' => $checkInStr,
            'check_out_date' => $checkOutStr,
            'check_in_at' => now(),
            'total_nights' => 3,
            'total_price' => $bookingRoom->price * 3,
            'status' => Booking::STATUS_CHECKED_IN,
        ]);

        // 4. Check availability again: expect 24 units now
        $response = $this->get("/api/rooms/{$room->id}/availability?check_in_date={$checkInStr}&check_out_date={$checkOutStr}");
        $response->assertStatus(200);
        $response->assertJsonPath('available_units', 24);
    }

    /**
     * Test that ReservationController blocks booking if total overlapping reservations + bookings equals capacity.
     */
    public function test_reservation_controller_blocks_booking_when_fully_booked(): void
    {
        // For a room type (e.g. Kamar Single Standard, capacity 25), make 25 conflicting bookings/reservations
        $room = Room::where('type', 'Kamar Single Standard')->first();
        $roomIds = Room::where('type', 'Kamar Single Standard')->pluck('id');
        $customer = Customer::create(['name' => 'Guest']);
        
        $checkInStr = Carbon::today()->addDays(2)->toDateString();
        $checkOutStr = Carbon::today()->addDays(5)->toDateString();

        // Let's create 15 active bookings and 10 active reservations (total 25)
        for ($i = 0; $i < 15; $i++) {
            Booking::create([
                'booking_code' => "BK-CONFLICT-{$i}",
                'customer_id' => $customer->id,
                'room_id' => $roomIds[$i],
                'user_id' => User::first()->id,
                'check_in_date' => $checkInStr,
                'check_out_date' => $checkOutStr,
                'check_in_at' => now(),
                'total_nights' => 3,
                'total_price' => $room->price * 3,
                'status' => Booking::STATUS_CHECKED_IN,
            ]);
        }

        for ($i = 15; $i < 25; $i++) {
            Reservation::create([
                'user_id' => User::first()->id,
                'booking_name' => 'Online Guest',
                'room_id' => $room->id,
                'check_in_date' => $checkInStr,
                'check_out_date' => $checkOutStr,
                'total_nights' => 3,
                'total_price' => $room->price * 3,
                'status' => Reservation::STATUS_CONFIRMED,
            ]);
        }

        // Try to submit another reservation online: should be blocked and redirect back with error
        $customerUser = User::where('role', 'user')->first();
        $response = $this->actingAs($customerUser)
            ->from(route('rooms.show', $room->id))
            ->post(route('reservations.store', $room->id), [
                'booking_name' => 'Lover of Hotels',
                'check_in_date' => $checkInStr,
                'check_out_date' => $checkOutStr,
            ]);

        $response->assertRedirect(route('rooms.show', $room->id));
        $response->assertSessionHas('error', 'Maaf, kamar tidak tersedia untuk tanggal yang Anda pilih.');
    }
}
