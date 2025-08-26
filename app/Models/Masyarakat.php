<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Masyarakat extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'tb_masyarakat';
    protected $primaryKey = 'id_user';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_lengkap',
        'username',
        'password',
        'email',
        'telp',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'id_user', 'id_user');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'id_user', 'id_user');
    }
}