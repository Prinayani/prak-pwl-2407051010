<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    // Menentukan nama tabel kustom jika berbeda
    protected $table = 'mata_kuliah';

    // Daftarkan kolom yang boleh diisi massal
    protected $fillable = [
        'nama_mk',
        'sks'
    ];
}