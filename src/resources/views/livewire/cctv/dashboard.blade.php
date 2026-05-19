<div class="w-full">
    
    <!-- Page Header -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">TRAFFIC MONITORING DASHBOARD</h1>
            <p class="text-sm text-slate-400">Pusat Kendali Sistem ATCS (Area Traffic Control System) Wilayah DKI Jakarta</p>
        </div>
        
        <!-- Search Bar -->
        <div class="w-full md:w-96 relative group">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-slate-500 group-focus-within:text-dishub-yellow transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input wire:model.live="search" type="text" placeholder="Cari nama jalan, simpang, atau ID kamera..." class="w-full bg-slate-900 border border-slate-700 rounded-lg pl-10 pr-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all duration-300 focus:outline-none focus:ring-1 focus:ring-dishub-yellow focus:border-dishub-yellow placeholder-slate-500">
        </div>
    </div>

    <!-- STATS ROW -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Stat 1 -->
        <div class="glass-panel p-5 rounded-xl border border-slate-700/50 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-dishub-blue/10 rounded-full blur-2xl -mr-10 -mt-10 transition-all group-hover:bg-dishub-blue/20"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-mono text-slate-400 uppercase tracking-widest mb-1">Total Kamera</p>
                    <h3 class="text-3xl font-bold text-white tracking-tight">{{ count($cctvs) }}</h3>
                </div>
                <div class="w-10 h-10 rounded-lg bg-dishub-blue/20 flex items-center justify-center text-dishub-blue border border-dishub-blue/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Stat 2 -->
        <div class="glass-panel p-5 rounded-xl border border-slate-700/50 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-dishub-green/10 rounded-full blur-2xl -mr-10 -mt-10 transition-all group-hover:bg-dishub-green/20"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-mono text-slate-400 uppercase tracking-widest mb-1">Kamera Online</p>
                    <h3 class="text-3xl font-bold text-white tracking-tight">{{ count($cctvs) }}</h3>
                </div>
                <div class="w-10 h-10 rounded-lg bg-dishub-green/20 flex items-center justify-center text-dishub-green border border-dishub-green/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="mt-3 w-full bg-slate-800 rounded-full h-1.5">
                <div class="bg-dishub-green h-1.5 rounded-full" style="width: 100%"></div>
            </div>
        </div>

        <!-- Stat 3 -->
        <div class="glass-panel p-5 rounded-xl border border-slate-700/50 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-dishub-red/10 rounded-full blur-2xl -mr-10 -mt-10 transition-all group-hover:bg-dishub-red/20"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-mono text-slate-400 uppercase tracking-widest mb-1">Titik Rawan</p>
                    <h3 class="text-3xl font-bold text-white tracking-tight">4</h3>
                </div>
                <div class="w-10 h-10 rounded-lg bg-dishub-red/20 flex items-center justify-center text-dishub-red border border-dishub-red/30 animate-pulse">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Stat 4 -->
        <div class="glass-panel p-5 rounded-xl border border-slate-700/50 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-dishub-yellow/10 rounded-full blur-2xl -mr-10 -mt-10 transition-all group-hover:bg-dishub-yellow/20"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-mono text-slate-400 uppercase tracking-widest mb-1">Volume Kendaraan</p>
                    <h3 class="text-3xl font-bold text-white tracking-tight">12.4K<span class="text-sm text-dishub-green font-medium ml-2">↑ 8%</span></h3>
                </div>
                <div class="w-10 h-10 rounded-lg bg-dishub-yellow/20 flex items-center justify-center text-dishub-yellow border border-dishub-yellow/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN GRID (Map & Traffic Analytics) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        <!-- Interactive Map Placeholder -->
        <div class="lg:col-span-2 glass-panel rounded-xl border border-slate-700/50 overflow-hidden flex flex-col h-[400px]">
            <div class="px-4 py-3 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-dishub-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    <h3 class="text-xs font-bold text-white tracking-wider uppercase">Live Mapping / Heatmap</h3>
                </div>
                <div class="flex space-x-2">
                    <span class="px-2 py-0.5 rounded text-[0.65rem] font-bold bg-dishub-green/20 text-dishub-green border border-dishub-green/30">ANCAR LALU LINTAS</span>
                </div>
            </div>
            <!-- Map Image Placeholder (Since we don't have actual leaflet setup yet) -->
            <div class="relative flex-1 bg-slate-900 w-full overflow-hidden">
                <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=2074&auto=format&fit=crop" class="w-full h-full object-cover opacity-40 mix-blend-luminosity grayscale" alt="Map">
                <!-- Overlay Interface -->
                <div class="absolute inset-0 bg-dishub-navy/60 pointer-events-none"></div>
                <!-- Simulated Map Markers -->
                <div class="absolute top-[40%] left-[30%] w-4 h-4 rounded-full bg-dishub-green shadow-[0_0_15px_#10B981] animate-pulse"></div>
                <div class="absolute top-[60%] left-[50%] w-4 h-4 rounded-full bg-dishub-yellow shadow-[0_0_15px_#FBBF24]"></div>
                <div class="absolute top-[35%] left-[65%] w-4 h-4 rounded-full bg-dishub-red shadow-[0_0_15px_#EF4444] animate-pulse"></div>
                <div class="absolute top-[50%] left-[20%] w-4 h-4 rounded-full bg-dishub-green shadow-[0_0_15px_#10B981]"></div>
                <div class="absolute top-[25%] left-[45%] w-4 h-4 rounded-full bg-dishub-green shadow-[0_0_15px_#10B981]"></div>
                
                <!-- Overlay HUD -->
                <div class="absolute bottom-4 left-4 glass-panel px-3 py-2 border border-slate-700/50 rounded flex flex-col space-y-1">
                    <div class="flex items-center space-x-2 text-[0.65rem] font-mono"><span class="w-2 h-2 rounded-full bg-dishub-green"></span><span class="text-slate-300">Lancar</span></div>
                    <div class="flex items-center space-x-2 text-[0.65rem] font-mono"><span class="w-2 h-2 rounded-full bg-dishub-yellow"></span><span class="text-slate-300">Padat Merayap</span></div>
                    <div class="flex items-center space-x-2 text-[0.65rem] font-mono"><span class="w-2 h-2 rounded-full bg-dishub-red"></span><span class="text-slate-300">Macet Total</span></div>
                </div>
            </div>
        </div>

        <!-- Traffic Analytics Chart Placeholder -->
        <div class="glass-panel rounded-xl border border-slate-700/50 flex flex-col h-[400px]">
            <div class="px-4 py-3 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-dishub-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                    <h3 class="text-xs font-bold text-white tracking-wider uppercase">Volume Lalu Lintas</h3>
                </div>
            </div>
            <div class="flex-1 p-5 flex flex-col justify-end relative">
                <!-- Simulated Bar Chart -->
                <div class="flex justify-between items-end h-full space-x-2 mt-4 z-10 pb-6 border-b border-slate-700">
                    <div class="w-full bg-slate-700/50 rounded-t-sm h-[30%] hover:bg-dishub-blue transition-colors relative group"><span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[0.6rem] opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 px-1 rounded">2.1k</span></div>
                    <div class="w-full bg-slate-700/50 rounded-t-sm h-[45%] hover:bg-dishub-blue transition-colors relative group"><span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[0.6rem] opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 px-1 rounded">3.2k</span></div>
                    <div class="w-full bg-slate-700/50 rounded-t-sm h-[20%] hover:bg-dishub-blue transition-colors relative group"><span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[0.6rem] opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 px-1 rounded">1.4k</span></div>
                    <div class="w-full bg-slate-700/50 rounded-t-sm h-[60%] hover:bg-dishub-blue transition-colors relative group"><span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[0.6rem] opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 px-1 rounded">4.5k</span></div>
                    <div class="w-full bg-dishub-yellow rounded-t-sm h-[90%] hover:bg-dishub-yellow/80 transition-colors shadow-[0_0_10px_rgba(251,191,36,0.3)] relative group"><span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[0.6rem] font-bold text-dishub-yellow opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 px-1 rounded">6.8k</span></div>
                    <div class="w-full bg-slate-700/50 rounded-t-sm h-[50%] hover:bg-dishub-blue transition-colors relative group"><span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[0.6rem] opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 px-1 rounded">3.8k</span></div>
                    <div class="w-full bg-slate-700/50 rounded-t-sm h-[35%] hover:bg-dishub-blue transition-colors relative group"><span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[0.6rem] opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 px-1 rounded">2.6k</span></div>
                </div>
                <div class="flex justify-between items-center mt-2 text-[0.6rem] text-slate-500 font-mono">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span class="text-dishub-yellow font-bold">Jum</span><span>Sab</span><span>Min</span>
                </div>
                
                <!-- HUD Details -->
                <div class="absolute top-4 right-4 text-right">
                    <p class="text-[0.6rem] text-slate-500 font-mono uppercase tracking-widest mb-1">Puncak Kemacetan</p>
                    <p class="text-sm font-bold text-white">Jumat, 17:00 WIB</p>
                </div>
            </div>
        </div>

    </div>

    <!-- CCTV GRID MONITORING SECTION -->
    <div class="glass-panel rounded-xl border border-slate-700/50 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/80">
            <div class="flex items-center space-x-3">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                <h3 class="text-sm font-bold text-white tracking-wider uppercase">Live Camera Feeds</h3>
                <span class="bg-slate-800 text-slate-300 text-xs px-2 py-0.5 rounded-full font-mono">{{ count($cctvs) }} Streams</span>
            </div>
            
            <!-- View Controls -->
            <div class="flex items-center space-x-2">
                <button class="p-1.5 rounded bg-slate-800 text-white border border-slate-600 hover:bg-slate-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                </button>
                <button class="p-1.5 rounded bg-transparent text-slate-500 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>

        <div class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse($cctvs as $cctv)
                    <div class="group flex flex-col cursor-pointer bg-slate-900 border border-slate-700 hover:border-dishub-yellow/50 rounded-lg overflow-hidden transition-all duration-300" wire:click="viewStream({{ $cctv->id }})">
                        <!-- Video Thumbnail Area -->
                        <div class="relative bg-black aspect-[4/3] w-full overflow-hidden">
                            <!-- Image Placeholder -->
                            <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover opacity-70 group-hover:scale-105 group-hover:opacity-100 transition-all duration-700 ease-out" alt="CCTV View">
                            
                            <!-- ATCS Overlay Frame -->
                            <div class="absolute inset-0 border border-white/5 pointer-events-none z-10 group-hover:border-dishub-yellow/30 transition-colors"></div>
                            
                            <!-- Crosshairs -->
                            <div class="absolute top-2 left-2 w-2 h-2 border-t border-l border-white/30 pointer-events-none"></div>
                            <div class="absolute top-2 right-2 w-2 h-2 border-t border-r border-white/30 pointer-events-none"></div>
                            <div class="absolute bottom-2 left-2 w-2 h-2 border-b border-l border-white/30 pointer-events-none"></div>
                            <div class="absolute bottom-2 right-2 w-2 h-2 border-b border-r border-white/30 pointer-events-none"></div>

                            <!-- Play Overlay -->
                            <div class="absolute inset-0 bg-dishub-dark/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center z-20">
                                <div class="w-10 h-10 rounded-full border-2 border-dishub-yellow text-dishub-yellow flex items-center justify-center transform scale-90 group-hover:scale-100 transition-all duration-300 bg-black/50 backdrop-blur-sm">
                                    <svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
                                </div>
                            </div>

                            <!-- HUD Elements inside video -->
                            <div class="absolute top-2 left-2 z-20 flex items-center bg-black/60 backdrop-blur-sm px-1.5 py-0.5 rounded shadow-sm border border-white/10">
                                <span class="w-1.5 h-1.5 rounded-full bg-dishub-green animate-pulse mr-1.5"></span>
                                <span class="text-[0.55rem] font-bold text-white uppercase tracking-widest font-mono">REC</span>
                            </div>
                            
                            <div class="absolute bottom-2 right-2 z-20">
                                <span class="text-[0.55rem] font-bold text-white/80 uppercase tracking-widest font-mono bg-black/60 backdrop-blur-sm px-1.5 py-0.5 rounded">CH-{{ str_pad($cctv->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                        
                        <!-- Info Section -->
                        <div class="p-3">
                            <h3 class="text-xs font-bold text-white mb-1 group-hover:text-dishub-yellow transition-colors truncate uppercase tracking-wide">{{ $cctv->name }}</h3>
                            <div class="flex items-start text-slate-500">
                                <svg class="w-3.5 h-3.5 mt-0.5 mr-1.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                <p class="text-[0.65rem] line-clamp-1 font-mono tracking-wide">{{ $cctv->location ?? 'Lokasi tidak diketahui' }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 flex flex-col items-center justify-center text-center bg-slate-900 border border-slate-800 rounded-lg border-dashed">
                        <div class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center mb-4 border border-slate-700">
                            <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-sm font-bold text-white mb-1 tracking-wider uppercase">TIDAK ADA DATA KAMERA</h3>
                        <p class="text-slate-500 text-xs font-mono">Gunakan fitur Manajemen Kamera untuk menambah data.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Video Modal overlay (Command Center Style) -->
    @if($activeCctv)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-dishub-navy/95 backdrop-blur-xl">
            <div class="w-full max-w-6xl bg-black rounded-xl shadow-2xl overflow-hidden flex flex-col border border-slate-700 transform transition-all">
                
                <!-- Modal Header -->
                <div class="flex justify-between items-center px-4 py-3 bg-slate-900 border-b border-slate-800">
                    <div class="flex items-center space-x-3">
                        <div class="w-2.5 h-2.5 rounded-full bg-dishub-green animate-pulse shadow-[0_0_8px_rgba(16,185,129,0.6)]"></div>
                        <h3 class="text-xs font-bold text-white tracking-widest uppercase font-mono">{{ $activeCctv->name }} <span class="text-slate-500 ml-2">// LIVE FEED</span></h3>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-xs font-mono text-dishub-yellow" id="modal-clock">{{ now()->format('H:i:s') }}</span>
                        <button wire:click="closeStream" class="text-slate-500 hover:text-dishub-red transition-colors p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>
                
                <!-- Video Container -->
                <div class="bg-black aspect-video w-full relative group">
                    <video controls autoplay class="w-full h-full object-contain">
                        <source src="{{ $activeCctv->stream_url }}" type="application/x-mpegURL">
                        <source src="{{ $activeCctv->stream_url }}" type="video/mp4">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-500 text-sm font-mono bg-slate-900">
                            <svg class="w-10 h-10 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            STREAM_NOT_SUPPORTED_OR_OFFLINE
                        </div>
                    </video>
                    
                    <!-- HUD Elements -->
                    <div class="absolute top-6 left-6 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="text-[0.65rem] font-mono text-white/80 mb-1 tracking-widest bg-black/50 px-2 py-0.5 rounded backdrop-blur">REC // {{ now()->format('Y-m-d') }}</div>
                        <div class="text-[0.65rem] font-mono text-white/80 tracking-widest bg-black/50 px-2 py-0.5 rounded backdrop-blur inline-block">CH: {{ str_pad($activeCctv->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="px-4 py-3 bg-slate-900 flex justify-between items-center text-slate-400 border-t border-slate-800">
                    <div class="flex items-center text-xs font-mono">
                        <svg class="w-4 h-4 text-slate-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        <span>COORDINATES: <span class="text-white ml-1">{{ $activeCctv->location }}</span></span>
                    </div>
                    <div class="flex space-x-3">
                        <span class="text-[0.65rem] font-mono font-bold text-white bg-slate-800 px-2 py-1 rounded border border-slate-700 hover:border-dishub-yellow cursor-pointer transition-colors">1080P</span>
                        <span class="text-[0.65rem] font-mono font-bold text-white bg-slate-800 px-2 py-1 rounded border border-slate-700 hover:border-dishub-yellow cursor-pointer transition-colors">PTZ CONTROL</span>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
            // Modal clock
            function updateModalClock() {
                const clockEl = document.getElementById('modal-clock');
                if(clockEl) {
                    const now = new Date();
                    clockEl.textContent = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0') + ':' + String(now.getSeconds()).padStart(2, '0');
                }
            }
            setInterval(updateModalClock, 1000);
        </script>
    @endif
</div>
