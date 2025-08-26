<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;
use App\Models\Masyarakat;

class Bid extends Model
{
    protected $fillable = [
        'id_barang',
        'id_user',
        'penawaran_harga'
    ];
    
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
    
    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class, 'id_user', 'id_user');
    }

    /**
     * Get formatted penawaran_harga
     */
    public function getFormattedPenawaranHargaAttribute()
    {
        return 'Rp ' . number_format((float) $this->penawaran_harga, 0, ',', '.');
    }

    /**
     * Get formatted created_at
     */
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at ? $this->created_at->format('d M Y H:i') : '-';
    }
}
