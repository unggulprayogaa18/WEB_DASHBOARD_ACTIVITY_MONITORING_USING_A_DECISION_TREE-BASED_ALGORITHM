<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash; // Import Hash facade

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        // 'password' => 'hashed', // Dihapus karena kita akan menggunakan mutator
    ];

    /**
     * Secara otomatis hash password ketika di-set.
     * Ini akan menggantikan kebutuhan 'hashed' cast dan bekerja di semua versi Laravel.
     *
     * @param  string  $value
     * @return void
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    // Relasi ke Admin
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    // Relasi ke WargaBelajar
    public function wargaBelajar()
    {
        return $this->hasOne(WargaBelajar::class);
    }
}
