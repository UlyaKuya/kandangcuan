@extends('layouts.app')

@section('content')

<div class="container mt-4" style="max-width:600px;">
    <h3 class="mb-4 text-center text-success">📦 Tambah Produk (Multi-Foto)</h3>

    <form action="/admin/produk/store" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
        </div>

        {{-- Harga --}}
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        {{-- Stok --}}
        <div class="mb-3">
            <label class="form-label">Stok Hari Ini</label>
            <input type="number" name="stok" class="form-control" required>
        </div>

        {{-- Foto Produk --}}
        <div class="mb-3">
            <label class="form-label">Foto Produk (Bisa pilih lebih dari 1)</label>
            <input type="file" name="fotos[]" class="form-control" accept="image/*" multiple onchange="previewImages(event)">
        </div>

        {{-- Preview Foto --}}
        <div id="previewContainer" class="d-flex flex-wrap gap-2 mb-3"></div>

        {{-- Tombol Submit --}}
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success btn-lg">💾 Simpan Produk</button>
        </div>
    </form>
</div>

{{-- Script Preview Foto --}}
<script>
function previewImages(event){
    const files = event.target.files;
    const container = document.getElementById('previewContainer');
    container.innerHTML = ''; // clear preview

    Array.from(files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e){
            const div = document.createElement('div');
            div.style.position = 'relative';
            div.style.display = 'inline-block';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.width = '100px';
            img.style.height = '100px';
            img.style.objectFit = 'cover';
            img.classList.add('img-thumbnail');

            // Tombol hapus
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.innerHTML = '✖';
            btn.style.position = 'absolute';
            btn.style.top = '2px';
            btn.style.right = '2px';
            btn.className = 'btn btn-sm btn-danger';
            btn.onclick = () => {
                div.remove();
                removeFile(index);
            }

            div.appendChild(img);
            div.appendChild(btn);
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

// Hapus file dari input (tidak submit)
function removeFile(index){
    const input = document.querySelector('input[name="fotos[]"]');
    const dt = new DataTransfer();
    const { files } = input;

    Array.from(files).forEach((file, i) => {
        if(i !== index){
            dt.items.add(file);
        }
    });

    input.files = dt.files;
}
</script>

@endsection
