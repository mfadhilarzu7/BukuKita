@extends('layouts.admin', ['title' => 'Katalog Buku'])

@section('content')
<div class="space-y-6">

    <!-- Actions / Search bar -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-center bg-[#121316] p-4 rounded-xl border border-[#1e2025]">
        <!-- Search form -->
        <form action="{{ route('admin.buku.index') }}" method="GET" class="w-full sm:max-w-md flex gap-2">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Cari judul, penulis, atau ISBN..." 
                class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2 text-sm text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
            >
            <button type="submit" class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] hover:border-[#3a3d46] text-zinc-200 text-sm px-4 py-2 rounded-lg font-medium transition-all cursor-pointer">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.buku.index') }}" class="text-zinc-500 hover:text-zinc-300 text-xs flex items-center justify-center px-1">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.buku.create') }}" class="w-full sm:w-auto bg-[#18191e] hover:bg-[#202128] text-zinc-100 text-sm font-medium px-4 py-2 rounded-lg border border-[#2d2f36] hover:border-[#3a3d46] transition-all flex items-center justify-center gap-2 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Scan / Tambah Baru</span>
        </a>
    </div>

    <!-- Books Listing Table -->
    <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#1e2025]">
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Buku</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">ISBN</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Penerbit & Tahun</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e2025]/50">
                    @forelse($bukus as $buku)
                        <tr class="hover:bg-[#18191e]/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex gap-4 items-center">
                                    <!-- Cover Image or SVG placeholder -->
                                    <div class="w-12 h-16 rounded-md bg-[#18191e] border border-[#2d2f36] overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($buku->cover_url)
                                            <img src="{{ $buku->cover_url }}" alt="cover" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-zinc-200 line-clamp-1 max-w-[280px]">{{ $buku->judul }}</h4>
                                        <p class="text-xs text-zinc-400 mt-0.5">{{ $buku->penulis }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <code class="text-xs text-zinc-300 font-mono bg-[#18191e] border border-[#2d2f36] px-2 py-1 rounded">{{ $buku->isbn }}</code>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-zinc-300">{{ $buku->penerbit ?? '-' }}</span>
                                <span class="text-xs text-zinc-500 block mt-0.5">{{ $buku->tahun_terbit ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($buku->stok > 0)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium text-emerald-400 bg-emerald-500/10 border border-emerald-500/20">
                                        {{ $buku->stok }} Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium text-rose-400 bg-rose-500/10 border border-rose-500/20">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold hover:bg-red-500/10 border border-transparent hover:border-red-500/20 px-3 py-1.5 rounded-lg transition-all cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500 text-sm">
                                Tidak ada buku yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($bukus->hasPages())
            <div class="px-6 py-4 border-t border-[#1e2025] bg-[#121316]">
                {{ $bukus->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
