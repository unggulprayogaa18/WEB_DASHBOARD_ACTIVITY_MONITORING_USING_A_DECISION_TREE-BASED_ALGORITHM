<?php
// File: app/Models/WargaBelajar.php
// Pastikan file ini ada atau perbarui dengan kode di bawah ini.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WargaBelajar extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'alamat',
        'status_keaktifan',
    ];

    /**
     * Mendefinisikan relasi ke model User.
     * Satu WargaBelajar dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * [FIX] Mendefinisikan relasi ke model Kehadiran.
     * Satu WargaBelajar bisa memiliki banyak data Kehadiran.
     */
    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }
}
