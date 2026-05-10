<!-- Global Loading Screen -->
<div id="global-loader" class="fixed inset-0 z-[9999] bg-slate-900/40 backdrop-blur-lg flex flex-col items-center justify-center transition-opacity duration-500 opacity-100">
    <div class="bg-white/90 p-8 rounded-2xl shadow-2xl flex flex-col items-center max-w-md text-center border border-white/50 backdrop-blur-xl">
        <!-- Spinner -->
        <div class="relative w-20 h-20 mb-6">
            <div class="absolute inset-0 rounded-full border-4 border-slate-200"></div>
            <div class="absolute inset-0 rounded-full border-4 border-teal-600 border-t-transparent animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center text-teal-600">
                <svg class="w-8 h-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
        </div>

        <!-- Text -->
        <h3 class="text-xl font-bold text-slate-800 tracking-tight mb-2">Memuat Sistem...</h3>
        
        <!-- Quote -->
        <div class="mt-4 pt-4 border-t border-slate-200/60">
            <p class="text-sm font-medium text-slate-600 italic">"Sebaik-baik manusia adalah yang paling bermanfaat bagi orang lain."</p>
            <p class="text-xs text-slate-400 mt-2 font-semibold tracking-wider uppercase">Memproses Data</p>
        </div>
    </div>
</div>

<script>
    // Hide loader when the page finishes loading
    window.addEventListener('load', function () {
        const loader = document.getElementById('global-loader');
        if (loader) {
            loader.classList.remove('opacity-100');
            loader.classList.add('opacity-0');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500); // Wait for transition to complete
        }
    });

    // Optional: Show loader before leaving the page (for a smoother transition)
    window.addEventListener('beforeunload', function () {
        const loader = document.getElementById('global-loader');
        if (loader) {
            loader.style.display = 'flex';
            // slight delay to allow display: flex to apply before opacity transition
            setTimeout(() => {
                loader.classList.remove('opacity-0');
                loader.classList.add('opacity-100');
            }, 10);
        }
    });
</script>
