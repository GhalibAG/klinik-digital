<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrean extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'nama_dokter', 'nomor_antrean', 'status', 'tanggal'];

    // TAMBAHKAN FUNGSI INI
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
