<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    public function index()
    {
        $antreans = Antrean::with('user')->latest()->get();
        return view('admin.antrean.index', compact('antreans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,dipanggil,selesai,batal',
        ]);

        $antrean = Antrean::findOrFail($id);
        $antrean->update(['status' => $request->status]);

        return back()->with('success', 'Status antrean berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $antrean = Antrean::findOrFail($id);
        $antrean->delete();

        return back()->with('success', 'Data antrean berhasil dihapus.');
    }

    public function cetakLaporan(Request $request)
    {
        $query = Antrean::with('user')->orderBy('tanggal', 'desc')->orderBy('nomor_antrean', 'asc');
        
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if ($startDate && $endDate) {
            $query->whereBetween('tanggal', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        $antreans = $query->get();

        return view('admin.antrean.cetak', compact('antreans', 'startDate', 'endDate'));
    }
}
