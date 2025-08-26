<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Masyarakat;
use App\Models\Bid;

class Barang extends Model
{
    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'harga_awal',
        'tanggal_daftar',
        'tanggal_akhir',
        'foto',
        'status',
        'id_user'
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'tanggal_daftar' => 'datetime',
        'tanggal_akhir' => 'datetime',
        'harga_awal' => 'decimal:2',
    ];

    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class, 'id_user', 'id_user');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'id_barang');
    }

    /**
     * Get formatted tanggal_daftar
     */
    public function getFormattedTanggalDaftarAttribute()
    {
        return $this->tanggal_daftar ? $this->tanggal_daftar->format('d M Y') : '-';
    }

    /**
     * Get formatted tanggal_akhir
     */
    public function getFormattedTanggalAkhirAttribute()
    {
        return $this->tanggal_akhir ? $this->tanggal_akhir->format('d M Y') : '-';
    }

    /**
     * Get formatted harga_awal
     */
    public function getFormattedHargaAwalAttribute()
    {
        return 'Rp ' . number_format((float) $this->harga_awal, 0, ',', '.');
    }
}
