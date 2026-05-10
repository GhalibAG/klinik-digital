<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Digital | @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-slate-800">
    @include('components.loading')

    <!-- NAVBAR (Pindahkan dari homepage ke sini biar muncul di semua page) -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="bg-teal-600 p-1.5 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <span class="text-xl font-extrabold text-teal-800 tracking-tight">Klinik Digital</span>
            </a>

            <div class="hidden md:flex items-center gap-8 font-semibold text-sm uppercase tracking-wider">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-teal-600 transition">Beranda</a>
                <a href="{{ route('jadwal') }}" class="text-slate-600 hover:text-teal-600 transition">Jadwal
                    Dokter[cite: 2]</a>
                <a href="/login"
                    class="bg-teal-600 text-white px-7 py-2.5 rounded-lg hover:bg-teal-700 shadow-lg shadow-teal-100 transition">Ambil
                    Antrean</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT AREA -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-12 mt-20 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center text-xs uppercase tracking-widest font-semibold">
            &copy; 2026 Klinik Digital. Seluruh Hak Cipta Dilindungi.[cite: 2]
        </div>
    </footer>

</body>

</html>
