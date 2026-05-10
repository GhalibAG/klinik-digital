<?php

namespace App\Http\Controllers;

use App\Models\RiwayatMedis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class RiwayatMedisController extends Controller
{
    public function cetakPdf($id)
    {
        $riwayat = RiwayatMedis::with('user')->findOrFail($id);

        $user = Auth::user();
        if ($user->role !== 'admin' && $user->name !== $riwayat->nama_dokter && $user->id !== $riwayat->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak dokumen ini.');
        }

        $pdf = Pdf::loadView('pdf.diagnosa', compact('riwayat'));
        return $pdf->download('Hasil_Diagnosa_' . ($riwayat->user->name ?? 'Pasien') . '.pdf');
    }
}
