<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalDokter;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = JadwalDokter::with('user')->get();
        $dokters = User::where('role', 'dokter')->get();
        return view('admin.jadwal.index', compact('jadwals', 'dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'hari' => 'required|array|min:1',
            'hari.*' => 'string|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        foreach ($request->hari as $hari) {
            JadwalDokter::updateOrCreate(
                ['user_id' => $request->user_id, 'hari' => $hari],
                [
                    'jam_mulai' => $request->jam_mulai,
                    'jam_selesai' => $request->jam_selesai,
                    'status' => true,
                ]
            );
        }

        return back()->with('success', 'Jadwal praktik berhasil ditambahkan untuk hari yang dipilih.');
    }

    public function destroy($id)
    {
        JadwalDokter::findOrFail($id)->delete();
        return back()->with('success', 'Jadwal praktik berhasil dihapus.');
    }
}
