@extends('layouts.admin', ['title' => 'Scan ISBN Baru'])

@section('content')
<!-- Html5-Qrcode CDN -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<style>
@keyframes scanner-laser {
    0% { top: 0%; }
    50% { top: 100%; }
    100% { top: 0%; }
}
.laser-line {
    position: absolute;
    left: 0;
    right: 0;
    height: 2px;
    background-color: #ef4444;
    box-shadow: 0 0 8px #ef4444;
    animation: scanner-laser 2.5s infinite linear;
}
</style>

<div class="max-w-3xl mx-auto space-y-6">

    <div class="bg-[#121316] border border-[#1e2025] rounded-xl p-8 shadow-xs">
        <h3 class="text-lg font-bold text-zinc-100 mb-6">Tambah Buku Baru</h3>

        <!-- Form -->
        <form action="{{ route('admin.buku.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- ISBN Search Input Group -->
            <div>
                <label for="isbn" class="block text-sm font-medium text-zinc-400 mb-2">Nomor ISBN</label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input 
                        type="text" 
                        id="isbn" 
                        name="isbn" 
                        value="{{ old('isbn') }}" 
                        placeholder="Contoh: 9786026232779" 
                        required
                        class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                    >
                    <div class="flex gap-2 shrink-0">
                        <button 
                            type="button" 
                            id="btn-scan"
                            onclick="startScanner()" 
                            class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] hover:border-[#3a3d46] text-zinc-200 text-sm px-4 py-2.5 rounded-lg font-medium transition-all flex items-center gap-2 cursor-pointer"
                        >
                            <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h.01M16 20h2M12 20h.01M12 16H8m4-12a8 8 0 018 8v4a8 8 0 01-8 8h-4a8 8 0 01-8-8v-4a8 8 0 018-8h4z" />
                            </svg>
                            <span>Scan Barcode</span>
                        </button>
                        <button 
                            type="button" 
                            id="btn-fetch"
                            onclick="fetchISBN()" 
                            class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] hover:border-[#3a3d46] text-zinc-200 text-sm px-6 py-2.5 rounded-lg font-medium transition-all flex items-center gap-2 cursor-pointer"
                        >
                            <span id="btn-text">Cari Buku</span>
                            <!-- Spinner -->
                            <svg id="btn-spinner" class="hidden animate-spin h-4 w-4 text-zinc-300" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <p class="text-xs text-zinc-500 mt-2">Masukkan 10 atau 13 digit ISBN atau gunakan kamera Anda untuk memindai barcode buku.</p>
            </div>

            <hr class="border-[#1e2025]">

            <!-- Book Title & Author -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="judul" class="block text-sm font-medium text-zinc-400 mb-2">Judul Buku</label>
                    <input 
                        type="text" 
                        id="judul" 
                        name="judul" 
                        value="{{ old('judul') }}" 
                        required
                        class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                    >
                </div>
                <div>
                    <label for="penulis" class="block text-sm font-medium text-zinc-400 mb-2">Penulis / Pengarang</label>
                    <input 
                        type="text" 
                        id="penulis" 
                        name="penulis" 
                        value="{{ old('penulis') }}" 
                        required
                        class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                    >
                </div>
            </div>

            <!-- Publisher & Year -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <label for="penerbit" class="block text-sm font-medium text-zinc-400 mb-2">Penerbit</label>
                    <input 
                        type="text" 
                        id="penerbit" 
                        name="penerbit" 
                        value="{{ old('penerbit') }}" 
                        class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                    >
                </div>
                <div>
                    <label for="tahun_terbit" class="block text-sm font-medium text-zinc-400 mb-2">Tahun Terbit</label>
                    <input 
                        type="number" 
                        id="tahun_terbit" 
                        name="tahun_terbit" 
                        value="{{ old('tahun_terbit') }}" 
                        class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                    >
                </div>
            </div>

            <!-- Stock -->
            <div>
                <label for="stok" class="block text-sm font-medium text-zinc-400 mb-2">Jumlah Stok Buku</label>
                <input 
                    type="number" 
                    id="stok" 
                    name="stok" 
                    value="{{ old('stok', 1) }}" 
                    required
                    min="1"
                    class="w-32 bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                >
            </div>

            <!-- Description -->
            <div>
                <label for="deskripsi" class="block text-sm font-medium text-zinc-400 mb-2">Deskripsi Buku</label>
                <textarea 
                    id="deskripsi" 
                    name="deskripsi" 
                    rows="4"
                    class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-4 py-2.5 text-sm text-zinc-200 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400"
                >{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Cover Preview -->
            <div id="cover_section" class="hidden space-y-2">
                <span class="block text-sm font-medium text-zinc-400">Cover Preview</span>
                <div class="p-3 bg-[#18191e] rounded-lg border border-[#2d2f36] inline-block">
                    <img id="cover_preview" src="" alt="Cover Buku" class="h-40 object-contain rounded border border-[#2d2f36]">
                </div>
            </div>

            <input type="hidden" id="cover_url" name="cover_url" value="{{ old('cover_url') }}">

            <hr class="border-[#1e2025]">

            <!-- Form Submit Buttons -->
            <div class="flex gap-3 justify-end">
                <a href="{{ route('admin.buku.index') }}" class="bg-transparent hover:bg-zinc-800 text-zinc-400 hover:text-zinc-200 text-sm font-medium px-5 py-2.5 rounded-lg border border-[#2d2f36] transition-all">
                    Batal
                </a>
                <button type="submit" class="bg-[#18191e] hover:bg-[#202128] text-zinc-100 text-sm font-semibold px-6 py-2.5 rounded-lg border border-[#2d2f36] hover:border-[#3a3d46] transition-all cursor-pointer">
                    Simpan Buku
                </button>
            </div>

        </form>
    </div>

</div>

<!-- Scanner Modal -->
<div id="scanner-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs">
    <div class="bg-[#121316] border border-[#1e2025] rounded-xl w-full max-w-md overflow-hidden shadow-2xl">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-[#1e2025] flex justify-between items-center">
            <h4 class="text-md font-bold text-zinc-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h.01M16 20h2M12 20h.01M12 16H8m4-12a8 8 0 018 8v4a8 8 0 01-8 8h-4a8 8 0 01-8-8v-4a8 8 0 018-8h4z" />
                </svg>
                Scan Barcode ISBN
            </h4>
            <button type="button" onclick="stopScanner()" class="text-zinc-500 hover:text-zinc-300 transition-colors cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 space-y-4">
            <div class="relative bg-black rounded-lg overflow-hidden border border-[#2d2f36] aspect-video flex items-center justify-center">
                <div id="reader" class="w-full h-full"></div>
                <!-- Scanning line overlay -->
                <div class="absolute inset-x-4 top-4 bottom-4 pointer-events-none border-2 border-dashed border-zinc-700/50 rounded-lg overflow-hidden">
                    <div class="laser-line"></div>
                </div>
            </div>
            
            <div class="text-center">
                <p class="text-xs text-zinc-400">Arahkan kamera perangkat Anda ke kode barcode ISBN pada buku.</p>
            </div>
            
            <!-- Camera selection dropdown -->
            <div id="camera-select-container" class="hidden">
                <label for="camera-select" class="block text-xs font-medium text-zinc-500 mb-1">Pilih Kamera</label>
                <select id="camera-select" class="w-full bg-[#18191e] border border-[#2d2f36] rounded-lg px-3 py-2 text-xs text-zinc-300 focus:outline-none focus:border-zinc-400">
                </select>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 bg-[#18191e]/50 border-t border-[#1e2025] flex justify-end">
            <button type="button" onclick="stopScanner()" class="bg-[#18191e] hover:bg-[#202128] border border-[#2d2f36] text-zinc-300 px-4 py-2 rounded-lg text-xs font-medium transition-all cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Google Books API Fetch & Scanner Script -->
<script>
let html5QrCode = null;

async function startScanner() {
    const modal = document.getElementById('scanner-modal');
    modal.classList.remove('hidden');

    try {
        const devices = await Html5Qrcode.getCameras();
        
        if (devices && devices.length > 0) {
            const cameraSelect = document.getElementById('camera-select');
            const cameraContainer = document.getElementById('camera-select-container');
            
            cameraSelect.innerHTML = '';
            devices.forEach((device, index) => {
                const option = document.createElement('option');
                option.value = device.id;
                option.text = device.label || `Kamera ${index + 1}`;
                cameraSelect.appendChild(option);
            });

            if (devices.length > 1) {
                cameraContainer.classList.remove('hidden');
            }

            html5QrCode = new Html5Qrcode("reader");
            
            const backCamera = devices.find(device => {
                const label = device.label.toLowerCase();
                return label.includes('back') || label.includes('environment') || label.includes('rear');
            });
            const cameraId = backCamera ? backCamera.id : devices[0].id;
            
            if (backCamera) {
                cameraSelect.value = backCamera.id;
            }

            await startScanningWithId(cameraId);

            cameraSelect.onchange = async () => {
                if (html5QrCode && html5QrCode.isScanning) {
                    await html5QrCode.stop();
                }
                await startScanningWithId(cameraSelect.value);
            };

        } else {
            alert('Tidak ada kamera terdeteksi.');
            stopScanner();
        }
    } catch (err) {
        console.error(err);
        alert('Gagal mengakses kamera. Pastikan izin kamera telah diberikan.');
        stopScanner();
    }
}

async function startScanningWithId(cameraId) {
    const config = {
        fps: 10,
        qrbox: (width, height) => {
            const boxWidth = Math.floor(width * 0.8);
            const boxHeight = Math.floor(height * 0.5);
            return { width: boxWidth, height: boxHeight };
        },
        formatsToSupport: [ 
            Html5QrcodeSupportedFormats.EAN_13, 
            Html5QrcodeSupportedFormats.EAN_8, 
            Html5QrcodeSupportedFormats.UPC_A, 
            Html5QrcodeSupportedFormats.UPC_E, 
            Html5QrcodeSupportedFormats.CODE_128, 
            Html5QrcodeSupportedFormats.CODE_39 
        ]
    };

    await html5QrCode.start(
        cameraId, 
        config,
        (decodedText) => {
            document.getElementById('isbn').value = decodedText;
            stopScanner();
            fetchISBN();
        },
        (errorMessage) => {
            // Error scanning, just keep searching
        }
    );
}

async function stopScanner() {
    const modal = document.getElementById('scanner-modal');
    modal.classList.add('hidden');
    
    if (html5QrCode) {
        if (html5QrCode.isScanning) {
            try {
                await html5QrCode.stop();
            } catch (err) {
                console.error("Gagal menghentikan scanner: ", err);
            }
        }
        html5QrCode = null;
    }
}

async function fetchISBN() {
    const isbn = document.getElementById('isbn').value.trim();

    if (!isbn) {
        alert('Masukkan ISBN terlebih dahulu');
        return;
    }

    // UI Feedback
    const btn = document.getElementById('btn-fetch');
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');
    
    btn.disabled = true;
    btnText.textContent = 'Mencari...';
    btnSpinner.classList.remove('hidden');

    try {
        const res = await fetch(`/api/isbn/${isbn}`);

        if (!res.ok) {
            alert('Buku tidak ditemukan di Google Books. Silakan isi form secara manual.');
            return;
        }

        const data = await res.json();

        // Populate fields
        document.getElementById('judul').value = data.judul || '';
        document.getElementById('penulis').value = data.penulis || '';
        document.getElementById('penerbit').value = data.penerbit || '';
        document.getElementById('tahun_terbit').value = data.tahun_terbit || '';
        document.getElementById('deskripsi').value = data.deskripsi || '';
        document.getElementById('cover_url').value = data.cover_url || '';

        // Handle Cover URL Preview
        if (data.cover_url) {
            document.getElementById('cover_preview').src = data.cover_url;
            document.getElementById('cover_section').classList.remove('hidden');
        } else {
            document.getElementById('cover_section').classList.add('hidden');
        }

    } catch (error) {
        console.error(error);
        alert('Terjadi kesalahan saat menghubungi API.');
    } finally {
        btn.disabled = false;
        btnText.textContent = 'Cari Buku';
        btnSpinner.classList.add('hidden');
    }
}
</script>
@endsection
