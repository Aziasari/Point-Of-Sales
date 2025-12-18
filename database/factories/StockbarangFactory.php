<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StockbarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_barang' => strtoupper(Str::random(6)), // ID unik acak
            'code_barang' => 'BRG-' . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'nama' => $this->faker->words(2, true),
            'stock' => $this->faker->numberBetween(10, 200),
            'gambar' => 'tidak ada',
        ];
    }
}
