@extends('layouts.admin', ['title' => 'Dashboard Mahasiswa'])

@section('content')
<div class="space-y-8">

    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#121316] border border-[#1e2025] rounded-xl p-6">
        <div>
            <h2 class="text-xl font-bold text-zinc-100">Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p class="text-sm text-zinc-400 mt-1">NIM: <span class="font-mono text-zinc-300">{{ Auth::user()->nim }}</span> | Temukan buku, pantau pinjaman, dan periksa denda Anda di sini.</p>
        </div>
        <div class="px-4 py-2 bg-[#18191e] border border-[#2d2f36] rounded-lg text-xs text-zinc-400 font-mono self-start md:self-auto">
            Role: Mahasiswa
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Dipinjam Card -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/5 rounded-full translate-x-6 -translate-y-6 group-hover:scale-110 transition-transform"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-sm font-medium text-zinc-400">Buku Dipinjam</span>
                    <h3 class="text-3xl font-extrabold text-zinc-100 tracking-tight mt-1">{{ $stats['dipinjam'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-lg bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-zinc-500 mt-4">Peminjaman aktif saat ini</p>
        </div>

        <!-- Terlambat Card -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-rose-500/5 rounded-full translate-x-6 -translate-y-6 group-hover:scale-110 transition-transform"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-sm font-medium text-zinc-400">Buku Terlambat</span>
                    <h3 class="text-3xl font-extrabold text-rose-400 tracking-tight mt-1">{{ $stats['terlambat'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-lg bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-rose-500/80 mt-4">Melebihi batas tenggat waktu</p>
        </div>

        <!-- Denda Card -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/5 rounded-full translate-x-6 -translate-y-6 group-hover:scale-110 transition-transform"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-sm font-medium text-zinc-400">Denda Aktif</span>
                    <h3 class="text-3xl font-extrabold text-amber-400 tracking-tight mt-1">{{ $stats['denda_aktif'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-zinc-500 mt-4">Total denda belum lunas</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-[#1e2025]">
        <nav class="flex gap-6" aria-label="Tabs">
            <button 
                onclick="switchTab('katalog')" 
                id="tab-katalog"
                class="tab-btn pb-4 text-sm font-semibold border-b-2 border-zinc-100 text-zinc-100 transition-all cursor-pointer"
            >
                Katalog Perpustakaan
            </button>
            <button 
                onclick="switchTab('peminjaman')" 
                id="tab-peminjaman"
                class="tab-btn pb-4 text-sm font-medium border-b-2 border-transparent text-zinc-400 hover:text-zinc-200 transition-all cursor-pointer"
            >
                Peminjaman Saya
            </button>
            <button 
                onclick="switchTab('denda')" 
                id="tab-denda"
                class="tab-btn pb-4 text-sm font-medium border-b-2 border-transparent text-zinc-400 hover:text-zinc-200 transition-all cursor-pointer"
            >
                Denda Saya
            </button>
        </nav>
    </div>

    <!-- Tab Contents -->
    <div class="space-y-6">

        <!-- 1. Katalog Buku Tab -->
        <div id="content-katalog" class="tab-content space-y-6">
            <!-- Search & Info Bar -->
            <div class="flex flex-col md:flex-row gap-4 items-stretch md:items-center justify-between">
                <form action="{{ route('dashboard') }}" method="GET" class="w-full md:max-w-md flex gap-2">
                    <input 
                        type="hidden" 
                        name="tab" 
                        value="katalog"
                    >
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari judul, penulis, atau ISBN..."
                        class="w-full bg-[#121316] border border-[#1e2025] rounded-lg px-4 py-2 text-sm text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                    >
                    <button type="submit" class="bg-[#121316] hover:bg-[#18191e] border border-[#1e2025] hover:border-[#2d2f36] text-zinc-200 text-sm px-5 py-2 rounded-lg font-medium transition-all cursor-pointer">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('dashboard', ['tab' => 'katalog']) }}" class="bg-transparent hover:bg-zinc-800 border border-transparent text-xs text-rose-400 hover:text-rose-300 px-3 py-2 rounded-lg flex items-center justify-center font-medium transition-all">
                            Reset
                        </a>
                    @endif
                </form>

                <p class="text-xs text-zinc-500">
                    Menampilkan <span class="text-zinc-300 font-semibold">{{ $bukus->total() }}</span> total buku terdaftar.
                </p>
            </div>

            <!-- Books Grid -->
            @if($bukus->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($bukus as $buku)
                        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-5 hover:border-[#2d2f36] transition-all flex flex-col justify-between group">
                            <div>
                                <!-- Cover thumbnail -->
                                <div class="w-full aspect-3/4 bg-[#18191e] rounded-lg mb-4 flex items-center justify-center border border-[#1e2025] overflow-hidden relative">
                                    @if($buku->cover_url)
                                        <img src="{{ $buku->cover_url }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <svg class="w-12 h-12 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    @endif

                                    <!-- Stock Badge -->
                                    <div class="absolute bottom-2 left-2">
                                        @if($buku->stok > 0)
                                            <span class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                                Tersedia: {{ $buku->stok }}
                                            </span>
                                        @else
                                            <span class="bg-rose-500/10 border border-rose-500/20 text-rose-400 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                                Habis Dipinjam
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <h4 class="text-sm font-bold text-zinc-100 line-clamp-2 min-h-[40px]" title="{{ $buku->judul }}">
                                    {{ $buku->judul }}
                                </h4>
                                
                                <div class="mt-2 space-y-1">
                                    <p class="text-xs text-zinc-400">Penulis: <span class="text-zinc-300 font-medium">{{ $buku->penulis }}</span></p>
                                    <p class="text-xs text-zinc-500">Penerbit: {{ $buku->penerbit }} ({{ $buku->tahun_terbit }})</p>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-[#1e2025] flex items-center justify-between">
                                <span class="text-[10px] font-mono text-zinc-500">{{ $buku->isbn }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $bukus->links() }}
                </div>
            @else
                <div class="text-center py-12 bg-[#121316] border border-[#1e2025] rounded-xl">
                    <svg class="mx-auto h-12 w-12 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-200">Tidak ada buku ditemukan</h3>
                    <p class="mt-1 text-xs text-zinc-500">Coba ganti kata kunci pencarian Anda.</p>
                </div>
            @endif
        </div>

        <!-- 2. Peminjaman Saya Tab -->
        <div id="content-peminjaman" class="tab-content hidden">
            <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#1e2025]">
                    <h3 class="text-sm font-bold text-zinc-100">Riwayat Peminjaman Buku</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-zinc-300">
                        <thead class="bg-[#18191e]/50 text-xs text-zinc-400 font-semibold uppercase border-b border-[#1e2025]">
                            <tr>
                                <th class="px-6 py-4">Buku</th>
                                <th class="px-6 py-4">Tanggal Pinjam</th>
                                <th class="px-6 py-4">Tenggat Kembali</th>
                                <th class="px-6 py-4">Tanggal Pengembalian</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2025]">
                            @forelse($myLoans as $loan)
                                <tr class="hover:bg-[#18191e]/30 transition-colors">
                                    <td class="px-6 py-4 font-medium text-zinc-100 flex items-center gap-3">
                                        @if($loan['buku']->cover_url)
                                            <img src="{{ $loan['buku']->cover_url }}" alt="Cover" class="w-8 h-10 object-cover rounded border border-[#1e2025] shrink-0">
                                        @else
                                            <div class="w-8 h-10 bg-[#18191e] border border-[#1e2025] rounded flex items-center justify-center text-zinc-500 shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-zinc-200 text-sm max-w-[200px]" title="{{ $loan['buku']->judul }}">
                                                {{ $loan['buku']->judul }}
                                            </p>
                                            <p class="text-[10px] text-zinc-500 font-mono">{{ $loan['buku']->isbn }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">{{ $loan['tanggal_pinjam'] }}</td>
                                    <td class="px-6 py-4">{{ $loan['tanggal_kembali_rencana'] }}</td>
                                    <td class="px-6 py-4">{{ $loan['tanggal_kembali_aktual'] }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $loan['pill_class'] }}">
                                            {{ $loan['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($loan['denda'])
                                            <span class="font-medium {{ $loan['denda']->status_bayar === 'belum' ? 'text-amber-400' : 'text-zinc-500' }}">
                                                Rp {{ number_format($loan['denda']->total_denda, 0, ',', '.') }}
                                            </span>
                                            <span class="block text-[10px] {{ $loan['denda']->status_bayar === 'belum' ? 'text-amber-500/80' : 'text-zinc-600' }} mt-0.5">
                                                ({{ $loan['denda']->status_bayar === 'belum' ? 'Belum lunas' : 'Lunas' }})
                                            </span>
                                        @else
                                            <span class="text-zinc-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-zinc-500">
                                        Anda belum pernah meminjam buku.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 3. Denda Saya Tab -->
        <div id="content-denda" class="tab-content hidden">
            <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#1e2025]">
                    <h3 class="text-sm font-bold text-zinc-100">Daftar Denda Keterlambatan</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-zinc-300">
                        <thead class="bg-[#18191e]/50 text-xs text-zinc-400 font-semibold uppercase border-b border-[#1e2025]">
                            <tr>
                                <th class="px-6 py-4">Buku Terkait</th>
                                <th class="px-6 py-4">Tenggat Kembali</th>
                                <th class="px-6 py-4">Jumlah Hari Terlambat</th>
                                <th class="px-6 py-4">Total Denda</th>
                                <th class="px-6 py-4">Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2025]">
                            @php $hasDenda = false; @endphp
                            @foreach($myLoans as $loan)
                                @if($loan['denda'])
                                    @php $hasDenda = true; @endphp
                                    <tr class="hover:bg-[#18191e]/30 transition-colors">
                                        <td class="px-6 py-4 font-medium text-zinc-100 flex items-center gap-3">
                                            @if($loan['buku']->cover_url)
                                                <img src="{{ $loan['buku']->cover_url }}" alt="Cover" class="w-8 h-10 object-cover rounded border border-[#1e2025] shrink-0">
                                            @else
                                                <div class="w-8 h-10 bg-[#18191e] border border-[#1e2025] rounded flex items-center justify-center text-zinc-500 shrink-0">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-zinc-200 text-sm max-w-[200px]" title="{{ $loan['buku']->judul }}">
                                                    {{ $loan['buku']->judul }}
                                                </p>
                                                <p class="text-[10px] text-zinc-500 font-mono">{{ $loan['buku']->isbn }}</p>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">{{ $loan['tanggal_kembali_rencana'] }}</td>
                                        <td class="px-6 py-4 font-mono text-zinc-200">{{ $loan['denda']->hari_terlambat }} hari</td>
                                        <td class="px-6 py-4 font-semibold text-zinc-200">
                                            Rp {{ number_format($loan['denda']->total_denda, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($loan['denda']->status_bayar === 'belum')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500/10 border border-amber-500/20 text-amber-400">
                                                    Belum Lunas
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 border border-emerald-500/20 text-emerald-400">
                                                    Lunas
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach

                            @if(!$hasDenda)
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-zinc-500">
                                        Anda tidak memiliki catatan denda keterlambatan.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Tab Switching Script -->
<script>
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(el => {
        el.classList.add('hidden');
    });

    // Show selected tab content
    document.getElementById(`content-${tabName}`).classList.remove('hidden');

    // Reset all tab button styles
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-zinc-100', 'text-zinc-100', 'font-semibold');
        btn.classList.add('border-transparent', 'text-zinc-400', 'hover:text-zinc-200', 'font-medium');
    });

    // Highlight active tab button
    const activeBtn = document.getElementById(`tab-${tabName}`);
    activeBtn.classList.add('border-zinc-100', 'text-zinc-100', 'font-semibold');
    activeBtn.classList.remove('border-transparent', 'text-zinc-400', 'hover:text-zinc-200', 'font-medium');

    // Store active tab in URL without reloading
    const url = new URL(window.location);
    url.searchParams.set('tab', tabName);
    window.history.pushState({}, '', url);
}

// Auto open tab from query parameter on load
document.addEventListener("DOMContentLoaded", () => {
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab') || 'katalog';
    
    // Switch to active tab
    switchTab(activeTab);
});
</script>
@endsection
