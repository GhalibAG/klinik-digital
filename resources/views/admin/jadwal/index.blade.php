@extends('layouts.admin')

@section('title', 'Jadwal Praktik')
@section('header_title', 'Kelola Jadwal Praktik Dokter')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Jadwal Praktik</h2>
        <p class="text-sm text-slate-500 mt-1">Atur ketersediaan hari dan jam operasional untuk masing-masing dokter.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Form Tambah Jadwal -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sticky top-28">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Tambah Jadwal Baru
            </h3>

            <form action="{{ route('admin.jadwal.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Dokter</label>
                    <select name="user_id" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 outline-none text-sm font-medium">
                        <option value="">-- Pilih Dokter --</option>
                        @foreach($dokters as $dokter)
                            <option value="{{ $dokter->id }}">{{ $dokter->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Hari Praktik</label>
                    <div class="grid grid-cols-2 gap-2 text-sm font-medium text-slate-700">
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                            <input type="checkbox" name="hari[]" value="Senin" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-600"> Senin
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                            <input type="checkbox" name="hari[]" value="Selasa" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-600"> Selasa
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                            <input type="checkbox" name="hari[]" value="Rabu" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-600"> Rabu
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                            <input type="checkbox" name="hari[]" value="Kamis" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-600"> Kamis
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                            <input type="checkbox" name="hari[]" value="Jumat" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-600"> Jumat
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                            <input type="checkbox" name="hari[]" value="Sabtu" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-600"> Sabtu
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded col-span-2">
                            <input type="checkbox" name="hari[]" value="Minggu" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-600"> Minggu
                        </label>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">*Anda bisa memilih lebih dari satu hari.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 outline-none text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Selesai</label>
                        <input type="time" name="jam_selesai" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 outline-none text-sm font-medium">
                    </div>
                </div>

                <button type="submit" class="w-full mt-4 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">
                    Simpan Jadwal
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Jadwal -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-800">Daftar Jadwal Aktif</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Dokter</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Hari</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Praktik</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($jadwals as $jadwal)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $jadwal->user->name ?? 'Dokter Terhapus' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">{{ $jadwal->hari }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600 font-medium whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg text-sm font-semibold transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500 font-medium">
                                Belum ada jadwal praktik yang terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
