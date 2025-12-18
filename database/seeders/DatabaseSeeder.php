<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Barangkeluar;
use App\Models\BarangMasuk;
use App\Models\Stockbarang;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Anggota::factory(5)->create();
        // Stockbarang::factory(100)->create();
    }
}
