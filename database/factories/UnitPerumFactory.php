<?php

namespace Database\Factories;

use App\Models\Perum;
use App\Models\BlokPerum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UnitPerum>
 */
class UnitPerumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = [
            ['type' => 'Type 36', 'luas_bangun' => 36, 'luas_tanah' => 60, 'kamar_tidur' => 2, 'kamar_mandi' => 1, 'harga' => 350000000],
            ['type' => 'Type 45', 'luas_bangun' => 45, 'luas_tanah' => 84, 'kamar_tidur' => 2, 'kamar_mandi' => 2, 'harga' => 485000000],
            ['type' => 'Type 54', 'luas_bangun' => 54, 'luas_tanah' => 90, 'kamar_tidur' => 3, 'kamar_mandi' => 2, 'harga' => 575000000],
            ['type' => 'Type 70', 'luas_bangun' => 70, 'luas_tanah' => 120, 'kamar_tidur' => 3, 'kamar_mandi' => 2, 'harga' => 750000000],
        ];

        $selectedType = $this->faker->randomElement($types);

        return [
            'id_perum' => Perum::factory(),
            'id_blok' => BlokPerum::factory(),
            'foto_unit' => null,
            'nomor' => $this->faker->unique()->numerify('###'),
            'type' => $selectedType['type'],
            'luas_bangun' => $selectedType['luas_bangun'],
            'luas_tanah' => $selectedType['luas_tanah'],
            'kamar_tidur' => $selectedType['kamar_tidur'],
            'kamar_mandi' => $selectedType['kamar_mandi'],
            'harga' => $selectedType['harga'] + $this->faker->numberBetween(-50000000, 100000000),
            'status_unit' => $this->faker->randomElement(['tersedia', 'booking', 'terjual']),
            'deskripsi' => $this->faker->paragraph(),
        ];
    }
}