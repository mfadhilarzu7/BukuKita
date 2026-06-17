<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BukuKita Admin - {{ $title ?? 'Dashboard' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS / Tailwind via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0b0c0e;
        }
        /* Glassmorphism scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0b0c0e;
        }
        ::-webkit-scrollbar-thumb {
            background: #1f2024;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2d2e33;
        }
    </style>
</head>
<body class="text-zinc-200 antialiased min-h-screen flex">

    <!-- Left Sidebar -->
    <aside class="w-64 bg-[#0d0e11] border-r border-[#1e2025] flex flex-col justify-between shrink-0">
        <div>
            <!-- Branding / Logo -->
            <div class="px-6 py-6 border-b border-[#1e2025] flex items-center gap-3">
                <span class="text-xl font-bold tracking-tight bg-gradient-to-r from-zinc-100 to-zinc-400 bg-clip-text text-transparent">BukuKita</span>
            </div>

            <!-- Navigation Links -->
            <nav class="px-4 py-6 space-y-1">
                @if(Auth::user()->role === 'petugas')
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.buku.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('admin.buku.*') && !request()->routeIs('admin.buku.create') ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Katalog Buku</span>
                    </a>

                    <a href="{{ route('admin.peminjaman.index', ['status' => 'aktif']) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('admin.peminjaman.index') && request('status') === 'aktif' ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Peminjaman</span>
                    </a>

                    <a href="{{ route('admin.peminjaman.index', ['status' => 'kembali']) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('admin.peminjaman.index') && request('status') === 'kembali' ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Pengembalian</span>
                    </a>

                    <a href="{{ route('admin.buku.create') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('admin.buku.create') ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Scan ISBN</span>
                    </a>

                    <a href="{{ route('admin.denda.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('admin.denda.index') ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Denda</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"/>
                        </svg>
                        <span>Dashboard Saya</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Footer -->
        <div class="px-4 py-6 border-t border-[#1e2025] space-y-1">
            @if(Auth::user()->role === 'petugas')
                <a href="{{ route('admin.pengguna.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('admin.pengguna.index') ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Pengguna</span>
                </a>
            @endif

            <a href="{{ route('profile.edit') }}" 
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('profile.edit') ? 'bg-[#18191e] text-zinc-100 border border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-[#121316]' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Pengaturan</span>
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Navbar -->
        <header class="h-20 bg-[#0d0e11] border-b border-[#1e2025] px-8 flex items-center justify-between shrink-0">
            <!-- Left Header -->
            <h1 class="text-xl font-bold text-zinc-100 tracking-tight">{{ $title ?? 'Dashboard' }}</h1>

            <!-- Right Header -->
            <div class="flex items-center gap-4">
                @if(Auth::user()->role === 'petugas')
                    <a href="{{ route('admin.buku.create') }}" 
                       class="bg-[#18191e] hover:bg-[#202128] text-zinc-100 text-sm font-medium px-4 py-2 rounded-lg border border-[#2d2f36] hover:border-[#3a3d46] transition-all flex items-center gap-2 shadow-xs cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Tambah Buku</span>
                    </a>
                @endif

                <!-- Log Out Button -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" 
                            class="bg-[#18191e] hover:bg-[#202128] text-red-400 hover:text-red-300 text-sm font-medium px-4 py-2 rounded-lg border border-[#2d2f36] hover:border-[#3a3d46] transition-all flex items-center gap-2 shadow-xs cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>

                <!-- User Profile Initials Bubble -->
                <div class="w-10 h-10 rounded-full bg-[#18191e] border border-[#2d2f36] flex items-center justify-center text-sm font-semibold text-zinc-200 uppercase tracking-wider" title="{{ Auth::user()->name }}">
                    @php
                        $words = explode(' ', Auth::user()->name);
                        $initials = '';
                        if (count($words) >= 2) {
                            $initials = substr($words[0], 0, 1) . substr($words[1], 0, 1);
                        } else {
                            $initials = substr(Auth::user()->name, 0, 2);
                        }
                    @endphp
                    {{ $initials }}
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2 shadow-xs">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm space-y-1 shadow-xs">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
