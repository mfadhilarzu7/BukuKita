@extends('layouts.admin', ['title' => 'Peminjaman & Pengembalian'])

@section('content')
<div class="space-y-8">

    <!-- Top Action Layout: Split Record Borrow Form & Filters -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Record Borrowing Form Card -->
        <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-semibold text-zinc-200 uppercase tracking-wider">Catat Peminjaman Baru</h3>
            <hr class="border-[#1e2025]">

            <form action="{{ route('admin.peminjaman.store') }}" method="POST" class="space-y-4">
                @csrf
                <!-- User Selector -->
                <div>
                    <label for="user_id" class="block text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Pilih Mahasiswa</label>
                    <select id="user_id" name="user_id" required class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-3 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400">
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} (NIM: {{ $student->nim ?? 'N/A' }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Book Selector -->
                <div>
                    <label for="buku_id" class="block text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Pilih Buku</label>
                    <select id="buku_id" name="buku_id" required class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-3 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400">
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->judul }} (Stok: {{ $book->stok }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dates Picker -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_pinjam" class="block text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Tgl Pinjam</label>
                        <input 
                            type="date" 
                            id="tanggal_pinjam" 
                            name="tanggal_pinjam" 
                            value="{{ date('Y-m-d') }}" 
                            required
                            class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                        >
                    </div>
                    <div>
                        <label for="tanggal_kembali_rencana" class="block text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Tenggat Kembali</label>
                        <input 
                            type="date" 
                            id="tanggal_kembali_rencana" 
                            name="tanggal_kembali_rencana" 
                            value="{{ date('Y-m-d', strtotime('+7 days')) }}" 
                            required
                            class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                        >
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#18191e] hover:bg-[#202128] text-zinc-100 text-sm font-semibold py-2.5 rounded-lg border border-[#2d2f36] hover:border-[#3a3d46] transition-all cursor-pointer">
                    Simpan Peminjaman
                </button>
            </form>
        </div>

        <!-- Filter and Search Logs (2/3 width) -->
        <div class="lg:col-span-2 space-y-4 flex flex-col justify-between">
            <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-6 shadow-xs space-y-4">
                <h3 class="text-sm font-semibold text-zinc-200 uppercase tracking-wider">Cari & Filter Riwayat</h3>
                <hr class="border-[#1e2025]">

                <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="space-y-4">
                    <!-- Text Search -->
                    <div>
                        <label for="search" class="block text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Keyword</label>
                        <input 
                            type="text" 
                            id="search" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari nama, NIM, judul buku, atau ISBN..." 
                            class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                        >
                    </div>

                    <!-- Status Filter Tabs -->
                    <div>
                        <span class="block text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Status Log</span>
                        <div class="flex gap-2 flex-wrap">
                            <a href="{{ route('admin.peminjaman.index', ['status' => '', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-xs font-medium border transition-all cursor-pointer {{ !request('status') ? 'bg-[#18191e] text-zinc-100 border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 border-transparent hover:bg-[#121316]' }}">
                                Semua
                            </a>
                            <a href="{{ route('admin.peminjaman.index', ['status' => 'aktif', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-xs font-medium border transition-all cursor-pointer {{ request('status') === 'aktif' ? 'bg-[#18191e] text-zinc-100 border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 border-transparent hover:bg-[#121316]' }}">
                                Aktif
                            </a>
                            <a href="{{ route('admin.peminjaman.index', ['status' => 'terlambat', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-xs font-medium border transition-all cursor-pointer {{ request('status') === 'terlambat' ? 'bg-[#18191e] text-zinc-100 border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 border-transparent hover:bg-[#121316]' }}">
                                Terlambat
                            </a>
                            <a href="{{ route('admin.peminjaman.index', ['status' => 'kembali', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-xs font-medium border transition-all cursor-pointer {{ request('status') === 'kembali' ? 'bg-[#18191e] text-zinc-100 border-[#2d2f36]' : 'text-zinc-400 hover:text-zinc-200 border-transparent hover:bg-[#121316]' }}">
                                Dikembalikan
                            </a>
                        </div>
                    </div>

                    <div class="flex gap-2 justify-end">
                        @if(request('search') || request('status'))
                            <a href="{{ route('admin.peminjaman.index') }}" class="text-zinc-500 hover:text-zinc-300 text-xs flex items-center px-2">Clear Filter</a>
                        @endif
                        <button type="submit" class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] hover:border-[#3a3d46] text-zinc-200 text-xs font-semibold px-5 py-2.5 rounded-lg transition-all cursor-pointer">
                            Terapkan Pencarian
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Borrowing Log list table -->
    <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#1e2025]">
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Mahasiswa</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Buku</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Pinjam & Tenggat</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Tgl Dikembalikan</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e2025]/50">
                    @forelse($peminjamans as $pem)
                        @php
                            $statusLabel = 'Aktif';
                            $statusPill = 'text-emerald-400 bg-emerald-500/10 border border-emerald-500/20';

                            if ($pem->status === 'dikembalikan') {
                                $statusLabel = 'Kembali';
                                $statusPill = 'text-zinc-400 bg-zinc-500/10 border border-zinc-500/20';
                            } elseif ($pem->status === 'terlambat' || ($pem->status === 'dipinjam' && \Carbon\Carbon::parse($pem->tanggal_kembali_rencana)->isPast() && !\Carbon\Carbon::parse($pem->tanggal_kembali_rencana)->isToday())) {
                                $statusLabel = 'Terlambat';
                                $statusPill = 'text-rose-400 bg-rose-500/10 border border-rose-500/20';
                            } elseif ($pem->status === 'dipinjam') {
                                $dueDate = \Carbon\Carbon::parse($pem->tanggal_kembali_rencana);
                                $daysDiff = \Carbon\Carbon::today()->diffInDays($dueDate, false);
                                if ($daysDiff >= 0 && $daysDiff <= 2) {
                                    $statusLabel = 'Hampir jatuh';
                                    $statusPill = 'text-amber-400 bg-amber-500/10 border border-amber-500/20';
                                }
                            }
                        @endphp
                        <tr class="hover:bg-[#18191e]/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-zinc-200 block">{{ $pem->user->name ?? 'N/A' }}</span>
                                <span class="text-xs text-zinc-500 block mt-0.5">NIM: {{ $pem->user->nim ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-zinc-300 block line-clamp-1 max-w-[200px]" title="{{ $pem->buku->judul ?? '' }}">{{ $pem->buku->judul ?? 'N/A' }}</span>
                                <span class="text-xs text-zinc-500 block mt-0.5">ISBN: {{ $pem->buku->isbn ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-zinc-300 block">Pinjam: {{ \Carbon\Carbon::parse($pem->tanggal_pinjam)->format('d M Y') }}</span>
                                <span class="text-xs text-rose-400/80 block mt-0.5">Tenggat: {{ \Carbon\Carbon::parse($pem->tanggal_kembali_rencana)->format('d M Y') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-zinc-300">{{ $pem->tanggal_kembali_aktual ? \Carbon\Carbon::parse($pem->tanggal_kembali_aktual)->format('d M Y') : '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium tracking-wide {{ $statusPill }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($pem->status !== 'dikembalikan')
                                    <form action="{{ route('admin.peminjaman.kembali', $pem->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] hover:border-[#3a3d46] text-zinc-200 text-xs font-semibold px-3 py-1.5 rounded-lg transition-all cursor-pointer">
                                            Kembalikan Buku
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
                                Tidak ada log peminjaman ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($peminjamans->hasPages())
            <div class="px-6 py-4 border-t border-[#1e2025] bg-[#121316]">
                {{ $peminjamans->appends(request()->except('page'))->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
