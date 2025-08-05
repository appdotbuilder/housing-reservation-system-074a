<?php

namespace Database\Factories;

use App\Models\Agen;
use App\Models\UnitPerum;
use App\Models\Klien;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservasi>
 */
class ReservasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $timeSlots = ['09:00', '09:15', '09:30', '09:45', '10:00', '10:15', '10:30', '10:45', '11:00', '11:15', '11:30', '11:45', '12:00', '12:15', '12:30', '12:45', '13:00', '13:15', '13:30', '13:45', '14:00', '14:15', '14:30', '14:45', '15:00', '15:15', '15:30', '15:45', '16:00', '16:15', '16:30', '16:45', '17:00'];

        return [
            'id_agen' => Agen::factory(),
            'id_unit' => UnitPerum::factory(),
            'id_klien' => Klien::factory(),
            'tgl_buat' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'tgl_reservasi' => $this->faker->dateTimeBetween('now', '+60 days'),
            'jam_reservasi' => $this->faker->randomElement($timeSlots),
            'tgl_batal_reservasi' => null,
            'status_reservasi' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
            'keterangan_r' => $this->faker->sentence(),
        ];
    }
}