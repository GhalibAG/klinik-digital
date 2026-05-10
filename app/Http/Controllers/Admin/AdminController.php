<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Antrean;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $totalDokter = User::where('role', 'dokter')->count();
        $totalPasien = User::where('role', 'pasien')->count();
        $antreanHariIni = Antrean::whereDate('tanggal', Carbon::today())->count();
        
        $chartLabels = [];
        $chartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartData[] = Antrean::whereDate('tanggal', $date)->count();
        }

        return view('admin.dashboard', compact(
            'totalDokter',
            'totalPasien',
            'antreanHariIni',
            'chartLabels',
            'chartData'
        ));
    }
}
