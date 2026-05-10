@extends('layouts.admin')

@section('title', 'Riwayat Medis')
@section('header_title', 'Riwayat Medis Pasien')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-800">Riwayat Pemeriksaan</h2>
    <p class="text-sm text-slate-500 mt-1">Daftar seluruh riwayat medis dan hasil diagnosa pasien yang telah selesai diperiksa.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <h3 class="font-bold text-slate-800">Semua Data Riwayat</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Pasien</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Dokter Pemeriksa</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Diagnosa</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($riwayats as $riwayat)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 text-slate-600 font-medium whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($riwayat->tanggal)->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $riwayat->user->name ?? 'Pasien Tidak Diketahui' }}</div>
                    </td>
                    <td class="px-6 py-4 text-slate-600 font-medium whitespace-nowrap">
                        {{ $riwayat->nama_dokter }}
                    </td>
                    <td class="px-6 py-4 text-slate-600 max-w-xs truncate" title="{{ $riwayat->diagnosa }}">
                        {{ Str::limit($riwayat->diagnosa, 50) }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('riwayat.pdf', $riwayat->id) }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white font-bold text-xs rounded-lg hover:bg-slate-900 transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak PDF
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 font-medium">
                        Belum ada data riwayat medis yang tersimpan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
