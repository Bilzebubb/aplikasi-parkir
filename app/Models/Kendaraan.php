<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $fillable = [
        'plat_nomor',
        'warna',
        'pemilik',
        'jenis_kendaraan',
        'user_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}