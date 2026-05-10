<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JadwalDokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = JadwalDokter::where('user_id', Auth::id())->get();
        return view('dokter.jadwal', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required|array|min:1',
            'hari.*' => 'string|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        foreach ($request->hari as $hari) {
            JadwalDokter::updateOrCreate(
                ['user_id' => Auth::id(), 'hari' => $hari],
                [
                    'jam_mulai' => $request->jam_mulai,
                    'jam_selesai' => $request->jam_selesai,
                    'status' => true,
                ]
            );
        }

        return back()->with('success', 'Jadwal praktik berhasil disimpan untuk hari yang dipilih.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalDokter::where('user_id', Auth::id())->findOrFail($id);
        $jadwal->delete();
        
        return back()->with('success', 'Jadwal praktik berhasil dihapus.');
    }
}
