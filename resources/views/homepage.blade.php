<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Digital - Solusi Kesehatan Terpadu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .glass-panel-dark {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-800 antialiased selection:bg-teal-500 selection:text-white">

    <!-- NAVBAR (Glassmorphism) -->
    <nav class="fixed w-full z-50 top-0 transition-all duration-300 bg-white/80 backdrop-blur-xl border-b border-white/20 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-teal-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-teal-500/30 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m0 10V4m-4 4h4m-4 4h4" />
                    </svg>
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-slate-900">Klinik<span class="text-teal-600">Digital</span></span>
            </a>

            <!-- Menu Tengah -->
            <div class="hidden md:flex items-center gap-10">
                <a href="{{ route('home') }}" class="font-bold text-teal-600 relative after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-0.5 after:bg-teal-600">Beranda</a>
                <a href="{{ route('about') }}" class="font-medium text-slate-600 hover:text-teal-600 transition-colors">Tentang Kami</a>
                <a href="{{ route('jadwal') }}" class="font-medium text-slate-600 hover:text-teal-600 transition-colors">Jadwal Praktik</a>
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-5">
                @auth
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : (Auth::user()->role === 'dokter' ? route('dokter.dashboard') : route('pasien.dashboard')) }}"
                        class="px-6 py-2.5 bg-slate-900 text-white rounded-full font-semibold hover:bg-slate-800 transition-colors shadow-lg shadow-slate-900/20">
                        Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden md:block font-bold text-slate-700 hover:text-teal-600 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-teal-500 to-teal-600 text-white px-7 py-2.5 rounded-full font-bold shadow-lg shadow-teal-500/30 hover:shadow-teal-500/50 hover:-translate-y-0.5 transition-all">
                        Daftar Pasien
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION (Full Background Image) -->
    <section class="relative min-h-[90vh] flex items-center pt-20 overflow-hidden bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop');">
        
        <!-- Gradient Overlay for readability (Teal transparent, not solid gray) -->
        <div class="absolute inset-0 bg-gradient-to-r from-teal-900/90 via-teal-900/60 to-transparent z-0"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 w-full flex flex-col lg:flex-row items-center">
            <!-- Text Content -->
            <div class="w-full lg:w-3/5 text-white pr-0 lg:pr-12 py-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel text-sm font-semibold text-teal-300 mb-8">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-teal-500"></span>
                    </span>
                    Fasilitas Kesehatan Modern Terakreditasi
                </div>
                
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold leading-[1.1] mb-6 tracking-tight text-white">
                    Perawatan Ahli, <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 to-emerald-300">Tanpa Antre Panjang.</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-300 mb-10 font-light leading-relaxed max-w-2xl">
                    Sistem manajemen klinik terpadu yang memungkinkan Anda memilih dokter, mengambil antrean virtual, dan mengakses rekam medis dari rumah Anda.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center gap-5">
                    <a href="{{ route('login') }}" class="w-full sm:w-auto bg-white text-slate-900 px-8 py-4 rounded-full font-bold hover:bg-slate-100 shadow-[0_0_40px_rgba(255,255,255,0.3)] hover:scale-105 transition-all text-center">
                        Buat Janji Temu
                    </a>
                    <a href="#cara-kerja" class="w-full sm:w-auto glass-panel text-white px-8 py-4 rounded-full font-bold hover:bg-white/20 transition-all text-center flex items-center justify-center gap-2">
                        Lihat Alur Kerja
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                    </a>
                </div>
            </div>

            <!-- Floating Info Card -->
            <div class="hidden lg:block w-full lg:w-2/5 relative">
                <div class="glass-panel-dark p-8 rounded-3xl shadow-2xl absolute right-0 top-1/2 -translate-y-1/2 w-80 transform rotate-2 hover:rotate-0 transition-transform duration-500">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-lg">Layanan 24/7</h3>
                            <p class="text-slate-400 text-sm">Pendaftaran IGD & Antrean Berjalan Setiap Waktu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 pt-6 border-t border-white/10">
                        <div class="w-12 h-12 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-lg">Keamanan Data</h3>
                            <p class="text-slate-400 text-sm">Rekam medis dilindungi enkripsi standar tinggi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Curved Bottom Divider -->
        <div class="absolute bottom-0 w-full overflow-hidden leading-[0]">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" class="relative block w-[calc(100%+1.3px)] h-[50px] md:h-[80px]">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C59.71,118.06,150.71,101.24,227.14,82.22Z" fill="#f8fafc"></path>
            </svg>
        </div>
    </section>

    <!-- STATISTIK SECTION (Overlapping Hero) -->
    <section class="relative z-20 -mt-10 mb-20 px-6">
        <div class="max-w-6xl mx-auto bg-white rounded-3xl shadow-xl shadow-slate-200/50 p-8 md:p-12 border border-slate-100">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-4 divide-y md:divide-y-0 md:divide-x divide-slate-100">
                <div class="text-center pt-4 md:pt-0">
                    <p class="text-4xl md:text-5xl font-black text-slate-900 mb-2 tracking-tight">5k<span class="text-teal-500">+</span></p>
                    <p class="text-slate-500 font-semibold text-sm uppercase tracking-widest">Pasien Sembuh</p>
                </div>
                <div class="text-center pt-4 md:pt-0">
                    <p class="text-4xl md:text-5xl font-black text-slate-900 mb-2 tracking-tight">12<span class="text-teal-500">+</span></p>
                    <p class="text-slate-500 font-semibold text-sm uppercase tracking-widest">Dokter Ahli</p>
                </div>
                <div class="text-center pt-4 md:pt-0">
                    <p class="text-4xl md:text-5xl font-black text-slate-900 mb-2 tracking-tight">4</p>
                    <p class="text-slate-500 font-semibold text-sm uppercase tracking-widest">Poli Klinik</p>
                </div>
                <div class="text-center pt-4 md:pt-0">
                    <p class="text-4xl md:text-5xl font-black text-slate-900 mb-2 tracking-tight">99<span class="text-teal-500">%</span></p>
                    <p class="text-slate-500 font-semibold text-sm uppercase tracking-widest">Kepuasan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BENTO GRID FEATURES SECTION -->
    <section class="py-20 bg-[#f8fafc]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-16">
                <span class="text-teal-600 font-bold tracking-wider uppercase text-sm mb-2 block">Kenapa Memilih Kami</span>
                <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight max-w-2xl">Ekosistem Digital <br>Untuk Kesehatan Anda</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Large Card 1 -->
                <div class="md:col-span-2 bg-slate-900 rounded-[2rem] p-10 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-teal-500/20 blur-3xl rounded-full -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-white mb-8 backdrop-blur-md border border-white/10">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <h3 class="text-3xl font-bold text-white mb-4">Sistem Multi-Peran</h3>
                        <p class="text-slate-400 text-lg max-w-md leading-relaxed">
                            Akses terpisah namun terintegrasi untuk Admin, Dokter, dan Pasien. Memberikan privasi dan pengalaman pengguna yang disesuaikan dengan kebutuhan masing-masing.
                        </p>
                    </div>
                </div>

                <!-- Small Card 1 -->
                <div class="bg-teal-50 rounded-[2rem] p-10 border border-teal-100 hover:bg-teal-100 transition-colors">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-teal-600 mb-8 shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-3">Rekam Medis Digital</h3>
                    <p class="text-slate-600">Laporan diagnosa dan resep tersimpan aman dan dapat dicetak (PDF) kapan saja.</p>
                </div>

                <!-- Small Card 2 -->
                <div class="bg-white rounded-[2rem] p-10 border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-500 mb-8">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-3">Hemat Waktu</h3>
                    <p class="text-slate-600">Tidak perlu datang pagi buta untuk mengambil nomor. Pantau antrean langsung dari layar HP Anda.</p>
                </div>

                <!-- Large Card 2 -->
                <div class="md:col-span-2 bg-white rounded-[2rem] p-10 border border-slate-200 shadow-sm flex flex-col md:flex-row items-center gap-8 overflow-hidden">
                    <div class="flex-1">
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold uppercase tracking-wider mb-4 inline-block">Real-time</span>
                        <h3 class="text-3xl font-bold text-slate-800 mb-4">Manajemen Jadwal Cerdas</h3>
                        <p class="text-slate-600 text-lg leading-relaxed mb-6">
                            Dokter mengatur ketersediaan mereka sendiri, dan pasien bisa langsung melihat jadwal praktik secara akurat berdasarkan hari dan tanggal yang dipilih.
                        </p>
                        <a href="{{ route('jadwal') }}" class="inline-flex items-center gap-2 font-bold text-blue-600 hover:text-blue-700">
                            Lihat Jadwal Dokter
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </a>
                    </div>
                    <!-- Abstract Shape Graphic -->
                    <div class="w-full md:w-1/3 h-48 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute w-32 h-32 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
                        <div class="absolute w-32 h-32 bg-teal-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000 right-0"></div>
                        <svg class="w-16 h-16 text-slate-300 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ALUR KERJA (Minimalist Horizontal) -->
    <section id="cara-kerja" class="py-24 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div>
                    <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">Cara Kerja</h2>
                    <p class="text-slate-500 text-lg mt-2">Tiga langkah menuju layanan kesehatan yang lebih baik.</p>
                </div>
                <a href="{{ route('register') }}" class="font-bold text-teal-600 hover:text-teal-700 flex items-center gap-2">
                    Mulai Sekarang <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                <!-- Connecting Line (Desktop Only) -->
                <div class="hidden md:block absolute top-8 left-[16%] right-[16%] h-0.5 bg-gradient-to-r from-slate-200 via-teal-200 to-slate-200 z-0"></div>

                <!-- Step 1 -->
                <div class="relative z-10 group">
                    <div class="w-16 h-16 bg-white border-2 border-slate-200 rounded-2xl flex items-center justify-center text-xl font-bold text-slate-400 mb-6 group-hover:border-teal-500 group-hover:text-teal-600 group-hover:bg-teal-50 transition-all shadow-sm">
                        01
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-3">Registrasi Akun</h3>
                    <p class="text-slate-500 leading-relaxed">Daftarkan diri Anda dalam 1 menit. Data terjamin aman dan hanya digunakan untuk keperluan medis.</p>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 group">
                    <div class="w-16 h-16 bg-white border-2 border-slate-200 rounded-2xl flex items-center justify-center text-xl font-bold text-slate-400 mb-6 group-hover:border-teal-500 group-hover:text-teal-600 group-hover:bg-teal-50 transition-all shadow-sm">
                        02
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-3">Pilih & Antre</h3>
                    <p class="text-slate-500 leading-relaxed">Cek jadwal dokter yang tersedia, lalu klik ambil antrean. Anda akan langsung mendapat nomor urut.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 group">
                    <div class="w-16 h-16 bg-white border-2 border-slate-200 rounded-2xl flex items-center justify-center text-xl font-bold text-slate-400 mb-6 group-hover:border-teal-500 group-hover:text-teal-600 group-hover:bg-teal-50 transition-all shadow-sm">
                        03
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-3">Datang & Pulang</h3>
                    <p class="text-slate-500 leading-relaxed">Datang ke klinik sesaat sebelum giliran dipanggil. Selesai diperiksa, riwayat langsung terkirim ke HP Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start gap-12 mb-16">
                <div class="max-w-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-teal-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-teal-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m0 10V4m-4 4h4m-4 4h4" />
                            </svg>
                        </div>
                        <span class="text-2xl font-extrabold tracking-tight text-white">Klinik<span class="text-teal-400">Digital</span></span>
                    </div>
                    <p class="text-slate-400 leading-relaxed">Membawa fasilitas kesehatan ke dalam genggaman Anda. Praktis, cepat, dan transparan.</p>
                </div>
                
                <div class="flex gap-16">
                    <div>
                        <h4 class="text-white font-bold mb-6 tracking-wider">NAVIGASI</h4>
                        <div class="flex flex-col gap-4">
                            <a href="#" class="text-slate-400 hover:text-white transition-colors">Beranda</a>
                            <a href="{{ route('about') }}" class="text-slate-400 hover:text-white transition-colors">Tentang Kami</a>
                            <a href="{{ route('jadwal') }}" class="text-slate-400 hover:text-white transition-colors">Jadwal Praktik</a>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-6 tracking-wider">AKSES</h4>
                        <div class="flex flex-col gap-4">
                            <a href="{{ route('login') }}" class="text-slate-400 hover:text-white transition-colors">Login Akun</a>
                            <a href="{{ route('register') }}" class="text-slate-400 hover:text-white transition-colors">Daftar Pasien Baru</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-500 text-sm font-medium">© 2026 Klinik Digital. Platform by YourName.</p>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-slate-400 text-sm font-medium">Sistem Operasional Aktif</span>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
