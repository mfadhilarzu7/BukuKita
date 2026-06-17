@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Buku</h2>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>ISBN</label>
            <div style="display:flex; gap:10px;">
                <input type="text" id="isbn" name="isbn" class="form-control" required>
                <button type="button" class="btn btn-primary" onclick="fetchISBN()">
                    Cari
                </button>
            </div>
        </div>

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" id="judul" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Penulis</label>
            <input type="text" id="penulis" name="penulis" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" id="penerbit" name="penerbit" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" id="tahun_terbit" name="tahun_terbit" class="form-control">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="1">
        </div>

        <div class="mb-3">
            <label>Cover Buku</label><br>
            <img id="cover_preview"
                 src=""
                 style="display:none;max-width:120px;border:1px solid #ddd;padding:5px;">
        </div>

        <input type="hidden" id="cover_url" name="cover_url">

        <button type="submit" class="btn btn-success">
            Simpan
        </button>
    </form>
</div>

<script>
async function fetchISBN() {
    const isbn = document.getElementById('isbn').value;

    if (!isbn) {
        alert('Masukkan ISBN terlebih dahulu');
        return;
    }

    try {
        const res = await fetch(`/api/isbn/${isbn}`);

        if (!res.ok) {
            alert('Buku tidak ditemukan');
            return;
        }

        const data = await res.json();

        document.getElementById('judul').value =
            data.judul  '';

        document.getElementById('penulis').value =
            data.penulis  '';

        document.getElementById('penerbit').value =
            data.penerbit  '';

        document.getElementById('tahun_terbit').value =
            data.tahun_terbit  '';

        document.getElementById('deskripsi').value =
            data.deskripsi  '';

        document.getElementById('cover_url').value =
            data.cover_url  '';

        if (data.cover_url) {
            const cover = document.getElementById('cover_preview');
            cover.src = data.cover_url;
            cover.style.display = 'block';
        }

    } catch (error) {
        console.error(error);
        alert('Terjadi kesalahan');
    }
}
</script>
@endsection