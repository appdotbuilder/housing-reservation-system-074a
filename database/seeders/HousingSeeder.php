<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Agen;
use App\Models\Klien;
use App\Models\Perum;
use App\Models\BlokPerum;
use App\Models\UnitPerum;
use App\Models\Reservasi;
use App\Models\Booking;

class HousingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admins
        Admin::create([
            'nama_admin' => 'Super Admin',
            'username' => 'admin',
            'password' => bcrypt('password'),
            'no_hp' => '081234567890',
            'email' => 'admin@housespace.com',
            'alamat' => 'Jakarta, Indonesia',
            'foto_admin' => null,
        ]);

        // Create Agents
        $agents = [
            [
                'nama_agen' => 'Sarah Johnson',
                'username' => 'sarah.j',
                'password' => bcrypt('password'),
                'no_hp' => '081234567891',
                'email' => 'sarah@housespace.com',
                'alamat' => 'Jakarta Selatan, Indonesia',
            ],
            [
                'nama_agen' => 'Michael Chen',
                'username' => 'michael.c',
                'password' => bcrypt('password'),
                'no_hp' => '081234567892',
                'email' => 'michael@housespace.com',
                'alamat' => 'Jakarta Barat, Indonesia',
            ],
            [
                'nama_agen' => 'Diana Putri',
                'username' => 'diana.p',
                'password' => bcrypt('password'),
                'no_hp' => '081234567893',
                'email' => 'diana@housespace.com',
                'alamat' => 'Jakarta Timur, Indonesia',
            ],
            [
                'nama_agen' => 'Robert Williams',
                'username' => 'robert.w',
                'password' => bcrypt('password'),
                'no_hp' => '081234567894',
                'email' => 'robert@housespace.com',
                'alamat' => 'Jakarta Utara, Indonesia',
            ],
        ];

        foreach ($agents as $agent) {
            Agen::create($agent);
        }

        // Create Clients
        $clients = [
            [
                'nama_klien' => 'John Doe',
                'username' => 'john.doe',
                'password' => bcrypt('password'),
                'no_hp' => '081234567895',
                'email' => 'john.doe@gmail.com',
                'alamat' => 'Tangerang, Indonesia',
            ],
            [
                'nama_klien' => 'Jane Smith',
                'username' => 'jane.smith',
                'password' => bcrypt('password'),
                'no_hp' => '081234567896',
                'email' => 'jane.smith@gmail.com',
                'alamat' => 'Bekasi, Indonesia',
            ],
        ];

        foreach ($clients as $client) {
            Klien::create($client);
        }

        // Create Blocks
        $blocks = ['Block A', 'Block B', 'Block C', 'Block D', 'Block E'];
        foreach ($blocks as $blockName) {
            BlokPerum::create(['nama_blok' => $blockName]);
        }

        // Create Housing Complexes
        $perums = [
            [
                'nama_perum' => 'Green Valley Residence',
                'legalitas' => 'SHM & IMB Ready',
                'alamat' => 'Jl. Raya Serpong, Tangerang Selatan',
                'selling_point' => 'Modern minimalist design with complete facilities including swimming pool, playground, and 24/7 security',
                'pembayaran' => 'Cash, Cash Tempo (12-24 months), KPR (up to 20 years)',
                'maps' => 'https://maps.google.com/green-valley',
            ],
            [
                'nama_perum' => 'Harmony Hills Estate',
                'legalitas' => 'SHM & IMB Ready',
                'alamat' => 'Jl. Boulevard Raya, Bekasi',
                'selling_point' => 'Luxury living with golf course view, clubhouse, and premium location near shopping centers',
                'pembayaran' => 'Cash, Cash Tempo (6-18 months), KPR (up to 25 years)',
                'maps' => 'https://maps.google.com/harmony-hills',
            ],
            [
                'nama_perum' => 'Sunset Garden Village',
                'legalitas' => 'SHM & IMB Ready',
                'alamat' => 'Jl. Kemang Raya, Jakarta Selatan',
                'selling_point' => 'Prime location with easy access to CBD, surrounded by parks and recreational facilities',
                'pembayaran' => 'Cash, Cash Tempo (12-36 months), KPR (up to 30 years)',
                'maps' => 'https://maps.google.com/sunset-garden',
            ],
            [
                'nama_perum' => 'Crystal Lake Homes',
                'legalitas' => 'SHM & IMB Ready',
                'alamat' => 'Jl. Danau Indah, Bogor',
                'selling_point' => 'Lakefront living with natural scenery, private boat dock, and eco-friendly environment',
                'pembayaran' => 'Cash, Cash Tempo (12-24 months), KPR (up to 20 years)',
                'maps' => 'https://maps.google.com/crystal-lake',
            ],
            [
                'nama_perum' => 'Metropolitan Heights',
                'legalitas' => 'SHM & IMB Ready',
                'alamat' => 'Jl. Sudirman Center, Jakarta Pusat',
                'selling_point' => 'High-rise luxury apartments with city skyline view, rooftop pool, and premium amenities',
                'pembayaran' => 'Cash, Cash Tempo (6-24 months), KPR (up to 25 years)',
                'maps' => 'https://maps.google.com/metro-heights',
            ],
            [
                'nama_perum' => 'Garden Paradise Resort',
                'legalitas' => 'SHM & IMB Ready',
                'alamat' => 'Jl. Pantai Indah, Depok',
                'selling_point' => 'Resort-style living with tropical gardens, spa facilities, and family-friendly environment',
                'pembayaran' => 'Cash, Cash Tempo (12-30 months), KPR (up to 25 years)',
                'maps' => 'https://maps.google.com/garden-paradise',
            ],
        ];

        foreach ($perums as $perumData) {
            $perum = Perum::create($perumData);

            // Create units for each perum
            $unitTypes = [
                ['type' => 'Type 36', 'luas_bangun' => 36, 'luas_tanah' => 60, 'kamar_tidur' => 2, 'kamar_mandi' => 1, 'harga' => 350000000],
                ['type' => 'Type 45', 'luas_bangun' => 45, 'luas_tanah' => 84, 'kamar_tidur' => 2, 'kamar_mandi' => 2, 'harga' => 485000000],
                ['type' => 'Type 54', 'luas_bangun' => 54, 'luas_tanah' => 90, 'kamar_tidur' => 3, 'kamar_mandi' => 2, 'harga' => 575000000],
                ['type' => 'Type 70', 'luas_bangun' => 70, 'luas_tanah' => 120, 'kamar_tidur' => 3, 'kamar_mandi' => 2, 'harga' => 750000000],
                ['type' => 'Type 90', 'luas_bangun' => 90, 'luas_tanah' => 150, 'kamar_tidur' => 4, 'kamar_mandi' => 3, 'harga' => 1250000000],
            ];

            $unitNumber = 1;
            foreach ($blocks as $index => $blockName) {
                $blockId = $index + 1;
                
                foreach ($unitTypes as $unitType) {
                    // Create 2-4 units of each type per block
                    $unitsCount = random_int(2, 4);
                    for ($i = 0; $i < $unitsCount; $i++) {
                        UnitPerum::create([
                            'id_perum' => $perum->id_perum,
                            'id_blok' => $blockId,
                            'nomor' => str_pad((string)$unitNumber, 3, '0', STR_PAD_LEFT),
                            'type' => $unitType['type'],
                            'luas_bangun' => $unitType['luas_bangun'],
                            'luas_tanah' => $unitType['luas_tanah'],
                            'kamar_tidur' => $unitType['kamar_tidur'],
                            'kamar_mandi' => $unitType['kamar_mandi'],
                            'harga' => $unitType['harga'] + random_int(-50000000, 100000000), // Add some price variation
                            'status_unit' => 'tersedia',
                            'deskripsi' => "Beautiful {$unitType['type']} unit with modern design and premium finishes. Perfect for families looking for comfort and style.",
                        ]);
                        $unitNumber++;
                    }
                }
            }
        }

        // Create some sample reservations
        $unit = UnitPerum::first();
        $agent = Agen::first();
        $client = Klien::first();

        if ($unit && $agent && $client) {
            $reservation = Reservasi::create([
                'id_agen' => $agent->id_agen,
                'id_unit' => $unit->id_unit,
                'id_klien' => $client->id_klien,
                'tgl_buat' => now(),
                'tgl_reservasi' => now()->addDays(3)->format('Y-m-d'),
                'jam_reservasi' => '10:00',
                'status_reservasi' => 'confirmed',
                'keterangan_r' => 'Sample reservation for demonstration',
            ]);

            // Create a booking for this reservation
            Booking::create([
                'id_reservasi' => $reservation->id_reservasi,
                'tgl_buat' => now(),
                'tgl_booking' => now()->addDays(5)->format('Y-m-d'),
                'metode_pembayaran' => 'KPR',
                'status_booking' => 'pending',
                'keterangan_b' => 'Sample booking for demonstration',
            ]);
        }
    }
}