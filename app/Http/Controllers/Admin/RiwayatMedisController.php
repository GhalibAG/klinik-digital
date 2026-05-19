<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatMedis;
use Illuminate\Http\Request;

class RiwayatMedisController extends Controller
{
    public function index(Request $request)
    {
        $query = RiwayatMedis::with('user')->latest();

        // Filter by Date
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('tanggal', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('tanggal', '<=', $request->end_date);
        }

        // Filter by Patient Name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $riwayats = $query->get();
        return view('admin.riwayat.index', compact('riwayats'));
    }

    public function destroy($id)
    {
        $riwayat = RiwayatMedis::findOrFail($id);
        $riwayat->delete();

        return back()->with('success', 'Riwayat medis berhasil dihapus.');
    }
}
