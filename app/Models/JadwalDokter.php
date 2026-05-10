<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalDokter extends Model
{
    protected $fillable = ['user_id', 'hari', 'jam_mulai', 'jam_selesai', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
