@extends('layouts.admin')

@section('title', 'Data Antrean')
@section('header_title', 'Data Antrean Klinik')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-800">Riwayat Antrean</h2>
    <p class="text-sm text-slate-500 mt-1">Daftar seluruh antrean pasien yang terdaftar di sistem.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <h3 class="font-bold text-slate-800">Semua Data Antrean</h3>
        
        <!-- Form Filter & Cetak Laporan -->
        <form action="{{ route('admin.antrean.cetak') }}" method="GET" target="_blank" class="flex items-center gap-2">
            <div class="flex items-center gap-2">
                <input type="date" name="start_date" class="px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-teal-600 focus:border-teal-600 outline-none" title="Tanggal Awal">
                <span class="text-slate-500 text-sm">-</span>
                <input type="date" name="end_date" class="px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-teal-600 focus:border-teal-600 outline-none" title="Tanggal Akhir">
            </div>
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-xl font-semibold flex items-center gap-2 transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan
            </button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">No. Antrean</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Pasien</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Dokter Tujuan</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($antreans as $antrean)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 text-slate-600">
                        {{ \Carbon\Carbon::parse($antrean->tanggal)->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-700 font-bold text-lg">
                            {{ $antrean->nomor_antrean }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-800">{{ $antrean->user->name ?? 'Pasien Tidak Diketahui' }}</div>
                        <div class="text-xs text-slate-500">{{ $antrean->user->email ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 text-slate-600 font-medium">
                        {{ $antrean->nama_dokter }}
                    </td>
                    <td class="px-6 py-4">
                        @if($antrean->status === 'menunggu')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">Menunggu</span>
                        @elseif($antrean->status === 'selesai')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Selesai</span>
                        @elseif($antrean->status === 'dipanggil')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">Dipanggil</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">{{ ucfirst($antrean->status) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <!-- Form Ubah Status -->
                            <form action="{{ route('admin.antrean.status', $antrean->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="text-xs font-semibold border border-slate-200 rounded-lg px-2 py-1.5 focus:ring-2 focus:ring-blue-600 outline-none cursor-pointer">
                                    <option value="menunggu" {{ $antrean->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="dipanggil" {{ $antrean->status == 'dipanggil' ? 'selected' : '' }}>Dipanggil</option>
                                    <option value="selesai" {{ $antrean->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="batal" {{ $antrean->status == 'batal' ? 'selected' : '' }}>Batal</option>
                                </select>
                            </form>

                            <!-- Form Hapus -->
                            <form action="{{ route('admin.antrean.destroy', $antrean->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data antrean ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg text-sm font-semibold transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                        Belum ada data antrean.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
