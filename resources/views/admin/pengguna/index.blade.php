@extends('layouts.admin', ['title' => 'Daftar Pengguna'])

@section('content')
<div class="space-y-6">

    <!-- Filters & Searches -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-center bg-[#121316] p-4 rounded-xl border border-[#1e2025]">
        <!-- Search and Filter Form -->
        <form action="{{ route('admin.pengguna.index') }}" method="GET" class="w-full flex flex-col sm:flex-row gap-2">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Cari nama, email, atau NIM..." 
                class="w-full sm:max-w-xs bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2 text-sm text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
            >
            
            <select name="role" class="bg-[#18191e] border border-[#2d2f36] rounded-lg px-3 py-2 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400">
                <option value="">-- Semua Hak Akses --</option>
                <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>Petugas (Admin)</option>
            </select>

            <button type="submit" class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] hover:border-[#3a3d46] text-zinc-200 text-sm px-5 py-2 rounded-lg font-medium transition-all cursor-pointer">
                Filter
            </button>
            @if(request('search') || request('role'))
                <a href="{{ route('admin.pengguna.index') }}" class="text-zinc-500 hover:text-zinc-300 text-xs flex items-center px-1">Reset</a>
            @endif
        </form>

        <div class="w-full sm:w-auto text-right text-xs text-zinc-400">
            <span>Total Akun Terdaftar: </span>
            <span class="font-bold text-zinc-200 text-sm block">
                {{ \App\Models\User::count() }} Pengguna
            </span>
        </div>
    </div>

    <!-- Users listing table -->
    <div class="bg-[#121316] border border-[#1e2025] rounded-xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#1e2025]">
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Nama Pengguna</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Hak Akses / Role</th>
                        <th class="px-6 py-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider text-right">Tanggal Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e2025]/50">
                    @forelse($users as $usr)
                        <tr class="hover:bg-[#18191e]/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-zinc-200 block">{{ $usr->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-zinc-300">{{ $usr->email }}</span>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-zinc-400">
                                {{ $usr->nim ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($usr->role === 'petugas')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium text-purple-400 bg-purple-500/10 border border-purple-500/20">
                                        Petugas / Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium text-zinc-300 bg-zinc-500/10 border border-zinc-500/20">
                                        Mahasiswa
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-xs text-zinc-500">
                                {{ $usr->created_at ? $usr->created_at->format('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500 text-sm">
                                Tidak ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-[#1e2025] bg-[#121316]">
                {{ $users->appends(request()->except('page'))->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
