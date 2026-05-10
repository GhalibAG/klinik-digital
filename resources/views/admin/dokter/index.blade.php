@extends('layouts.admin')

@section('title', 'Kelola Dokter')
@section('header_title', 'Kelola Dokter')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Daftar Dokter</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola data dokter yang terdaftar di klinik.</p>
    </div>
    <button onclick="document.getElementById('modalTambahDokter').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-semibold flex items-center gap-2 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Dokter
    </button>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Dokter</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">No. HP</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($dokters as $dokter)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                                {{ substr($dokter->name, strpos($dokter->name, ' ') ? strpos($dokter->name, ' ') + 1 : 0, 1) }}
                            </div>
                            <div class="font-medium text-slate-800">{{ $dokter->name }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $dokter->email }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $dokter->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="document.getElementById('modalEditDokter-{{ $dokter->id }}').classList.remove('hidden')" class="text-blue-500 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-sm font-semibold transition-colors mr-2">
                            Edit
                        </button>
                        <form action="{{ route('admin.dokter.destroy', $dokter->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokter ini?');" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg text-sm font-semibold transition-colors">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Dokter -->
                <div id="modalEditDokter-{{ $dokter->id }}" class="fixed inset-0 z-50 hidden">
                    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="document.getElementById('modalEditDokter-{{ $dokter->id }}').classList.add('hidden')"></div>
                    <div class="flex items-center justify-center min-h-screen px-4 py-8 relative">
                        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-bold text-slate-800">Edit Data Dokter</h3>
                                <button onclick="document.getElementById('modalEditDokter-{{ $dokter->id }}').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <form action="{{ route('admin.dokter.update', $dokter->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="space-y-5">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1 text-left">Nama Lengkap</label>
                                        <input type="text" name="name" value="{{ $dokter->name }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Cth: dr. Ghalib Assiddiq">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1 text-left">Email</label>
                                        <input type="email" name="email" value="{{ $dokter->email }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Cth: dokter@klinik.com">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1 text-left">No. HP (Opsional)</label>
                                        <input type="text" name="phone" value="{{ $dokter->phone }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Cth: 08123456789">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1 text-left">Password Baru (Opsional)</label>
                                        <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Kosongkan jika tidak ingin diubah">
                                    </div>
                                </div>

                                <div class="mt-8 flex gap-3 justify-end">
                                    <button type="button" onclick="document.getElementById('modalEditDokter-{{ $dokter->id }}').classList.add('hidden')" class="px-5 py-2.5 rounded-xl font-semibold text-slate-600 hover:bg-slate-100 transition-colors">Batal</button>
                                    <button type="submit" class="px-5 py-2.5 rounded-xl font-semibold bg-blue-600 text-white hover:bg-blue-700 transition-colors">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                        Belum ada data dokter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Dokter -->
<div id="modalTambahDokter" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="document.getElementById('modalTambahDokter').classList.add('hidden')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 py-8">
        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-800">Tambah Dokter Baru</h3>
                <button onclick="document.getElementById('modalTambahDokter').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form action="{{ route('admin.dokter.store') }}" method="POST">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Cth: dr. Ghalib Assiddiq">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Cth: dokter@klinik.com">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">No. HP (Opsional)</label>
                        <input type="text" name="phone" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Cth: 08123456789">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" placeholder="Minimal 8 karakter">
                    </div>
                </div>

                <div class="mt-8 flex gap-3 justify-end">
                    <button type="button" onclick="document.getElementById('modalTambahDokter').classList.add('hidden')" class="px-5 py-2.5 rounded-xl font-semibold text-slate-600 hover:bg-slate-100 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-semibold bg-blue-600 text-white hover:bg-blue-700 transition-colors">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
