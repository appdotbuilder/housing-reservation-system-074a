<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Perum>
 */
class PerumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_perum' => $this->faker->company() . ' Residence',
            'foto_perum' => null,
            'legalitas' => 'SHM & IMB Ready',
            'alamat' => $this->faker->address(),
            'maps' => 'https://maps.google.com/' . $this->faker->slug(),
            'selling_point' => $this->faker->paragraph(),
            'pembayaran' => 'Cash, Cash Tempo, KPR',
        ];
    }
}