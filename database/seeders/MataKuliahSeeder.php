<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MataKuliah::create(['nama_mk' => 'Pemrograman Web Lanjut', 'sks' => 3]);
        \App\Models\MataKuliah::create(['nama_mk' => 'Basis Data', 'sks' => 3]);
        \App\Models\MataKuliah::create(['nama_mk' => 'Algoritma', 'sks' => 2]);
    }
}