<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin', 'password' => Hash::make('password'), 'peran' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'anggota@example.com'], [
            'name' => 'Anggota Satu', 'password' => Hash::make('password'), 'peran' => 'anggota',
        ]);
        User::updateOrCreate(['email' => 'anggota2@example.com'], [
            'name' => 'Anggota Dua', 'password' => Hash::make('password'), 'peran' => 'anggota',
        ]);

        foreach ([
            ['PRJ-001', 'Proyektor Epson', 'Elektronik', 5, 'baik'],
            ['KMR-001', 'Kamera DSLR Canon', 'Elektronik', 3, 'baik'],
            ['TRP-001', 'Tripod', 'Aksesoris', 8, 'baik'],
        ] as [$kode, $nama, $kat, $stok, $kondisi]) {
            Peralatan::updateOrCreate(['kode_alat' => $kode], [
                'nama_alat' => $nama, 'kategori' => $kat, 'stok' => $stok, 'kondisi' => $kondisi,
            ]);
        }
    }
}
