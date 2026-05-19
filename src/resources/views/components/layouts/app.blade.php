<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Jakarta Smart City - Public CCTV' }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC; /* slate-50 */
            color: #334155; /* slate-700 */
        }
        
        /* Clean scrollbar for public site */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F9; /* slate-100 */
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1; /* slate-300 */
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8; /* slate-400 */
        }
    </style>
</head>
<body class="antialiased selection:bg-dishub-blue selection:text-white flex flex-col min-h-screen">
    
    @if(!request()->routeIs('login') && !request()->routeIs('register'))
    <!-- PUBLIC NAVIGATION BAR -->
    <nav class="bg-dishub-navy sticky top-0 z-50 border-b border-slate-800 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 rounded-lg bg-dishub-blue flex items-center justify-center shadow-lg shadow-dishub-blue/20 group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="flex flex-col">
                            <h1 class="text-white font-bold text-lg leading-tight tracking-tight">Dishub<span class="text-dishub-blue">Live</span></h1>
                            <p class="text-[0.65rem] text-slate-400 font-medium tracking-widest uppercase">Jakarta Smart City</p>
                        </div>
                    </a>
                    
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex ml-10 space-x-1">
                        <a href="/cctv" class="px-4 py-2 rounded-md text-sm font-medium {{ request()->is('cctv*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/50 hover:text-white' }} transition-colors">
                            CCTV Maps
                        </a>
                        <a href="/map" class="px-4 py-2 rounded-md text-sm font-medium {{ request()->is('map*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/50 hover:text-white' }} transition-colors">
                            Interactive Map
                        </a>
                        <a href="#" class="px-4 py-2 rounded-md text-sm font-medium text-slate-300 hover:bg-slate-800/50 hover:text-white transition-colors">
                            Informasi Lalu Lintas
                        </a>
                    </div>
                </div>

                <!-- Right Side (Auth / Admin) -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <a href="/admin" class="text-sm font-medium text-slate-300 hover:text-white flex items-center transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Admin Panel
                        </a>
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium bg-slate-800 text-white px-4 py-2 rounded-md hover:bg-slate-700 transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="/login" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Petugas Login</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button type="button" class="text-slate-300 hover:text-white p-2" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- PUBLIC MAIN CONTENT -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>
    
    <!-- PUBLIC FOOTER -->
    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center space-x-3 mb-4 md:mb-0">
                <div class="w-8 h-8 rounded bg-dishub-navy flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-900">Dinas Perhubungan Provinsi DKI Jakarta</p>
                    <p class="text-xs text-slate-500">Memberikan pelayanan transportasi yang cerdas dan terintegrasi.</p>
                </div>
            </div>
            <p class="text-xs text-slate-500">&copy; {{ date('Y') }} Jakarta Smart City. All rights reserved.</p>
        </div>
    </footer>
    
    @else
    <!-- GUEST / AUTH LAYOUT (For Login page) -->
    <main class="w-full h-screen overflow-hidden bg-slate-50">
        {{ $slot }}
    </main>
    @endif

    @livewireScripts
</body>
</html>
