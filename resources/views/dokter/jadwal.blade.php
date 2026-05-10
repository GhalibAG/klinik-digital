<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Praktik - Klinik Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

    <div class="flex h-screen overflow-hidden">

        <!-- ==================== SIDEBAR DOKTER ==================== -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0">
            <div>
                <!-- Logo -->
                <div class="h-20 flex items-center px-8 border-b border-slate-100">
                    <div class="w-8 h-8 bg-teal-600 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold text-slate-800 tracking-tight">Ruang<span
                            class="text-teal-600">Dokter</span></span>
                </div>

                <!-- Menu -->
                <nav class="p-4 space-y-2 mt-4">
                    <a href="{{ route('dokter.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dokter.dashboard') ? 'bg-teal-50 text-teal-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800 font-semibold' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Beranda Pasien
                    </a>
                    <a href="{{ route('dokter.jadwal.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dokter.jadwal.*') ? 'bg-teal-50 text-teal-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800 font-semibold' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Atur Jadwal
                    </a>
                </nav>
            </div>

            <!-- Tombol Logout -->
            <div class="p-4 border-t border-slate-100">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-600 py-3 rounded-xl font-bold hover:bg-red-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Selesai Praktik
                    </button>
                </form>
            </div>
        </aside>

        <!-- ==================== MAIN CONTENT ==================== -->
        <main class="flex-1 overflow-y-auto relative bg-slate-50">

            <!-- Header -->
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-100 px-10 py-5 sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Atur Jadwal Praktik</h1>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs font-semibold text-teal-600 uppercase tracking-wider">{{ Auth::user()->role }}</p>
                        </div>
                        <div class="w-10 h-10 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Konten Utama -->
            <div class="p-10 max-w-6xl mx-auto">

                @if (session('success'))
                    <div class="mb-6 p-4 bg-teal-50 text-teal-600 rounded-xl text-sm font-bold border border-teal-100 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 font-medium">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Form Tambah Jadwal -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sticky top-28">
                            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Tambah Jadwal
                            </h3>

                            <form action="{{ route('dokter.jadwal.store') }}" method="POST" class="space-y-4">
                                @csrf
                                
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Hari Praktik</label>
                                    <div class="grid grid-cols-2 gap-2 text-sm font-medium text-slate-700">
                                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                                            <input type="checkbox" name="hari[]" value="Senin" class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-600"> Senin
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                                            <input type="checkbox" name="hari[]" value="Selasa" class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-600"> Selasa
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                                            <input type="checkbox" name="hari[]" value="Rabu" class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-600"> Rabu
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                                            <input type="checkbox" name="hari[]" value="Kamis" class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-600"> Kamis
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                                            <input type="checkbox" name="hari[]" value="Jumat" class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-600"> Jumat
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded">
                                            <input type="checkbox" name="hari[]" value="Sabtu" class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-600"> Sabtu
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer hover:bg-slate-50 p-1 rounded col-span-2">
                                            <input type="checkbox" name="hari[]" value="Minggu" class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-600"> Minggu
                                        </label>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-2">*Anda bisa memilih lebih dari satu hari.</p>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Mulai</label>
                                        <input type="time" name="jam_mulai" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-600 outline-none text-sm font-medium">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Selesai</label>
                                        <input type="time" name="jam_selesai" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-600 outline-none text-sm font-medium">
                                    </div>
                                </div>

                                <button type="submit" class="w-full mt-4 bg-teal-600 text-white font-bold py-3 rounded-xl hover:bg-teal-700 transition-colors shadow-lg shadow-teal-200">
                                    Simpan Jadwal
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Daftar Jadwal -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                                <h3 class="font-bold text-slate-800">Jadwal Praktik Anda</h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50/50 border-b border-slate-100">
                                            <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Hari</th>
                                            <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Praktik</th>
                                            <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-sm">
                                        @forelse($jadwals as $jadwal)
                                        <tr class="hover:bg-slate-50/50 transition-colors">
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-700">{{ $jadwal->hari }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-slate-600 font-medium whitespace-nowrap">
                                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <form action="{{ route('dokter.jadwal.destroy', $jadwal->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?');">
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
                                            <td colspan="3" class="px-6 py-12 text-center text-slate-500 font-medium">
                                                Anda belum mengatur jadwal praktik.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>

    </div>

</body>

</html>
