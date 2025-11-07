<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'alamat',
        'jenis_kelamin',
        'tlp',
    ];

    // Relasi: satu member bisa punya banyak transaksi
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_member');
    }
}
