<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pasien - Klinik Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50">

    <!-- NAVBAR DASHBOARD -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-teal-600 p-2 rounded-lg text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <span class="font-bold text-slate-800 tracking-tight">Portal Pasien</span>
            </div>

            <div class="flex items-center gap-4">
                <!-- Tombol Kembali ke Beranda -->
                <a href="{{ route('home') }}"
                    class="hidden md:flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-teal-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Beranda
                </a>

                <!-- Tombol Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="text-sm font-semibold text-red-500 hover:text-red-700 bg-red-50 px-4 py-2 rounded-lg transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="max-w-5xl mx-auto px-6 py-8">

        <!-- Header Banner (Warna Teal) -->
        <div class="bg-[#14b8a6] rounded-2xl p-8 mb-8 text-white shadow-lg shadow-teal-200">
            <div class="flex items-center gap-3 mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <h1 class="text-2xl font-bold tracking-tight">Selamat Datang, {{ explode(' ', Auth::user()->name)[0] }}!
                </h1>
            </div>
            <p class="text-teal-50">Kelola antrean dan riwayat medis Anda dengan mudah</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex gap-2 mb-6 bg-white p-1.5 rounded-xl w-fit shadow-sm border border-slate-100">
            <button onclick="switchTab('antrean')" id="btn-antrean"
                class="flex items-center gap-2 px-6 py-2.5 rounded-lg text-sm font-bold bg-white text-teal-600 shadow-sm border border-slate-100 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
                Ambil Antrean
            </button>
            <button onclick="switchTab('riwayat')" id="btn-riwayat"
                class="flex items-center gap-2 px-6 py-2.5 rounded-lg text-sm font-bold text-slate-500 hover:text-slate-800 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Riwayat Medis
            </button>
        </div>

        <!-- TAB CONTENT 1: ANTREAN -->
        <div id="content-antrean" class="block">

            <!-- Notifikasi Berhasil/Gagal -->
            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-xl text-sm font-bold border border-red-100">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div class="mb-6 p-4 bg-teal-50 text-teal-600 rounded-xl text-sm font-bold border border-teal-100">
                    {{ session('success') }}
                </div>
            @endif

            <!-- LOGIKA: JIKA PASIEN SUDAH PUNYA ANTREAN -->
            @if ($antrean_aktif)
                <div class="bg-white rounded-[2rem] p-12 text-center shadow-sm border border-slate-100">
                    <div
                        class="w-16 h-16 bg-teal-50 text-teal-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </div>
                    <h3 class="text-slate-500 font-medium mb-2">Nomor Antrean Anda</h3>
                    <div class="text-8xl font-medium text-teal-600 mb-2 tracking-tighter">
                        {{ $antrean_aktif->nomor_antrean }}
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-6">{{ $antrean_aktif->nama_dokter }}</h4>

                    <p class="text-slate-500 font-medium mb-2">Status saat ini:</p>
                    <div
                        class="inline-block px-4 py-2 bg-orange-100 text-orange-600 font-bold uppercase tracking-widest rounded-lg text-sm">
                        {{ $antrean_aktif->status }}
                    </div>
                    <p class="text-slate-400 text-sm mt-6">Silakan tunggu di ruang tunggu poli hingga nomor Anda
                        dipanggil.</p>
                        
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <a href="{{ route('pasien.antrean.pdf', $antrean_aktif->id) }}" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-800 text-white rounded-xl font-bold text-sm shadow-sm hover:bg-slate-900 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak Struk PDF
                        </a>
                    </div>
                </div>

                <!-- LOGIKA: JIKA PASIEN BELUM PUNYA ANTREAN (TAMPILKAN DAFTAR DOKTER) -->
            @else
                <h2 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m0 10V4m-4 4h4m-4 4h4" />
                    </svg>
                    Pilih Layanan Dokter
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($doctors as $doctor)
                        <div
                            class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-teal-500 transition-all duration-300 group">
                            <div
                                class="w-16 h-16 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-teal-600 group-hover:text-white transition-all">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-1 tracking-tight">{{ $doctor['nama'] }}</h3>
                            <p class="text-teal-600 font-bold text-xs uppercase tracking-widest mb-6">
                                {{ $doctor['spesialis'] }}</p>

                            <!-- Form untuk mengambil antrean -->
                            <form action="{{ route('pasien.antrean.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="nama_dokter" value="{{ $doctor['nama'] }}">
                                <button type="submit"
                                    class="w-full bg-[#f97316] text-white py-3.5 rounded-xl font-bold shadow-md hover:bg-[#ea580c] transition-all">
                                    Ambil Nomor
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB CONTENT 2: RIWAYAT MEDIS -->
        <div id="content-riwayat" class="hidden space-y-4">
            @if (count($riwayat_medis) > 0)
                @foreach ($riwayat_medis as $rm)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                        <div class="flex items-start gap-4 mb-4">
                            <div
                                class="w-12 h-12 bg-teal-50 text-teal-600 rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-slate-800 text-lg">{{ $rm['diagnosa'] }}</h3>
                                <p class="text-slate-500 text-sm font-medium">{{ $rm['tanggal'] }}</p>
                            </div>
                            <a href="{{ route('riwayat.pdf', $rm['id']) }}" target="_blank" class="shrink-0 bg-slate-100 text-slate-600 hover:bg-teal-600 hover:text-white px-4 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                Cetak Hasil
                            </a>
                        </div>

                        <div class="pl-16 space-y-3">
                            <div>
                                <p
                                    class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Dokter Pemeriksa
                                </p>
                                <p class="text-slate-700 font-medium text-sm">{{ $rm['dokter'] }}</p>
                            </div>
                            <div>
                                <p
                                    class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    Resep
                                </p>
                                <p class="text-slate-700 font-medium text-sm">{{ $rm['resep'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Tampilan jika riwayat medis kosong -->
                <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-slate-100">
                    <p class="text-slate-500 font-medium">Belum ada riwayat medis yang tersimpan.</p>
                </div>
            @endif
        </div>

    </main>

    <!-- Script Logika Tab Toggling -->
    <script>
        function switchTab(tabName) {
            const btnAntrean = document.getElementById('btn-antrean');
            const btnRiwayat = document.getElementById('btn-riwayat');
            const contentAntrean = document.getElementById('content-antrean');
            const contentRiwayat = document.getElementById('content-riwayat');

            const activeClass = ['bg-white', 'text-teal-600', 'shadow-sm', 'border', 'border-slate-100'];
            const inactiveClass = ['text-slate-500', 'hover:text-slate-800', 'border-transparent'];

            if (tabName === 'antrean') {
                contentAntrean.classList.remove('hidden');
                contentRiwayat.classList.add('hidden');

                btnAntrean.classList.add(...activeClass);
                btnAntrean.classList.remove(...inactiveClass);

                btnRiwayat.classList.remove(...activeClass);
                btnRiwayat.classList.add(...inactiveClass);
            } else {
                contentAntrean.classList.add('hidden');
                contentRiwayat.classList.remove('hidden');

                btnRiwayat.classList.add(...activeClass);
                btnRiwayat.classList.remove(...inactiveClass);

                btnAntrean.classList.remove(...activeClass);
                btnAntrean.classList.add(...inactiveClass);
            }
        }
    </script>
</body>

</html>
