<?php

namespace Database\Factories;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Anggota;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Anggota>
 */
class AnggotaFactory extends Factory
{
    protected $model = Anggota::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'username' => strtolower($this->faker->unique()->word), // hanya 1 kata
            'password' => Hash::make('password123'), // Hash the password
            'phone' => $this->faker->phoneNumber(), // Menggunakan phoneNumber untuk format yang lebih panjang
            'asal' => fake()->randomElement(['Pekanbaru', 'Bogor', 'Payakumbuh']),
            'role' => fake()->randomElement(['admin', 'pimpinan']),
        ];
    }
}
