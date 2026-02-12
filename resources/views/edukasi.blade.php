@extends('layouts.app')

@section('content')

{{-- HERO EDUKASI --}}
<div class="bg-light rounded-4 p-4 p-md-5 mb-5 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-7 mb-4 mb-md-0">
            <h1 class="fw-bold mb-3">
                Edukasi Peternakan Ayam Kampung
            </h1>
            <p class="text-muted mb-4">
                Program belajar ternak ayam kampung yang sederhana, sehat,
                dan cocok untuk pemula, keluarga, hingga pensiunan.
            </p>

            <a href="#program" class="btn btn-success me-2 mb-2">
                🎓 Lihat Program
            </a>
            <a href="/kontak" class="btn btn-outline-success mb-2">
                📞 Daftar Kunjungan
            </a>
        </div>

        <div class="col-md-5 text-center">
            <img src="{{ asset('images/ayam6.jpg') }}"
                 class="img-fluid rounded-4"
                 alt="Edukasi Peternakan Ayam Kampung">
        </div>
    </div>
</div>

{{-- KEUNGGULAN EDUKASI --}}
<div class="row text-center mb-5 g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">👴</div>
                <h6 class="fw-bold mt-2">Ramah Pensiunan</h6>
                <p class="text-muted small mb-0">
                    Materi pelan, praktis, tanpa istilah ribet.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">🐔</div>
                <h6 class="fw-bold mt-2">Praktek Langsung</h6>
                <p class="text-muted small mb-0">
                    Lihat kandang, pakan, dan perawatan secara nyata.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">💰</div>
                <h6 class="fw-bold mt-2">Peluang Usaha</h6>
                <p class="text-muted small mb-0">
                    Cocok untuk usaha sampingan di rumah.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- PROGRAM EDUKASI --}}
<div id="program" class="mb-4 text-center">
    <h3 class="fw-bold">Program Edukasi</h3>
    <p class="text-muted">
        Pilih program sesuai kebutuhan Anda
    </p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold">🔰 Edukasi Pemula</h5>
                <p class="text-muted">
                    Pengenalan kandang, pakan, dan perawatan dasar ayam kampung.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold">👨‍👩‍👧 Edukasi Keluarga</h5>
                <p class="text-muted">
                    Cocok untuk anak & keluarga belajar ternak sehat.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold">👴 Edukasi Pensiunan</h5>
                <p class="text-muted">
                    Fokus usaha ringan, biaya terkendali, hasil nyata.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- CTA BAWAH --}}
<div class="text-center mt-5 p-4 p-md-5 bg-success text-white rounded-4">
    <h4 class="fw-bold mb-2">
        Siap Belajar & Mulai Beternak?
    </h4>
    <p class="mb-4">
        Hubungi kami untuk jadwal edukasi dan kunjungan
    </p>
    <a href="/kontak" class="btn btn-light me-2 mb-2">
        Daftar Sekarang
    </a>
    <a href="/" class="btn btn-outline-light mb-2">
        Kembali ke Home
    </a>
</div>

@endsection
