@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
<div class="space-y-8 animate-fade-in">

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Buku -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 shadow-xs hover:border-[#2d2f36] transition-all">
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider block mb-2">Total Buku</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-zinc-100 tracking-tight">{{ $stats['total_buku'] }}</span>
            </div>
            <span class="text-xs text-emerald-500 font-medium block mt-2 flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
                <span>{{ $stats['total_buku_subtext'] }}</span>
            </span>
        </div>

        <!-- Card 2: Dipinjam -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 shadow-xs hover:border-[#2d2f36] transition-all">
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider block mb-2">Dipinjam</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-zinc-100 tracking-tight">{{ $stats['dipinjam'] }}</span>
            </div>
            <span class="text-xs text-zinc-500 font-medium block mt-2">{{ $stats['dipinjam_subtext'] }}</span>
        </div>

        <!-- Card 3: Terlambat -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 shadow-xs hover:border-[#2d2f36] transition-all">
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider block mb-2">Terlambat</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-zinc-100 tracking-tight text-rose-500">{{ $stats['terlambat'] }}</span>
            </div>
            <span class="text-xs text-rose-500/80 font-medium block mt-2">{{ $stats['terlambat_subtext'] }}</span>
        </div>

        <!-- Card 4: Denda Aktif -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 shadow-xs hover:border-[#2d2f36] transition-all">
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider block mb-2">Denda Aktif</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-zinc-100 tracking-tight">{{ $stats['denda'] }}</span>
            </div>
            <span class="text-xs text-zinc-500 font-medium block mt-2">{{ $stats['denda_subtext'] }}</span>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Column 1: Transaksi Terbaru (2/3 width) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden shadow-xs">
                <!-- Card Header -->
                <div class="px-6 py-5 border-b border-[#1e2025] flex justify-between items-center">
                    <h3 class="text-sm font-semibold text-zinc-200 uppercase tracking-wider">Transaksi Terbaru</h3>
                    <a href="{{ route('admin.peminjaman.index') }}" class="text-xs font-medium text-zinc-400 hover:text-zinc-200 transition-colors flex items-center gap-1">
                        <span>Lihat semua</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Card Body (Table) -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#1e2025]">
                                <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Mahasiswa</th>
                                <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Buku</th>
                                <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Tgl Kembali</th>
                                <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2025]/50">
                            @forelse($latestTransactions as $tx)
                                <tr class="hover:bg-[#18191e]/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <span class="text-sm font-medium text-zinc-200 block">{{ $tx['mahasiswa'] }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-zinc-300 block line-clamp-1 max-w-[200px]" title="{{ $tx['buku'] }}">{{ $tx['buku'] }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-zinc-400 block">{{ $tx['tgl_kembali'] }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium tracking-wide {{ $tx['pill_class'] }}">
                                            {{ $tx['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-zinc-500 text-sm">
                                        Belum ada transaksi peminjaman tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bottom Action Buttons -->
            <div class="flex gap-4">
                <a href="{{ route('admin.buku.create') }}" 
                   class="bg-[#121316] hover:bg-[#1c1d22] text-zinc-200 text-sm font-medium px-5 py-3 rounded-lg border border-[#1e2025] hover:border-[#2d2f36] transition-all flex items-center gap-2 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Scan ISBN Baru</span>
                </a>
                <a href="{{ route('admin.ekspor-laporan') }}" 
                   class="bg-[#121316] hover:bg-[#1c1d22] text-zinc-200 text-sm font-medium px-5 py-3 rounded-lg border border-[#1e2025] hover:border-[#2d2f36] transition-all flex items-center gap-2 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Ekspor Laporan</span>
                </a>
            </div>
        </div>

        <!-- Column 2: Buku Populer (1/3 width) -->
        <div class="space-y-6">
            <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden shadow-xs">
                <!-- Card Header -->
                <div class="px-6 py-5 border-b border-[#1e2025] flex justify-between items-center">
                    <h3 class="text-sm font-semibold text-zinc-200 uppercase tracking-wider">Buku Populer</h3>
                    <a href="{{ route('admin.buku.index') }}" class="text-xs font-medium text-zinc-400 hover:text-zinc-200 transition-colors flex items-center gap-1">
                        <span>Semua</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Card Body -->
                <div class="p-6 space-y-4">
                    @forelse($popularBooks as $index => $book)
                        <div class="flex gap-4 p-3 rounded-lg bg-[#18191e]/50 border border-[#1e2025] hover:border-[#2d2f36] transition-all">
                            <!-- Index / Place -->
                            <div class="shrink-0 w-8 h-8 rounded-full bg-[#1c1d24] border border-[#2d2f36] flex items-center justify-center text-xs font-bold text-zinc-400">
                                #{{ $index + 1 }}
                            </div>

                            <!-- Book details -->
                            <div class="min-w-0 flex-1">
                                <h4 class="text-sm font-bold text-zinc-200 truncate" title="{{ $book->judul }}">{{ $book->judul }}</h4>
                                <p class="text-xs text-zinc-400 truncate mt-0.5">{{ $book->penulis }}</p>
                                <span class="inline-block text-[11px] font-semibold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 rounded-md mt-2">
                                    {{ $book->peminjamans_count }}x dipinjam
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-zinc-500 text-sm py-8">
                            Data peminjaman kosong.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
