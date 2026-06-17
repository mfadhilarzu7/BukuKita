<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Perpustakaan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <header class="mb-8 border-b border-gray-200 pb-5">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Katalog Buku</h1>
            <p class="mt-2 text-sm text-gray-600">Temukan buku, penulis, atau dokumen berdasarkan ISBN di sini.</p>
        </header>

        <div class="mb-8 max-w-xl">
            <form action="{{ route('katalog') }}" method="GET" class="flex gap-2 shadow-sm rounded-lg overflow-hidden border border-gray-300 focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500 bg-white p-1">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari judul, penulis, atau ISBN..."
                    class="w-full px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none bg-transparent"
                >
                <button 
                    type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2.5 rounded-md transition duration-150 ease-in-out cursor-pointer"
                >
                    Cari
                </button>
            </form>
            
            @if(request('search'))
                <p class="mt-3 text-sm text-gray-500">
                    Menampilkan hasil pencarian untuk: <span class="font-semibold text-indigo-600">"{{ request('search') }}"</span>
                    <a href="{{ route('katalog') }}" class="ml-2 text-xs text-red-500 hover:underline">Reset Pencarian</a>
                </p>
            @endif
        </div>

        @if($bukus->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($bukus as $buku)
                    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs hover:shadow-md transition-shadow duration-200 flex flex-col justify-between">
                        <div>
                            <div class="w-full h-48 bg-gray-100 rounded-lg mb-4 flex items-center justify-center border border-gray-100">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            
                            <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2" title="{{ $buku->judul }}">
                                {{ $buku->judul }}
                            </h3>
                            <p class="text-sm text-gray-600 mb-3">
                                Penulis: <span class="font-medium text-gray-800">{{ $buku->penulis }}</span>
                            </p>