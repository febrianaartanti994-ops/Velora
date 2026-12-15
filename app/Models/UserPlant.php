<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPlant extends Model
{
    protected $table = 'user_plants';

    protected $fillable = [
        'user_id',
        'nama_tanaman',
        'lokasi_lahan',
        'tanggal_tanam',
        'tanggal_panen_aktual',
        'status',
    ];
}