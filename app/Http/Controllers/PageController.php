<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Antrean;
use Carbon\Carbon;

class PageController extends Controller
{
    public function index()
    {
        return view('homepage');
    }

    public function about()
    {
        return view('about');
    }

    public function jadwal(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));
        
        $hari_inggris = Carbon::parse($tanggal)->format('l');
        $nama_hari = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $hari_ini = $nama_hari[$hari_inggris] ?? 'Senin';

        $doctors = \App\Models\JadwalDokter::with('user')
            ->where('hari', $hari_ini)
            ->where('status', true)
            ->get()
            ->map(function ($jadwal) use ($tanggal) {
                $dokter = $jadwal->user;
                $antreanCount = Antrean::where('nama_dokter', $dokter->name)
                    ->whereDate('tanggal', $tanggal)
                    ->count();
                    
                return [
                    'nama' => $dokter->name,
                    'spesialis' => 'Poli Umum',
                    'jam' => \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i'),
                    'antrean_hari_ini' => $antreanCount
                ];
            });

        return view('jadwal-dokter', compact('doctors', 'tanggal'));
    }
}
