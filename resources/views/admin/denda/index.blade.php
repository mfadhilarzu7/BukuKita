@extends('layouts.admin', ['title' => 'Manajemen Denda'])

@section('content')
<div class="space-y-6">

    <!-- Filters & Actions -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-center bg-[#121316] p-4 rounded-xl border border-[#1e2025]">
        <!-- Search and Filter Form -->
        <form action="{{ route('admin.denda.index') }}" method="GET" class="w-full flex flex-col sm:flex-row gap-2">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Cari mahasiswa atau NIM..." 
                class="w-full sm:max-w-xs bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2 text-sm text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
            >
            
            <select name="status" class="bg-[#18191e] border border-[#2d2f36] rounded-lg px-3 py-2 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400">
                <option value="">-- Semua Status --</option>
                <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>

            <button type="submit" class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] hover:border-[#3a3d46] text-zinc-200 text-sm px-5 py-2 rounded-lg font-medium transition-all cursor-pointer">
                Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.denda.index') }}" class="text-zinc-500 hover:text-zinc-300 text-xs flex items-center px-1">Reset</a>
            @endif
        </form>

        <!-- Dynamic summary of active unpaid fines -->
        <div class="w-full sm:w-auto text-right text-xs text-zinc-400">
            <span>Total Denda Belum Dilunasi: </span>
            <span class="font-bold text-zinc-200 text-sm block">
                Rp {{ number_format(\App\Models\Denda::where('status_bayar', 'belum')->sum('total_denda'), 0, ',', '.') }}
            </span>
        </div>
    </div>

    <!-- Fines list table -->
    <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#1e2025]">
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Mahasiswa</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Buku</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Terlambat (Hari)</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Jumlah Denda</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status Bayar</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e2025]/50">
                    @forelse($dendas as $denda)
                        <tr class="hover:bg-[#18191e]/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-zinc-200 block">{{ $denda->peminjaman->user->name ?? 'N/A' }}</span>
                                <span class="text-xs text-zinc-500 block mt-0.5">NIM: {{ $denda->peminjaman->user->nim ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-zinc-300 block line-clamp-1 max-w-[200px]" title="{{ $denda->peminjaman->buku->judul ?? '' }}">{{ $denda->peminjaman->buku->judul ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-zinc-300">{{ $denda->hari_terlambat }} Hari</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-rose-400">Rp {{ number_format($denda->total_denda, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($denda->status_bayar === 'belum')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium text-rose-400 bg-rose-500/10 border border-rose-500/20">
                                        Belum Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium text-emerald-400 bg-emerald-500/10 border border-emerald-500/20">
                                        Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($denda->status_bayar === 'belum')
                                    <form action="{{ route('admin.denda.bayar', $denda->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin memproses pembayaran denda ini?')">
                                        @csrf
                                        <button type="submit" class="bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/20 text-emerald-400 text-xs font-semibold px-4 py-2 rounded-lg transition-all cursor-pointer">
                                            Bayar Lunas
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-zinc-500 italic">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-zinc-500 text-sm">
                                Tidak ada catatan denda ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($dendas->hasPages())
            <div class="px-6 py-4 border-t border-[#1e2025] bg-[#121316]">
                {{ $dendas->appends(request()->except('page'))->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
