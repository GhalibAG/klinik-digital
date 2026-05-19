<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\RiwayatMedis;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $nama_saya = Auth::user()->name;
        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));

        // 1. Ambil antrean yang masih berjalan
        $antreans = Antrean::with('user')
            ->where('nama_dokter', $nama_saya)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->orderBy('nomor_antrean', 'asc')
            ->get();

        // 2. Ambil riwayat kerjaan dokter ini (pasien yang sudah selesai diperiksa)
        $queryRiwayat = RiwayatMedis::with('user')
            ->where('nama_dokter', $nama_saya)
            ->orderBy('created_at', 'desc');

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if ($startDate && $endDate) {
            $queryRiwayat->whereBetween('tanggal', [$startDate, $endDate]);
        } elseif ($startDate) {
            $queryRiwayat->whereDate('tanggal', '>=', $startDate);
        } elseif ($endDate) {
            $queryRiwayat->whereDate('tanggal', '<=', $endDate);
        } else {
            // Default: hari ini / tanggal yang dipilih di atas
            $queryRiwayat->whereDate('tanggal', $tanggal);
        }

        $riwayat_pemeriksaan = $queryRiwayat->get();

        // 3. Hitung Rekapan Data Widget
        $total_pasien_hari_ini = RiwayatMedis::where('nama_dokter', $nama_saya)
            ->whereDate('tanggal', Carbon::today())
            ->count();

        $total_pasien_keseluruhan = RiwayatMedis::where('nama_dokter', $nama_saya)->count();

        $sisa_antrean = Antrean::where('nama_dokter', $nama_saya)
            ->whereDate('tanggal', Carbon::today())
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->count();

        // 4. Data Grafik 7 Hari Terakhir (Antrean Dokter Ini)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartData[] = Antrean::where('nama_dokter', $nama_saya)
                ->whereDate('tanggal', $date)
                ->count();
        }

        return view('dokter.dashboard', compact(
            'antreans', 
            'riwayat_pemeriksaan', 
            'tanggal', 
            'startDate', 
            'endDate',
            'total_pasien_hari_ini',
            'total_pasien_keseluruhan',
            'sisa_antrean',
            'chartLabels',
            'chartData'
        ));
    }

    // Fungsi mengubah status antrean jadi "dipanggil"
    public function panggil($id)
    {
        $antrean = Antrean::findOrFail($id);

        // Opsional: Kembalikan antrean lain yang sedang dipanggil menjadi menunggu
        Antrean::where('nama_dokter', Auth::user()->name)
            ->where('tanggal', Carbon::today())
            ->where('status', 'dipanggil')
            ->update(['status' => 'menunggu']);

        // Set antrean yang diklik menjadi dipanggil
        $antrean->update(['status' => 'dipanggil']);

        return back()->with('success', 'Memanggil antrean nomor '.$antrean->nomor_antrean);
    }

    // Fungsi dokter selesai periksa dan input hasil medis
    public function selesai(Request $request, $id)
    {
        $request->validate([
            'diagnosa' => 'required|string',
            'resep' => 'required|string',
        ], [
            'diagnosa.required' => 'Hasil diagnosa wajib diisi. Mohon berikan keterangan diagnosa pasien.',
            'resep.required' => 'Resep wajib diisi. Jika tidak ada resep, Anda bisa mengisi dengan "Tidak ada resep".',
        ]);

        $antrean = Antrean::findOrFail($id);

        // 1. Simpan Riwayat Medis untuk pasien tersebut
        RiwayatMedis::create([
            'user_id' => $antrean->user_id,
            'nama_dokter' => Auth::user()->name,
            'diagnosa' => $request->diagnosa,
            'resep' => $request->resep,
            'tanggal' => Carbon::today(),
        ]);

        // 2. Ubah status antrean jadi selesai
        $antrean->update(['status' => 'selesai']);

        return back()->with('success', 'Pemeriksaan selesai. Riwayat medis berhasil dikirim ke pasien.');
    }

    // Fungsi dokter mengubah riwayat medis
    public function updateRiwayat(Request $request, $id)
    {
        $request->validate([
            'diagnosa' => 'required|string',
            'resep' => 'nullable|string',
        ]);

        $riwayat = RiwayatMedis::where('nama_dokter', Auth::user()->name)->findOrFail($id);
        
        $riwayat->update([
            'diagnosa' => $request->diagnosa,
            'resep' => $request->resep,
            // Tanggal dan nama_dokter tidak perlu diubah karena ini khusus riwayat dokternya sendiri
        ]);

        return back()->with('success', 'Data riwayat medis berhasil diperbarui.');
    }
}
