<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasRoles, HasFactory;

    // Menentukan nama tabel tunggal sesuai dengan file migration kamu
    protected $table = 'user';

    // Menandakan bahwa primary key menggunakan UUID (bukan angka/integer)
    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * Membuat UUID otomatis saat ada user baru yang mendaftar
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Mendaftarkan semua kolom agar bisa diisi (Mass Assignable)
     */
    protected $fillable = [
        'id',
        'name',
        'npm',
        'kelas_id',
        'email',
        'password',
    ];

    /**
     * Kolom yang disembunyikan demi keamanan
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data Laravel
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Hubungan Relasi ke tabel Kelas (Modul 5)
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}