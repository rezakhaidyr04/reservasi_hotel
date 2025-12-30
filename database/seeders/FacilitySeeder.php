<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Kolam Renang Infinity',
                'description' => 'Nikmati kolam renang infinity outdoor dengan pemandangan kota yang menakjubkan. Tersedia area kolam dewasa dan anak-anak dengan pengawasan lifeguard profesional. Buka setiap hari dari pukul 06:00 hingga 21:00.',
                'icon' => 'swimming-pool',
                'is_active' => true,
            ],
            [
                'name' => 'Restoran & Bar',
                'description' => 'Restoran fine dining dengan masakan Indonesia dan internasional oleh chef berpengalaman. Sky bar di rooftop dengan koleksi wine dan cocktail premium. Tersedia juga in-room dining 24 jam.',
                'icon' => 'utensils',
                'is_active' => true,
            ],
            [
                'name' => 'Spa & Wellness',
                'description' => 'Manjakan diri Anda dengan berbagai perawatan spa tradisional dan modern. Tersedia massage, facial, body treatment, dan sauna. Tim terapis berpengalaman siap memberikan pelayanan terbaik.',
                'icon' => 'spa',
                'is_active' => true,
            ],
            [
                'name' => 'Fitness Center',
                'description' => 'Gym modern dengan peralatan Technogym terlengkap. Tersedia personal trainer, kelas yoga, pilates, dan aerobik. Buka 24 jam untuk tamu hotel dengan akses kartu kamar.',
                'icon' => 'dumbbell',
                'is_active' => true,
            ],
            [
                'name' => 'Business Center',
                'description' => 'Ruang kerja profesional dengan komputer, printer, dan koneksi internet super cepat. Tersedia ruang meeting berbagai kapasitas dengan peralatan presentasi lengkap dan layanan sekretaris.',
                'icon' => 'briefcase',
                'is_active' => true,
            ],
            [
                'name' => 'Ballroom & Meeting Room',
                'description' => 'Ballroom mewah berkapasitas hingga 500 orang untuk acara pernikahan, gala dinner, atau konferensi. Tersedia juga berbagai ukuran meeting room untuk kebutuhan bisnis.',
                'icon' => 'building',
                'is_active' => true,
            ],
            [
                'name' => 'Concierge 24 Jam',
                'description' => 'Tim concierge profesional siap membantu Anda 24 jam. Reservasi restoran, tiket pertunjukan, tur kota, hingga kebutuhan khusus lainnya akan kami tangani dengan senang hati.',
                'icon' => 'concierge-bell',
                'is_active' => true,
            ],
            [
                'name' => 'Valet Parking',
                'description' => 'Layanan valet parking dengan area parkir basement yang aman dan luas. Tersedia juga charging station untuk kendaraan listrik dan layanan cuci mobil.',
                'icon' => 'car',
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}
