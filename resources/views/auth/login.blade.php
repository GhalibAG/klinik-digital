<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Klinik Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>

<body class="bg-white">

    <div class="flex flex-col md:flex-row min-h-screen">

        <!-- Sisi Kiri: Visual -->
        <div class="md:w-1/2 relative flex flex-col justify-center items-center p-12 min-h-[30vh] md:min-h-screen">
            <div
                class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80')] bg-cover bg-center">
            </div>
            <div class="absolute inset-0 bg-teal-500/90 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-teal-600/80"></div>

            <div class="relative z-10 text-center text-white">
                <div
                    class="w-16 h-16 border-2 border-white/50 rounded-full flex items-center justify-center mx-auto mb-6 bg-white/10 backdrop-blur-sm">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight">Sistem Klinik Digital</h1>
                <p class="text-teal-50 font-medium md:text-lg">Masuk untuk melanjutkan akses layanan kesehatan Anda</p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="md:w-1/2 flex items-center justify-center p-8 md:p-16 bg-white">
            <div class="w-full max-w-md">
                <h2 class="text-3xl font-bold text-slate-800 mb-2">Selamat Datang</h2>
                <p class="text-slate-500 font-medium mb-8">Silakan masuk menggunakan email dan password Anda.</p>

                @if (session('success'))
                    <div class="mb-6 p-4 bg-teal-50 text-teal-700 rounded-xl text-sm font-semibold border border-teal-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-xl text-sm font-semibold border border-red-100">
                        Email atau password yang Anda masukkan salah.
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                        <input type="email" name="email" required placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all placeholder:text-slate-400">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <!-- ID password dan onclick togglePassword -->
                            <input type="password" name="password" id="login-password" required placeholder="••••••••"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all placeholder:text-slate-400 tracking-widest">

                            <button type="button" onclick="toggleLoginPassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-teal-600 focus:outline-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#f97316] text-white py-3.5 rounded-xl font-bold shadow-md hover:bg-[#ea580c] transition-all mt-4">
                        Masuk
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-slate-500 text-sm font-medium">Belum punya akun?
                        <a href="{{ route('register') }}" class="text-teal-600 font-bold hover:underline">Daftar
                            Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Show/Hide Password untuk Login -->
    <script>
        function toggleLoginPassword() {
            const passwordInput = document.getElementById('login-password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordInput.classList.remove('tracking-widest');
            } else {
                passwordInput.type = 'password';
                passwordInput.classList.add('tracking-widest');
            }
        }
    </script>

</body>

</html>
