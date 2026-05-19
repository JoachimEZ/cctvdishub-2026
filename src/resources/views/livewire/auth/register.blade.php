<div class="min-h-screen flex w-full -mt-20"> <!-- -mt-20 to counteract the pt-20 in app.blade.php -->
    
    <!-- Left Panel: Form -->
    <div class="w-full lg:w-[60%] flex items-center justify-center p-8 sm:p-12 lg:p-16 xl:p-24 bg-[var(--bg-color)] order-2 lg:order-1 relative overflow-y-auto">
        <div class="w-full max-w-2xl mt-20 lg:mt-0">
            <div class="mb-12">
                <h3 class="text-3xl font-semibold text-stone-900 tracking-tight mb-3">Pendaftaran Akun</h3>
                <p class="text-stone-500 text-sm leading-relaxed max-w-md">Lengkapi data diri Anda sesuai dengan identitas resmi untuk mendapatkan akses ke layanan pantauan lalu lintas terpadu.</p>
            </div>

            <form wire:submit.prevent="register" class="space-y-10">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- NIK Field -->
                    <div class="relative group">
                        <input type="text" wire:model="nik" id="reg_nik" class="aesthetic-input w-full py-3 text-base" placeholder=" " required>
                        <label for="reg_nik" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                            Nomor Induk Kependudukan (NIK)
                        </label>
                        @error('nik') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- KK Field -->
                    <div class="relative group">
                        <input type="text" wire:model="no_kk" id="reg_kk" class="aesthetic-input w-full py-3 text-base" placeholder=" " required>
                        <label for="reg_kk" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                            Nomor Kartu Keluarga (KK)
                        </label>
                        @error('no_kk') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Name Field -->
                <div class="relative group">
                    <input type="text" wire:model="name" id="reg_name" class="aesthetic-input w-full py-3 text-base" placeholder=" " required>
                    <label for="reg_name" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                        Nama Lengkap (Sesuai KTP)
                    </label>
                    @error('name') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Gender Field -->
                    <div class="relative group">
                        <select wire:model="gender" id="reg_gender" class="aesthetic-input appearance-none w-full py-3 text-base bg-transparent relative z-10" required>
                            <option value="" disabled selected class="text-stone-400"></option>
                            <option value="Laki-laki" class="text-stone-900 bg-stone-50">Laki-laki</option>
                            <option value="Perempuan" class="text-stone-900 bg-stone-50">Perempuan</option>
                        </select>
                        <label for="reg_gender" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 {{ $gender ? '-top-4 text-xs text-stone-800' : '' }}">
                            Jenis Kelamin
                        </label>
                        <div class="pointer-events-none absolute right-0 top-4 text-stone-400 z-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        @error('gender') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Birth Date Field -->
                    <div class="relative group">
                        <input type="date" wire:model="birth_date" id="reg_birth" class="aesthetic-input w-full py-3 text-base text-stone-800 bg-transparent relative z-10" required>
                        <label for="reg_birth" class="absolute left-0 -top-4 text-xs text-stone-800 transition-all duration-300 pointer-events-none">
                            Tanggal Lahir
                        </label>
                        @error('birth_date') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Phone Field -->
                    <div class="relative group">
                        <input type="text" wire:model="phone" id="reg_phone" class="aesthetic-input w-full py-3 text-base" placeholder=" " required>
                        <label for="reg_phone" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                            Nomor WhatsApp
                        </label>
                        @error('phone') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="relative group">
                        <input type="email" wire:model="email" id="reg_email" class="aesthetic-input w-full py-3 text-base" placeholder=" " required>
                        <label for="reg_email" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                            Alamat Email
                        </label>
                        @error('email') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Address Field -->
                <div class="relative group">
                    <textarea wire:model="address" id="reg_address" class="aesthetic-input w-full py-3 text-base resize-none" rows="2" placeholder=" " required></textarea>
                    <label for="reg_address" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                        Alamat Domisili
                    </label>
                    @error('address') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Password Field -->
                    <div class="relative group">
                        <input type="password" wire:model="password" id="reg_password" class="aesthetic-input w-full py-3 text-base" placeholder=" " required>
                        <label for="reg_password" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                            Kata Sandi Baru
                        </label>
                        @error('password') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="relative group">
                        <input type="password" wire:model="password_confirmation" id="reg_password_confirmation" class="aesthetic-input w-full py-3 text-base" placeholder=" " required>
                        <label for="reg_password_confirmation" class="absolute left-0 top-3 text-stone-400 text-base transition-all duration-300 pointer-events-none group-focus-within:-top-4 group-focus-within:text-xs group-focus-within:text-stone-800 [&:not(:placeholder-shown)]:-top-4 [&:not(:placeholder-shown)]:text-xs [&:not(:placeholder-shown)]:text-stone-800">
                            Konfirmasi Sandi
                        </label>
                    </div>
                </div>

                <div class="pt-8">
                    <button type="submit" class="w-full bg-stone-900 text-white py-4 rounded-xl text-sm font-semibold tracking-wide hover:bg-stone-800 active:scale-[0.98] transition-all duration-300 flex justify-center items-center group">
                        <span>Buat Akun</span>
                        <svg class="w-4 h-4 ml-2 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>

            <div class="mt-12 text-center pb-8 lg:pb-0">
                <p class="text-xs text-stone-500 font-medium">
                    Sudah terdaftar di sistem? 
                    <a href="/login" class="text-stone-900 font-semibold ml-1 border-b border-stone-300 hover:border-stone-900 transition-colors pb-0.5">Masuk kembali</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Right Panel: Image (Displays on the right for register to differentiate from login) -->
    <div class="hidden lg:flex w-[40%] relative bg-stone-900 text-stone-100 flex-col justify-end p-16 overflow-hidden order-1 lg:order-2">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-gradient-to-t from-stone-900 via-stone-800/80 to-stone-900/40 opacity-90 z-10"></div>
            <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?q=80&w=2070&auto=format&fit=crop" alt="City Traffic Flow" class="object-cover w-full h-full opacity-40 mix-blend-luminosity">
        </div>
        
        <div class="relative z-10">
            <div class="h-px w-12 bg-amber-500 mb-6"></div>
            <h2 class="text-4xl font-medium leading-[1.1] tracking-tight mb-4" style="font-family: 'Instrument Serif', serif;">Terhubung <br>dengan <i class="text-amber-400">kota Anda</i>.</h2>
            <p class="text-stone-400 text-sm leading-relaxed max-w-sm">Registrasi sekali untuk mengakses seluruh fitur layanan dan transparansi publik Dinas Perhubungan.</p>
        </div>
    </div>

</div>
