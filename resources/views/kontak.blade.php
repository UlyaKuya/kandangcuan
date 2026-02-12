@extends('layouts.app')

@section('content')

{{-- HERO KONTAK --}}
<div class="bg-light rounded-4 p-4 p-md-5 mb-5 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-7 mb-4 mb-md-0">
            <h1 class="fw-bold mb-3">
                Hubungi Peternakan Kami
            </h1>
            <p class="text-muted mb-4">
                Konsultasi gratis seputar ayam kampung, edukasi peternakan,
                dan peluang usaha untuk pemula & pensiunan.
            </p>

            <a href="https://wa.me/628XXXXXXXXX" target="_blank"
               class="btn btn-success me-2 mb-2">
                💬 WhatsApp Langsung
            </a>
            <a href="#form" class="btn btn-outline-success mb-2">
                ✍️ Isi Form
            </a>
        </div>

        <div class="col-md-5 text-center">
            <img src="{{ asset('images/kontak-hero.jpg') }}"
                 class="img-fluid rounded-4"
                 alt="Kontak Peternakan Ayam Kampung">
        </div>
    </div>
</div>

{{-- INFO KONTAK --}}
<div class="row text-center mb-5 g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">📍</div>
                <h6 class="fw-bold mt-2">Lokasi</h6>
                <p class="text-muted small mb-0">
                    Malang, Jawa Timur
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">📞</div>
                <h6 class="fw-bold mt-2">Telepon</h6>
                <p class="text-muted small mb-0">
                    08xx-xxxx-xxxx
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">🕒</div>
                <h6 class="fw-bold mt-2">Jam Layanan</h6>
                <p class="text-muted small mb-0">
                    08.00 – 17.00 WIB
                </p>
            </div>
        </div>
    </div>
</div>

{{-- FORM KONTAK --}}
<div id="form" class="mb-4 text-center">
    <h3 class="fw-bold">Form Konsultasi</h3>
    <p class="text-muted">
        Tinggalkan pesan, kami akan menghubungi Anda
    </p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text"
                               class="form-control form-control-lg"
                               placeholder="Contoh: Pak Budi">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor WhatsApp</label>
                        <input type="text"
                               class="form-control form-control-lg"
                               placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pesan</label>
                        <textarea rows="4"
                                  class="form-control form-control-lg"
                                  placeholder="Saya tertarik edukasi / ternak ayam kampung..."></textarea>
                    </div>

                    <button class="btn btn-success btn-lg w-100">
                        Kirim Pesan
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

{{-- CTA BAWAH --}}
<div class="text-center mt-5 p-4 p-md-5 bg-success text-white rounded-4">
    <h4 class="fw-bold mb-2">
        Mau Mulai Ternak Ayam Kampung?
    </h4>
    <p class="mb-4">
        Kami siap dampingi dari nol, cocok untuk pensiunan
    </p>
    <a href="https://wa.me/6288803335694" target="_blank"
       class="btn btn-light me-2 mb-2">
        Chat WhatsApp
    </a>
    <a href="/edukasi" class="btn btn-outline-light mb-2">
        Lihat Edukasi
    </a>
</div>

@endsection
