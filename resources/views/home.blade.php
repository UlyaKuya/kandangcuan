@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<div class="bg-light rounded-4 p-4 p-md-5 mb-5 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-success mb-4">
                Selamat datang 
            </h2>
            <p class="text-muted mb-4">
                Cari ayam langsung dari kandang, sehat, segar, dan terpercaya ??
            </p>

            <a href="#produk" class="btn btn-success px-4">
                🔥 Lihat Produk
            </a>
        </div>
    </div>
</div>


{{-- SLIDER PRODUK PREMIUM --}}
@if(isset($products) && $products->count())

<div id="produkSlider"
     class="carousel slide carousel-fade mb-5"
     data-bs-ride="carousel"
     data-bs-interval="3500">

    <div class="carousel-inner rounded-4 shadow-sm">

        @foreach($products->take(5) as $index => $p)
        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
            <div class="position-relative">

                <img src="{{ asset('storage/'.$p->foto) }}"
                     class="d-block w-100 slider-img"
                     alt="{{ $p->nama }}">

                <div class="slider-overlay d-flex align-items-center">
                    <div class="container text-white">
                        <h3 class="fw-bold">{{ $p->nama }}</h3>
                        <p class="fs-5 mb-2">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </p>

                        {{-- STOK DI SLIDER --}}
                        @if($p->stok > 0)
                            <span class="badge bg-success mb-3">
                                Stok hari ini : {{ $p->stok }}
                            </span>
                        @else
                            <span class="badge bg-danger mb-3">
                                Stok Habis
                            </span>
                        @endif

                        <br>
                        <a href="/kontak" class="btn btn-light btn-sm {{ $p->stok <= 0 ? 'disabled' : '' }}">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @endforeach

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#produkSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#produkSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

@endif


{{-- PRODUK SECTION --}}
<div id="produk" class="mb-4 text-center">
    <h3 class="fw-bold text-success">🔥 Produk Unggulan Kami</h3>
    <p class="text-muted">
        Update produk langsung dari kandang
    </p>
</div>

<div class="row g-4">

@if(isset($products) && $products->count())

    @foreach($products as $p)
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card product-card border-0 shadow-sm h-100">

            <div class="overflow-hidden">
                <img src="{{ asset('storage/'.$p->foto) }}"
                     class="card-img-top product-img"
                     alt="{{ $p->nama }}">
            </div>

            <div class="card-body">
                <h5 class="fw-bold">{{ $p->nama }}</h5>

                <p class="text-muted small">
                    {{ \Illuminate\Support\Str::limit($p->deskripsi, 90) }}
                </p>

                {{-- STATUS STOK --}}
                <div class="mb-3">
                    @if($p->stok > 5)
                        <span class="badge bg-success">
                            Stok hari ini: {{ $p->stok }}
                        </span>
                    @elseif($p->stok > 0)
                        <span class="badge bg-warning text-dark">
                            Hampir Habis ({{ $p->stok }})
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Stok Habis
                        </span>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-success fs-5">
                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                    </span>

                    <a href="/kontak"
                       class="btn btn-sm btn-success {{ $p->stok <= 0 ? 'disabled' : '' }}">
                        Pesan
                    </a>
                </div>
            </div>

        </div>
    </div>
    @endforeach

@else

    <div class="col-12 text-center">
        <p class="text-muted">Belum ada produk tersedia.</p>
        <a href="/kontak" class="btn btn-success me-2 mb-2">
            📞 Konsultasi & Pemesanan
        </a>
    </div>

@endif

</div>


{{-- STYLE TAMBAHAN --}}
<style>
.slider-img {
    height: 420px;
    object-fit: cover;
}

.slider-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, rgba(0,0,0,0.65), rgba(0,0,0,0.2));
}

.product-img {
    height: 260px;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.product-card:hover .product-img {
    transform: scale(1.08);
}

@media (max-width: 768px) {
    .slider-img {
        height: 260px;
    }
}
</style>

@endsection
