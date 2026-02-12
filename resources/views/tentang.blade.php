@extends('layouts.app')

@section('content')

<div class="container py-4 py-md-5">

    {{-- HERO ABOUT --}}
    <div class="bg-light rounded-4 p-4 p-md-5 shadow-sm mb-5">
        <div class="row align-items-center">

            {{-- TEXT --}}
            <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                <h2 class="fw-bold mb-3">
                    Tentang Peternakan Kami
                </h2>

                <p class="text-muted">
                    Peternakan Ayam Kampung kami berdiri sebagai usaha mandiri
                    yang fokus pada pembibitan, pembesaran, dan penjualan ayam
                    kampung berkualitas.
                </p>

                <p class="text-muted mb-4">
                    Kami mengutamakan pakan alami, perawatan higienis, dan sistem
                    pemeliharaan sehat untuk menghasilkan ayam kampung yang
                    aman, sehat, dan bernilai gizi tinggi.
                </p>

                <a href="/kontak" class="btn btn-success w-100 w-md-auto">
                    📞 Hubungi Kami
                </a>
            </div>

            {{-- IMAGE --}}
            <div class="col-md-6 text-center">
                <img src="{{ asset('images/ayam1.jpg') }}"
                     class="img-fluid rounded-4 shadow-sm"
                     alt="Peternakan Ayam Kampung">
            </div>

        </div>
    </div>


    {{-- KEUNGGULAN --}}
    <div class="text-center mb-4">
        <h4 class="fw-bold">Kenapa Pilih Kami?</h4>
        <p class="text-muted small">
            Komitmen kami dalam menjaga kualitas & kepercayaan pelanggan
        </p>
    </div>

    <div class="row g-4">

        <div class="col-12 col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body">
                    <div class="fs-2 mb-2">🐔</div>
                    <h6 class="fw-bold">Berpengalaman</h6>
                    <p class="text-muted small mb-0">
                        Lebih dari 3 tahun mengelola peternakan ayam kampung secara konsisten.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body">
                    <div class="fs-2 mb-2">🌱</div>
                    <h6 class="fw-bold">Komitmen Kualitas</h6>
                    <p class="text-muted small mb-0">
                        Mengutamakan kesehatan ayam dan standar pemeliharaan yang baik.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body">
                    <div class="fs-2 mb-2">📍</div>
                    <h6 class="fw-bold">Lokasi Strategis</h6>
                    <p class="text-muted small mb-0">
                        Berlokasi di Malang, Jawa Timur dan siap melayani berbagai kebutuhan.
                    </p>
                </div>
            </div>
        </div>

    </div>


    {{-- CTA BAWAH --}}
    <div class="text-center mt-5 p-4 p-md-5 bg-success text-white rounded-4">
        <h5 class="fw-bold mb-2">
            Ingin Tahu Lebih Banyak?
        </h5>
        <p class="mb-4">
            Kami terbuka untuk kerja sama, pembelian, maupun kunjungan edukasi.
        </p>
        <a href="/kontak" class="btn btn-light w-100 w-md-auto">
            Kontak Sekarang
        </a>
    </div>

</div>

@endsection
