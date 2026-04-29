<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased overflow-hidden">

    <div class="flex h-screen w-full selection:bg-indigo-500 selection:text-white">
        
        <!-- Sidebar -->
        <aside class="w-72 bg-gradient-to-b from-slate-900 via-indigo-950 to-slate-900 text-slate-300 flex flex-col transition-all duration-300 shadow-2xl z-20 relative overflow-hidden">
            <!-- Decorative Background Animation -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
                <div class="absolute -top-24 -left-24 w-48 h-48 bg-indigo-500/20 rounded-full mix-blend-screen filter blur-3xl animate-blob"></div>
                <div class="absolute top-1/2 -right-24 w-48 h-48 bg-purple-500/20 rounded-full mix-blend-screen filter blur-3xl animate-blob animation-delay-2000"></div>
                <div class="absolute -bottom-24 left-20 w-48 h-48 bg-pink-500/20 rounded-full mix-blend-screen filter blur-3xl animate-blob animation-delay-4000"></div>
            </div>

            <!-- Sidebar Header -->
            <div class="h-20 flex items-center px-8 border-b border-white/10 z-10 backdrop-blur-sm bg-black/10">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 mr-3 animate-pulse-slow">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-wide text-white">NexBio<span class="text-indigo-400">Data</span></h1>
                    <p class="text-[10px] uppercase tracking-widest text-indigo-300/70 font-semibold">Admin Workspace</p>
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="flex flex-col flex-grow p-4 space-y-2 overflow-y-auto custom-scrollbar z-10 relative">
                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold mb-2 mt-4 px-4 flex items-center">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 mr-2 animate-pulse"></span>
                    Menu Utama
                </div>
                
                <a href="{{ route('dashboard') }}" class="group relative flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-indigo-500/20 text-white shadow-inner border border-indigo-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                    @if(request()->routeIs('dashboard'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-indigo-500 rounded-r-full shadow-[0_0_10px_rgba(99,102,241,0.8)]"></div>
                    @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-indigo-400 group-hover:-translate-y-1' }} transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium text-sm">Dashboard Utama</span>
                </a>
                
                <a href="{{ route('biodata.index') }}" class="group relative flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('biodata.*') ? 'bg-indigo-500/20 text-white shadow-inner border border-indigo-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                    @if(request()->routeIs('biodata.*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-indigo-500 rounded-r-full shadow-[0_0_10px_rgba(99,102,241,0.8)]"></div>
                    @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('biodata.*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-indigo-400 group-hover:scale-110' }} transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="font-medium text-sm">Kelola Biodata</span>
                </a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold mb-2 mt-8 px-4 flex items-center">
                    <span class="w-2 h-2 rounded-full bg-orange-500 mr-2"></span>
                    Keamanan & Pesan
                </div>

                <a href="{{ route('activities.index') }}" class="group relative flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('activities.*') ? 'bg-indigo-500/20 text-white shadow-inner border border-indigo-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                    @if(request()->routeIs('activities.*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-indigo-500 rounded-r-full shadow-[0_0_10px_rgba(99,102,241,0.8)]"></div>
                    @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('activities.*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-indigo-400 group-hover:rotate-12' }} transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span class="font-medium text-sm">Aktifitas Login</span>
                </a>

                <a href="{{ route('messages.index') }}" class="group relative flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('messages.*') ? 'bg-indigo-500/20 text-white shadow-inner border border-indigo-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                    @if(request()->routeIs('messages.*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-indigo-500 rounded-r-full shadow-[0_0_10px_rgba(99,102,241,0.8)]"></div>
                    @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('messages.*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-indigo-400 transition-all duration-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span class="font-medium text-sm">Pesan Masuk</span>
                </a>
                @endif

                @if(auth()->check() && auth()->user()->role === 'user')
                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold mb-2 mt-8 px-4 flex items-center">
                    <span class="w-2 h-2 rounded-full bg-blue-400 mr-2"></span>
                    Dukungan
                </div>

                <a href="{{ route('help') }}" class="group relative flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('help') ? 'bg-indigo-500/20 text-white shadow-inner border border-indigo-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                    @if(request()->routeIs('help'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-indigo-500 rounded-r-full shadow-[0_0_10px_rgba(99,102,241,0.8)]"></div>
                    @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('help') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-indigo-400 group-hover:scale-110' }} transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="font-medium text-sm">Pusat Bantuan</span>
                </a>

                <a href="{{ route('contact') }}" class="group relative flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('contact') ? 'bg-indigo-500/20 text-white shadow-inner border border-indigo-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                    @if(request()->routeIs('contact'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-indigo-500 rounded-r-full shadow-[0_0_10px_rgba(99,102,241,0.8)]"></div>
                    @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('contact') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-indigo-400 group-hover:-translate-y-1' }} transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span class="font-medium text-sm">Kontak Admin</span>
                </a>
                @endif

                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold mb-2 mt-8 px-4 flex items-center">
                    <span class="w-2 h-2 rounded-full bg-slate-600 mr-2"></span>
                    Pengaturan
                </div>
                
                <a href="{{ route('profile.edit') }}" class="group relative flex items-center px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('profile.*') ? 'bg-indigo-500/20 text-white shadow-inner border border-indigo-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                    @if(request()->routeIs('profile.*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-indigo-500 rounded-r-full shadow-[0_0_10px_rgba(99,102,241,0.8)]"></div>
                    @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('profile.*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-indigo-400 group-hover:rotate-90 transition-all duration-500' }} transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="font-medium text-sm">Profil Akun</span>
                </a>
            </div>

            <!-- User Info / Logout -->
            <div class="p-4 border-t border-white/10 bg-black/20 z-10 backdrop-blur-sm">
                <div class="flex items-center mb-4 px-2">
                    <div class="relative">
                        <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-emerald-400 to-cyan-400 flex items-center justify-center text-slate-900 font-bold shadow-lg shadow-emerald-500/20 ring-2 ring-emerald-500/30">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-slate-900 rounded-full"></div>
                    </div>
                    <div class="ml-3 flex-1 overflow-hidden">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-emerald-400 font-medium tracking-wide capitalize flex items-center mt-0.5">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ auth()->user()->role }}
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="group w-full flex items-center justify-center px-4 py-2.5 bg-white/5 hover:bg-rose-500 text-slate-300 hover:text-white border border-white/10 hover:border-rose-500 rounded-xl transition-all duration-300 text-sm font-semibold overflow-hidden relative">
                        <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black pointer-events-none"></span>
                        <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar Sistem
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50 relative">
            
            <!-- Header -->
            <header class="h-20 bg-white/70 backdrop-blur-xl border-b border-slate-200/60 flex items-center justify-between px-8 z-10 sticky top-0 transition-all duration-300 shadow-sm shadow-slate-200/50">
                <div class="flex items-center animate-fade-in-right">
                    <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-indigo-800">@yield('header')</h2>
                </div>
                <div class="flex items-center space-x-6 animate-fade-in-left">
                    <!-- Notification Bell -->
                    <button class="relative p-2 text-slate-400 hover:text-indigo-600 transition-colors rounded-full hover:bg-indigo-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-rose-500 rounded-full border-2 border-white animate-ping"></span>
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-rose-500 rounded-full border-2 border-white"></span>
                    </button>
                    <!-- Date Pill -->
                    <div class="hidden md:flex items-center bg-white text-slate-600 px-5 py-2.5 rounded-full text-sm font-semibold border border-slate-200 shadow-sm shadow-slate-100 hover:shadow-md transition-shadow cursor-default">
                        <div class="w-2 h-2 rounded-full bg-indigo-500 mr-2.5 animate-pulse"></div>
                        {{ now()->translatedFormat('l, d M Y') }}
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto p-8 relative scroll-smooth custom-scrollbar-light">
                <!-- Soft Background gradients -->
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-400/5 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-400/5 rounded-full blur-[100px] pointer-events-none"></div>

                <div class="relative z-10 max-w-7xl mx-auto animate-slide-up">
                    @if (session('success'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 mb-8 rounded-2xl shadow-sm flex items-center animate-bounce-in" role="alert">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center mr-4 flex-shrink-0 shadow-inner">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-emerald-800">Berhasil!</h4>
                                <p class="text-sm text-emerald-600 mt-0.5">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 mb-8 rounded-2xl shadow-sm flex items-center animate-bounce-in" role="alert">
                            <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center mr-4 flex-shrink-0 shadow-inner">
                                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-rose-800">Terjadi Kesalahan!</h4>
                                <p class="text-sm text-rose-600 mt-0.5">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <style>
        /* Modern Scrollbar for Sidebar */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }
        
        /* Modern Scrollbar for Main Content */
        .custom-scrollbar-light::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar-light::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar-light::-webkit-scrollbar-thumb { background: rgba(162, 162, 190, 0.3); border-radius: 10px; border: 2px solid #F8FAFC; }
        .custom-scrollbar-light::-webkit-scrollbar-thumb:hover { background: rgba(162, 162, 190, 0.5); }
        
        /* Custom Animations */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }

        @keyframes pulse-slow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .8; transform: scale(0.95); }
        }
        .animate-pulse-slow {
            animation: pulse-slow 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up {
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fade-in-right {
            animation: fadeInRight 0.5s ease-out forwards;
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fade-in-left {
            animation: fadeInLeft 0.5s ease-out forwards;
        }

        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.9); }
            50% { opacity: 1; transform: scale(1.02); }
            100% { opacity: 1; transform: scale(1); }
        }
        .animate-bounce-in {
            animation: bounceIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
    </style>
</body>
</html>
