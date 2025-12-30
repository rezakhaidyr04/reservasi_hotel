<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Standard Room',
                'description' => 'Kamar standar yang nyaman dengan tempat tidur queen size. Dilengkapi dengan AC, TV LED 32 inch, WiFi gratis, dan kamar mandi dalam dengan shower air panas. Cocok untuk tamu bisnis atau pasangan yang menginginkan kenyamanan dengan harga terjangkau.',
                'price' => 500000,
                'capacity' => 2,
                'facilities' => ['AC', 'TV', 'WiFi', 'Safe Box'],
                'is_available' => true,
            ],
            [
                'name' => 'Deluxe Room',
                'description' => 'Kamar deluxe dengan pemandangan kota yang menakjubkan. Dilengkapi dengan tempat tidur king size, AC, TV LED 43 inch, WiFi gratis, minibar, dan kamar mandi mewah dengan bathtub. Ideal untuk tamu yang menginginkan kenyamanan ekstra.',
                'price' => 850000,
                'capacity' => 2,
                'facilities' => ['AC', 'TV', 'WiFi', 'Minibar', 'Bathtub', 'Safe Box'],
                'is_available' => true,
            ],
            [
                'name' => 'Superior Room',
                'description' => 'Kamar superior dengan ruangan yang lebih luas dan fasilitas lengkap. Menawarkan tempat tidur king size premium, area duduk yang nyaman, AC, TV LED 50 inch, WiFi gratis, minibar, coffee maker, dan balkon pribadi dengan pemandangan kota.',
                'price' => 1200000,
                'capacity' => 3,
                'facilities' => ['AC', 'TV', 'WiFi', 'Minibar', 'Bathtub', 'Balkon', 'Coffee Maker', 'Safe Box'],
                'is_available' => true,
            ],
            [
                'name' => 'Executive Suite',
                'description' => 'Suite eksekutif mewah dengan ruang tamu terpisah dan kamar tidur luas. Dilengkapi dengan tempat tidur king size premium, sofa bed, jacuzzi, TV LED 55 inch di kedua ruangan, sistem audio premium, dan layanan butler 24 jam.',
                'price' => 2500000,
                'capacity' => 4,
                'facilities' => ['AC', 'TV', 'WiFi', 'Minibar', 'Bathtub', 'Balkon', 'Coffee Maker', 'Safe Box'],
                'is_available' => true,
            ],
            [
                'name' => 'Presidential Suite',
                'description' => 'Suite presidential dengan kemewahan tertinggi. Menempati seluruh lantai dengan 3 kamar tidur, ruang tamu luas, ruang makan, dapur kecil, jacuzzi outdoor, dan pemandangan panorama 360 derajat. Termasuk layanan butler pribadi dan limusin gratis.',
                'price' => 5000000,
                'capacity' => 6,
                'facilities' => ['AC', 'TV', 'WiFi', 'Minibar', 'Bathtub', 'Balkon', 'Coffee Maker', 'Safe Box'],
                'is_available' => true,
            ],
            [
                'name' => 'Family Room',
                'description' => 'Kamar keluarga yang luas dengan 2 tempat tidur queen size. Ideal untuk keluarga dengan anak-anak. Dilengkapi dengan AC, TV LED 43 inch, WiFi gratis, minibar, dan kamar mandi luas dengan bathtub dan shower terpisah.',
                'price' => 1500000,
                'capacity' => 4,
                'facilities' => ['AC', 'TV', 'WiFi', 'Minibar', 'Bathtub', 'Safe Box'],
                'is_available' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
