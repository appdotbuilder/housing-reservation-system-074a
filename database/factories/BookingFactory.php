<?php

namespace Database\Factories;

use App\Models\Reservasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_reservasi' => Reservasi::factory(),
            'tgl_buat' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'tgl_booking' => $this->faker->dateTimeBetween('now', '+90 days'),
            'metode_pembayaran' => $this->faker->randomElement(['Cash', 'Cash Tempo', 'KPR']),
            'status_booking' => $this->faker->randomElement(['pending', 'approved', 'cancelled', 'proses kpr', 'proses cash selesai', 'proses cash tempo selesai', 'proses KPR selesai']),
            'keterangan_b' => $this->faker->sentence(),
        ];
    }
}