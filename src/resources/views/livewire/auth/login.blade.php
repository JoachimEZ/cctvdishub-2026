<div class="relative min-h-screen w-full flex items-center justify-center p-4 bg-dishub-dark overflow-hidden">
    <!-- Premium Gradient Background -->
    <div class="absolute inset-0 z-0">
        <!-- Base dark gradient -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#0f172a] via-[#050914] to-[#02040A]"></div>
        
        <!-- Subtle Ambient Glows -->
        <div class="absolute top-[-10%] left-[20%] w-[40%] h-[40%] bg-dishub-blue/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[10%] w-[30%] h-[30%] bg-dishub-yellow/5 rounded-full blur-[100px] pointer-events-none"></div>
    </div>

    <!-- Login Container -->
    <div class="relative z-20 w-full max-w-[26rem]">
        
        <!-- Header -->
        <div class="text-center mb-10 flex flex-col items-center">
            <h1 class="text-2xl font-bold text-white tracking-wide mb-1.5">Sistem ATCS Dishub</h1>
            <p class="text-sm text-slate-400">Pusat Kendali Lalu Lintas Terpadu</p>
        </div>

        <!-- Card -->
        <div class="bg-slate-900/40 backdrop-blur-xl rounded-2xl p-8 border border-slate-700/50 shadow-2xl relative">
            
            <div class="flex justify-between items-center mb-8">
                <div class="flex items-center space-x-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-dishub-green opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-dishub-green"></span>
                    </span>
                    <span class="text-xs font-semibold text-dishub-green tracking-wide">SECURE CONNECTION</span>
                </div>
                <div class="text-xs font-mono text-slate-400 font-medium tracking-widest" id="login-clock">{{ now()->format('H:i:s') }}</div>
            </div>

            <form wire:submit.prevent="login" class="space-y-6">
                <!-- NIK (Username) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Nomor Induk Kependudukan (NIK)</label>
                    <div class="relative group/input">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-dishub-yellow transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" wire:model="nik" class="w-full bg-slate-950/50 border border-slate-700 text-slate-200 text-sm rounded-xl pl-[4.5rem] pr-5 py-4 focus:outline-none focus:ring-1 focus:ring-dishub-yellow focus:border-dishub-yellow transition-all placeholder-slate-500 shadow-inner" required placeholder="Masukkan NIK">
                    </div>
                    @error('nik') <span class="text-red-400 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Kata Sandi</label>
                    <div class="relative group/input">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-dishub-yellow transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" wire:model="password" class="w-full bg-slate-950/50 border border-slate-700 text-slate-200 text-sm rounded-xl pl-[4.5rem] pr-5 py-4 focus:outline-none focus:ring-1 focus:ring-dishub-yellow focus:border-dishub-yellow transition-all placeholder-slate-500 shadow-inner" required placeholder="••••••••">
                    </div>
                    @error('password') <span class="text-red-400 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center group/check cursor-pointer">
                        <div class="relative flex items-center justify-center w-4 h-4 rounded border border-slate-600 bg-slate-950/50 group-hover/check:border-dishub-yellow transition-colors">
                            <input type="checkbox" wire:model="remember" class="opacity-0 absolute inset-0 cursor-pointer peer">
                            <svg class="w-3 h-3 text-dishub-yellow opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-slate-400 ml-3 group-hover/check:text-slate-300 transition-colors">Ingat sesi saya</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-dishub-yellow text-dishub-dark hover:bg-[#FACC15] py-3.5 rounded-xl text-sm font-bold tracking-wide transition-all duration-300 flex justify-center items-center group shadow-lg shadow-dishub-yellow/20">
                        <span>Masuk Sistem</span>
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <p class="text-xs text-slate-500">
                    Akses Dibatasi Untuk Petugas Resmi<br>
                    <a href="/register" class="text-dishub-yellow hover:text-white transition-colors mt-1.5 inline-block font-medium">Permintaan Akses Akun</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Login Clock Script -->
    <script>
        function updateLoginClock() {
            const clockEl = document.getElementById('login-clock');
            if(clockEl) {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                clockEl.textContent = `${hours}:${minutes}:${seconds}`;
            }
        }
        setInterval(updateLoginClock, 1000);
    </script>
</div>
