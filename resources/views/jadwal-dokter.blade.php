<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Dokter - Klinik Digital</title>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m0 10V4m-4 4h4m-4 4h4" />
                    </svg>
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-slate-900">Klinik<span class="text-teal-600">Digital</span></span>
            </a>

            <!-- Menu Tengah -->
            <div class="hidden md:flex items-center gap-10">
                <a href="{{ route('home') }}" class="font-medium text-slate-600 hover:text-teal-600 transition-colors">Beranda</a>
                <a href="{{ route('about') }}" class="font-medium text-slate-600 hover:text-teal-600 transition-colors">Tentang Kami</a>
                <a href="{{ route('jadwal') }}" class="font-bold text-teal-600 relative after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-0.5 after:bg-teal-600">Jadwal Praktik</a>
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
    <main class="pt-28 pb-24">
        <div class="max-w-5xl mx-auto px-6">
            
            <div class="text-center mb-12">
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900 mb-4">Jadwal Praktik Dokter</h1>
                <p class="text-lg text-slate-500 font-medium max-w-2xl mx-auto">Silakan pilih tanggal untuk melihat ketersediaan jadwal dokter dan jumlah antrean yang sedang berjalan hari itu.</p>
            </div>

            <!-- Filter Tanggal -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Filter Jadwal</h3>
                        <p class="text-xs text-slate-500 font-medium">Cek jadwal untuk hari tertentu</p>
                    </div>
                </div>

                <form action="{{ route('jadwal') }}" method="GET" class="flex gap-3 w-full md:w-auto">
                    <input type="date" name="tanggal" value="{{ $tanggal }}" required class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-teal-600 focus:border-teal-600 outline-none w-full md:w-48 font-medium text-slate-700">
                    <button type="submit" class="bg-teal-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-teal-700 transition-colors shadow-sm">Cari</button>
                </form>
            </div>

            <!-- Daftar Dokter -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($doctors as $doctor)
                <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-teal-200 transition-all group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-[4rem] -mr-8 -mt-8 z-0"></div>
                    
                    <div class="relative z-10 flex items-start gap-6">
                        <div class="w-16 h-16 bg-teal-100 text-teal-600 rounded-2xl flex items-center justify-center shrink-0">
                            <span class="text-2xl font-extrabold">{{ substr($doctor['nama'], strpos($doctor['nama'], ' ') ? strpos($doctor['nama'], ' ') + 1 : 0, 1) }}</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-slate-900 mb-1 tracking-tight">{{ $doctor['nama'] }}</h3>
                            <p class="text-teal-600 font-bold text-xs uppercase tracking-widest mb-4">{{ $doctor['spesialis'] }}</p>
                            
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 text-sm font-medium text-slate-600">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Jam Praktik: {{ $doctor['jam'] }}
                                </div>
                                <div class="flex items-center gap-3 text-sm font-medium text-slate-600">
                                    <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    Terdaftar hari ini: <span class="bg-orange-100 text-orange-700 px-2.5 py-0.5 rounded-full font-bold ml-1">{{ $doctor['antrean_hari_ini'] }} Pasien</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-1 md:col-span-2 bg-white p-12 rounded-2xl text-center border border-slate-100 shadow-sm">
                    <p class="text-slate-500 font-medium">Belum ada dokter yang tersedia.</p>
                </div>
                @endforelse
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('login') }}" class="inline-block bg-[#f97316] text-white font-bold px-8 py-4 rounded-xl hover:bg-[#ea580c] transition-all shadow-lg shadow-orange-200 hover:-translate-y-0.5">Ambil Nomor Antrean</a>
            </div>

        </div>
    </main>
    
</body>
</html>
