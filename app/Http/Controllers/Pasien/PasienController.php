<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\RiwayatMedis;
use app\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PasienController extends Controller
{
    public function index()
    {
        $antrean_aktif = Antrean::where('user_id', Auth::id())
            ->where('tanggal', Carbon::today())
            ->where('status', '!=', 'selesai')
            ->first();

        // MENGAMBIL DATA DOKTER ASLI DARI DATABASE
        // Karena tabel users kita belum ada kolom 'spesialis', kita akali pakai map() untuk sementara
        $doctors = User::where('role', 'dokter')->get()->map(function ($dokter) {
            return [
                'id' => $dokter->id,
                'nama' => $dokter->name,
                'spesialis' => 'Poli Umum', // Default sementara sampai kamu mau nambahin tabel spesialis
            ];
        });

        $riwayat_medis = RiwayatMedis::where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pasien.dashboard', compact('antrean_aktif', 'doctors', 'riwayat_medis'));
    }

    public function ambilAntrean(Request $request)
    {
        $request->validate([
            'nama_dokter' => 'required|string',
        ]);

        $hari_ini = Carbon::today();

        // Cegah user ambil 2 antrean di hari yang sama
        $cek_dobel = Antrean::where('user_id', Auth::id())
            ->where('tanggal', $hari_ini)
            ->where('status', '!=', 'selesai')
            ->exists();

        if ($cek_dobel) {
            return back()->with('error', 'Anda sudah memiliki nomor antrean hari ini!');
        }

        // Cari nomor urut terakhir pada dokter tersebut hari ini
        $antrean_terakhir = Antrean::where('nama_dokter', $request->nama_dokter)
            ->where('tanggal', $hari_ini)
            ->max('nomor_antrean');

        // Jika belum ada yang ngantre, mulai dari 1. Jika ada, tambah 1.
        $nomor_baru = $antrean_terakhir ? $antrean_terakhir + 1 : 1;

        // Simpan ke database
        Antrean::create([
            'user_id' => Auth::id(),
            'nama_dokter' => $request->nama_dokter,
            'nomor_antrean' => $nomor_baru,
            'status' => 'menunggu',
            'tanggal' => $hari_ini,
        ]);

        return back()->with('success', 'Berhasil mengambil nomor antrean!');
    }

    public function cetakStruk($id)
    {
        $antrean = Antrean::with('user')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pasien.pdf_struk', compact('antrean'));
        
        return $pdf->download('struk-antrean-' . $antrean->nomor_antrean . '.pdf');
    }
}
