<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatMedis;
use Illuminate\Http\Request;

class RiwayatMedisController extends Controller
{
    public function index()
    {
        $riwayats = RiwayatMedis::with('user')->latest()->get();
        return view('admin.riwayat.index', compact('riwayats'));
    }
}
