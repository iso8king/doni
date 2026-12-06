<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User admin & resepsionis (login awal)
        User::firstOrCreate(
            ['email' => 'admin@hotel.test'],
            ['name' => 'Admin', 'password' => 'password123', 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'resepsionis@hotel.test'],
            ['name' => 'Resepsionis', 'password' => 'password123', 'role' => 'resepsionis']
        );

        // Contoh data kamar awal
        $kamars = [
            ['nomor_kamar' => '101', 'tipe_kamar' => 'Standard', 'harga' => 250000, 'status' => 'tersedia', 'deskripsi' => 'Kamar standar nyaman', 'fasilitas' => 'AC, TV, WiFi'],
            ['nomor_kamar' => '201', 'tipe_kamar' => 'Superior', 'harga' => 400000, 'status' => 'tersedia', 'deskripsi' => 'Kamar superior luas', 'fasilitas' => 'AC, TV, WiFi, Kulkas'],
            ['nomor_kamar' => '301', 'tipe_kamar' => 'Deluxe', 'harga' => 650000, 'status' => 'tersedia', 'deskripsi' => 'Kamar deluxe premium', 'fasilitas' => 'AC, TV, WiFi, Bathtub'],
        ];

        foreach ($kamars as $kamar) {
            DB::table('kamar')->updateOrInsert(
                ['nomor_kamar' => $kamar['nomor_kamar']],
                $kamar
            );
        }
    }
}
