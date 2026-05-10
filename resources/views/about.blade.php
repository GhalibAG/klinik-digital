<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Klinik Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- NAVBAR (Glassmorphism) -->
    <nav class="fixed w-full z-50 top-0 transition-all duration-300 bg-white/80 backdrop-blur-xl border-b border-white/20 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-teal-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-teal-500/30 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m0 10V4m-4 4h4m-4 4h4" />
                    </svg>
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-slate-900">Klinik<span class="text-teal-600">Digital</span></span>
            </a>

            <!-- Menu Tengah -->
            <div class="hidden md:flex items-center gap-10">
                <a href="{{ route('home') }}" class="font-medium text-slate-600 hover:text-teal-600 transition-colors">Beranda</a>
                <a href="{{ route('about') }}" class="font-bold text-teal-600 relative after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-0.5 after:bg-teal-600">Tentang Kami</a>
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

    <!-- CONTENT -->
    <main class="pt-32 pb-24 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-96 bg-gradient-to-b from-teal-50 to-transparent -z-10"></div>
        <div class="max-w-4xl mx-auto px-6 relative z-10">
            
            <div class="text-center mb-16">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white text-sm font-bold text-teal-600 mb-6 shadow-sm border border-slate-100">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                    </span>
                    Tentang Klinik Digital
                </span>
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-slate-900 mb-6 leading-tight">Membawa Layanan Kesehatan <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-500 to-emerald-400">ke Era Digital.</span></h1>
            </div>

            <div class="bg-white p-8 md:p-12 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 mb-12 relative overflow-hidden">
                <!-- Dekorasi -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-teal-50 rounded-full blur-3xl -mr-32 -mt-32"></div>

                <div class="relative z-10">
                    <p class="text-lg text-slate-600 leading-relaxed mb-6 font-medium">
                        Klinik Digital didirikan pada tahun 2026 dengan visi sederhana: <strong class="text-slate-800">Menghilangkan budaya antre lama</strong> yang menyita waktu pasien yang sedang sakit.
                    </p>
                    <p class="text-lg text-slate-600 leading-relaxed mb-8 font-medium">
                        Kami mengintegrasikan teknologi modern dengan layanan medis profesional untuk memberikan pengalaman berobat yang mulus. Mulai dari pemesanan nomor antrean via ponsel hingga akses riwayat medis secara real-time, kami menaruh kenyamanan dan kesehatan Anda sebagai prioritas utama.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-100">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 mb-3 flex items-center gap-2">
                                <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Misi Kami
                            </h3>
                            <p class="text-slate-500 font-medium">Memberikan akses layanan kesehatan yang cepat, transparan, dan terjangkau untuk seluruh lapisan masyarakat.</p>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 mb-3 flex items-center gap-2">
                                <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m0 10V4m-4 4h4m-4 4h4"></path></svg>
                                Fasilitas Kami
                            </h3>
                            <p class="text-slate-500 font-medium">Didukung oleh dokter spesialis berpengalaman, ruang tunggu yang nyaman, dan sistem manajemen klinik 100% digital.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center bg-gradient-to-br from-slate-900 to-slate-800 p-12 md:p-16 rounded-[2.5rem] shadow-2xl relative overflow-hidden text-white mt-16">
                <!-- Abstract blobs -->
                <div class="absolute top-0 left-0 w-64 h-64 bg-teal-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 translate-x-1/2 translate-y-1/2"></div>
                
                <div class="relative z-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-6 tracking-tight">Butuh Layanan Kesehatan Hari Ini?</h2>
                    <p class="mb-10 text-slate-400 text-lg max-w-2xl mx-auto leading-relaxed">Jangan biarkan penyakit mengganggu hari Anda. Ambil antrean sekarang tanpa harus antre fisik, dan hemat waktu Anda yang berharga.</p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-3 bg-teal-500 text-white font-bold px-8 py-4 rounded-full hover:bg-teal-400 hover:scale-105 transition-all shadow-lg shadow-teal-500/30">
                        Buat Janji Temu
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>

        </div>
    </main>
    
</body>
</html>
