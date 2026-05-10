<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatMedis extends Model
{
    protected $fillable = ['user_id', 'nama_dokter', 'diagnosa', 'resep', 'tanggal'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
