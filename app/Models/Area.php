<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $table = 'areas';

    protected $fillable = ['nama_area', 'kapasitas', 'terisi', 'kapasitas_motor', 'kapasitas_mobil', 'terisi_motor', 'terisi_mobil'];
}