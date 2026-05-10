<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter - Klinik Digital</title>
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
                <div class="flex items-center justify-between mb-4">
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Daftar Antrean Pasien</h1>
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

                <!-- Filter Tanggal -->
                <form action="{{ route('dokter.dashboard') }}" method="GET" class="flex items-center gap-3">
                    <label class="text-sm font-bold text-slate-500">Tampilkan jadwal tanggal:</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-teal-600 outline-none font-medium text-slate-700 cursor-pointer hover:bg-slate-50 transition-colors">
                </form>
            </header>

            <!-- Konten Utama -->
            <div class="p-10 max-w-6xl mx-auto">

                <!-- Notifikasi Sukses -->
                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-teal-50 text-teal-600 rounded-xl text-sm font-bold border border-teal-100 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Notifikasi Error Validasi -->
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-xl text-sm font-bold border border-red-100">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Terjadi kesalahan:</span>
                        </div>
                        <ul class="list-disc pl-8 font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- 1. BAGIAN ANTREAN AKTIF -->
                <div class="mb-12">
                    <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Antrean Menunggu & Diperiksa
                    </h2>

                    @if ($antreans->isEmpty())
                        <div class="bg-white p-12 rounded-2xl border border-slate-100 shadow-sm text-center">
                            <div
                                class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-slate-500 font-medium">Belum ada pasien yang mengantre untuk Anda hari ini.
                            </p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($antreans as $antrean)
                                @if($antrean->status == 'dipanggil')
                                    <!-- Kartu Pasien Sedang Diperiksa -->
                                    <div class="bg-white p-6 rounded-2xl border border-teal-400 shadow-lg shadow-teal-100">
                                        <div class="flex justify-between items-start mb-4">
                                            <div>
                                                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Nomor Antrean</p>
                                                <h3 class="text-4xl font-extrabold text-teal-600">{{ $antrean->nomor_antrean }}</h3>
                                            </div>
                                            <span class="px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wider bg-orange-100 text-orange-600">
                                                Dipanggil
                                            </span>
                                        </div>

                                        <div class="mb-6 bg-slate-50 p-3 rounded-xl border border-slate-100">
                                            <p class="text-sm font-bold text-slate-800">{{ $antrean->user->name ?? 'Pasien' }}</p>
                                            <p class="text-xs text-slate-500 mt-1">No. HP: {{ $antrean->user->phone ?? '-' }}</p>
                                        </div>

                                        <form action="{{ route('dokter.antrean.selesai', $antrean->id) }}" method="POST" class="space-y-4 border-t border-slate-100 pt-4 mt-2">
                                            @csrf
                                            <div>
                                                <label class="block text-xs font-bold text-slate-500 mb-1">Diagnosa Pasien</label>
                                                <input type="text" name="diagnosa" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-teal-500 focus:border-teal-500 outline-none" placeholder="Contoh: Gejala Tifus">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-slate-500 mb-1">Resep Obat</label>
                                                <textarea name="resep" required rows="2" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-teal-500 focus:border-teal-500 outline-none" placeholder="Paracetamol 500mg (3x1)..."></textarea>
                                            </div>
                                            <button type="submit" class="w-full bg-[#f97316] text-white font-bold py-3 rounded-xl hover:bg-[#ea580c] shadow-lg shadow-orange-100 transition-all flex justify-center items-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                                Selesai & Simpan Medis
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <!-- Baris Pasien Menunggu (Lebih Ringkas) -->
                                    <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4 hover:shadow-md transition-all">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-lg flex items-center justify-center font-extrabold text-teal-600 text-xl shadow-sm">
                                                {{ $antrean->nomor_antrean }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $antrean->user->name ?? 'Pasien' }}</p>
                                                <p class="text-xs text-slate-500">No. HP: {{ $antrean->user->phone ?? '-' }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 w-full md:w-auto">
                                            <span class="px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wider bg-slate-100 text-slate-600 hidden md:block">
                                                Menunggu
                                            </span>
                                            <form action="{{ route('dokter.antrean.panggil', $antrean->id) }}" method="POST" class="w-full md:w-auto">
                                                @csrf
                                                <button type="submit" class="w-full bg-teal-50 hover:bg-teal-100 text-teal-600 font-bold px-5 py-2.5 rounded-lg transition-colors text-sm flex items-center justify-center gap-2 whitespace-nowrap">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                                                    Panggil Pasien
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 2. BAGIAN RIWAYAT PEKERJAAN -->
                <div class="mt-12">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Riwayat Pasien Selesai
                        </h2>
                        
                        <form action="{{ route('dokter.dashboard') }}" method="GET" class="flex items-center gap-2 bg-white p-2 rounded-2xl border border-slate-100 shadow-sm">
                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                            <div class="flex items-center gap-2">
                                <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 focus:border-teal-600 outline-none" title="Tanggal Awal">
                                <span class="text-slate-400 text-xs">-</span>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 focus:border-teal-600 outline-none" title="Tanggal Akhir">
                            </div>
                            <button type="submit" class="bg-teal-50 hover:bg-teal-100 text-teal-600 px-4 py-2 rounded-xl font-bold flex items-center gap-2 transition-colors text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                Filter Data
                            </button>
                            @if(request('start_date') || request('end_date'))
                                <a href="{{ route('dokter.dashboard', ['tanggal' => $tanggal]) }}" class="bg-slate-50 hover:bg-slate-100 text-slate-500 px-4 py-2 rounded-xl font-bold flex items-center gap-2 transition-colors text-xs">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100 text-sm">
                                        <th
                                            class="p-4 font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                            Tanggal</th>
                                        <th
                                            class="p-4 font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                            Nama Pasien</th>
                                        <th
                                            class="p-4 font-bold text-slate-500 uppercase tracking-wider min-w-[200px]">
                                            Diagnosa</th>
                                        <th class="p-4 font-bold text-slate-500 uppercase tracking-wider min-w-[250px]">Resep Obat</th>
                                        <th class="p-4 font-bold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-sm">
                                    @forelse($riwayat_pemeriksaan as $riwayat)
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="p-4 text-slate-600 font-medium whitespace-nowrap">
                                                {{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d M Y') }}</td>
                                            <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                                {{ $riwayat->user->name ?? 'Data Terhapus' }}</td>
                                            <td class="p-4 text-slate-600">{{ $riwayat->diagnosa }}</td>
                                            <td class="p-4 text-slate-600">{{ $riwayat->resep }}</td>
                                            <td class="p-4 text-right">
                                                <a href="{{ route('riwayat.pdf', $riwayat->id) }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white font-bold text-xs rounded-lg hover:bg-slate-900 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                    Cetak PDF
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="p-8 text-center text-slate-500 font-medium">
                                                Belum ada riwayat pemeriksaan yang diselesaikan pada tanggal ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>

    </div>

</body>

</html>
