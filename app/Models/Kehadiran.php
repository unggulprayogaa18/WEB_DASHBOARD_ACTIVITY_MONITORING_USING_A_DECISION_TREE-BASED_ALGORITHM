<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'kegiatan_id',
        'warga_belajar_id',
        'tanggal_kehadiran',
        'status',
        'status_pengumpulan', // <-- [DITAMBAHKAN]
    ];

    /**
     * Mendefinisikan relasi ke model Kegiatan.
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    /**
     * Mendefinisikan relasi ke model WargaBelajar.
     */
    public function wargaBelajar()
    {
        return $this->belongsTo(WargaBelajar::class);
    }
}