<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // Definisi tipe kamar (template). Tiap tipe akan dibuat menjadi
        // beberapa unit kamar fisik dengan room_number unik.
        $types = [
            [
                'type'          => 'Kamar Single Standard',
                'price'         => 350000.00,
                'description'   => 'Kamar nyaman untuk satu orang dengan fasilitas standar. Cocok untuk pelancong solo.',
                'image'         => 'https://placehold.co/640x480/007bff/FFFFFF/png?text=Single+Standard',
                'has_breakfast' => false,
                'facilities'    => 'AC, TV, WiFi, Kamar mandi dalam',
                'count'         => 25,
                'floor'         => 1,
            ],
            [
                'type'          => 'Kamar Double Deluxe',
                'price'         => 650000.00,
                'description'   => 'Kamar luas dengan tempat tidur double atau twin, pemandangan kota, dan fasilitas mewah.',
                'image'         => 'https://placehold.co/640x480/28a745/FFFFFF/png?text=Double+Deluxe',
                'has_breakfast' => true,
                'facilities'    => 'AC, Smart TV, WiFi, Mini bar, Kamar mandi dalam, Pemandangan kota',
                'count'         => 25,
                'floor'         => 2,
            ],
            [
                'type'          => 'Suite Keluarga',
                'price'         => 1200000.00,
                'description'   => 'Suite dengan dua kamar tidur, ruang tamu terpisah, cocok untuk keluarga yang berlibur.',
                'image'         => 'https://placehold.co/640x480/ffc107/000000/png?text=Suite+Keluarga',
                'has_breakfast' => true,
                'facilities'    => 'AC, 2 Smart TV, WiFi, Mini bar, Ruang tamu, Dapur kecil, 2 Kamar mandi',
                'count'         => 25,
                'floor'         => 3,
            ],
            [
                'type'          => 'Kamar Ekonomi Twin',
                'price'         => 280000.00,
                'description'   => 'Pilihan hemat dengan dua tempat tidur single, fasilitas dasar, bersih dan nyaman.',
                'image'         => 'https://placehold.co/640x480/6c757d/FFFFFF/png?text=Ekonomi+Twin',
                'has_breakfast' => false,
                'facilities'    => 'AC, TV, WiFi, Kamar mandi dalam',
                'count'         => 25,
                'floor'         => 4,
            ],
        ];

        $floorCounters = [];

        foreach ($types as $typeIndex => $tpl) {
            for ($i = 1; $i <= $tpl['count']; $i++) {
                $floor = $tpl['floor'];
                $floorCounters[$floor] = ($floorCounters[$floor] ?? 0) + 1;
                $roomNumber = ($floor * 100) + $floorCounters[$floor]; // mis. 101, 102, 201...

                Room::updateOrCreate(
                    ['room_number' => (string) $roomNumber],
                    [
                        'floor'         => (string) $floor,
                        'type'          => $tpl['type'],
                        'price'         => $tpl['price'],
                        'description'   => $tpl['description'],
                        'image'         => $tpl['image'],
                        'quantity'      => 1,
                        'status'        => Room::STATUS_AVAILABLE,
                        'has_breakfast' => $tpl['has_breakfast'],
                        'facilities'    => $tpl['facilities'],
                    ]
                );
            }
        }
    }
}
