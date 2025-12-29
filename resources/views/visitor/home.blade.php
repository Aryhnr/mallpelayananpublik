@extends('layouts.app')

{{-- ================= HEADER / CAROUSEL ================= --}}
@section('header')
@isset($carousel)
@if(count($carousel))
<section class="gsap-carousel">
    <div id="homepageCarousel"
        class="carousel slide"
        data-bs-ride="carousel"
        aria-label="Homepage Carousel">

        <div class="carousel-indicators">
            @foreach($carousel as $i => $image)
            <button type="button"
                data-bs-target="#homepageCarousel"
                data-bs-slide-to="{{ $i }}"
                class="{{ $i === 0 ? 'active' : '' }}"
                aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                aria-label="Slide {{ $i + 1 }}">
            </button>
            @endforeach
        </div>

        <div class="carousel-inner">
            @foreach($carousel as $i => $image)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/'.$image) }}"
                    class="d-block w-100 carousel-img"
                    alt="Slide {{ $i + 1 }}"
                    loading="lazy">
            </div>
            @endforeach
        </div>

        <button class="carousel-control-prev"
            type="button"
            data-bs-target="#homepageCarousel"
            data-bs-slide="prev"
            aria-label="Previous Slide">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next"
            type="button"
            data-bs-target="#homepageCarousel"
            data-bs-slide="next"
            aria-label="Next Slide">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>
@endif
@endisset
@endsection


{{-- ================= CONTENT ================= --}}
@section('content')
<section class="py-5 bg-light content-section">
    <div class="container">

        {{-- ================= LATAR BELAKANG ================= --}}
        @isset($latarBelakang)
        <section class="row justify-content-center mb-5 gsap-section">
            <div class="col-lg-10">
                <article class="card content-card">
                    <div class="card-body">
                        <h2 class="section-title gsap-title">
                            <span class="icon"></span> Latar Belakang
                        </h2>
                        <p class="text-justify mb-0">
                            {{ $latarBelakang }}
                        </p>
                    </div>
                </article>
            </div>
        </section>
        @endisset


        {{-- ================= VISI & MISI ================= --}}
        @isset($visi, $misi)
        <section class="row justify-content-center mb-5 gsap-section">
            <div class="col-lg-10">
                <article class="card content-card">
                    <div class="card-body">

                        <h2 class="section-title gsap-title">
                            <span class="icon"></span> Visi dan Misi Organisasi
                        </h2>

                        {{-- VISI --}}
                        @if($visi)
                        @php
                        $visiList = is_array($visi)
                        ? $visi
                        : preg_split('/[\r\n]+/', $visi, -1, PREG_SPLIT_NO_EMPTY);
                        @endphp

                        <div class="mb-4">
                            <h6 class="fw-semibold text-primary">Visi</h6>
                            <ul class="styled-list">
                                @foreach($visiList as $item)
                                <li>{{ trim($item) }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- MISI --}}
                        @if($misi)
                        @php
                        $misiList = is_array($misi)
                        ? $misi
                        : preg_split('/\d+\.\s*/', $misi, -1, PREG_SPLIT_NO_EMPTY);
                        @endphp

                        <div>
                            <h6 class="fw-semibold text-primary">Misi</h6>
                            <ul class="styled-list">
                                @foreach($misiList as $item)
                                <li>{{ rtrim(trim($item), ';') }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                    </div>
                </article>
            </div>
        </section>
        @endisset


        {{-- ================= KODE ETIK ================= --}}
        @isset($kodeEtik)
        <section class="row justify-content-center mb-5 gsap-section">
            <div class="col-lg-10">
                <article class="card content-card">
                    <div class="card-body">
                        <h2 class="section-title gsap-title">
                            <span class="icon"></span> Kode Etik Pelayanan
                        </h2>

                        <ul class="styled-list mb-0">
                            @foreach(explode("\n", $kodeEtik) as $item)
                            @if(trim($item))
                            <li>{{ trim($item) }}</li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </article>
            </div>
        </section>
        @endisset


        {{-- ================= MAKLUMAT PELAYANAN ================= --}}
        @isset($maklumatPelayanan)
        <section class="row justify-content-center mb-5 gsap-section">
            <div class="col-lg-10">
                <article class="card content-card highlight-card">
                    <div class="card-body">
                        <h2 class="section-title gsap-title">
                            <span class="icon"></span> Maklumat Pelayanan
                        </h2>

                        <ol class="styled-number-list mb-0">
                            @foreach(explode("\n", $maklumatPelayanan) as $item)
                            @if(trim($item))
                            <li>{{ trim($item) }}</li>
                            @endif
                            @endforeach
                        </ol>
                    </div>
                </article>
            </div>
        </section>
        @endisset

    </div>
</section>

{{-- ================= INSTANSI TERKAIT ================= --}}
@isset($instansis)
@if($instansis->count())
<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fw-bold text-center mb-4 gsap-title">
            Instansi Terkait
        </h2>

        <div class="row g-4">
            @foreach($instansis as $instansi)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 instansi-card">
                    <img src="{{ asset('storage/'.$instansi->gambar) }}"
                        class="card-img-top"
                        alt="{{ $instansi->nama }}"
                        loading="lazy">
                    <div class="card-body text-center">
                        <h6 class="fw-semibold">{{ $instansi->nama }}</h6>
                        <a href="{{ $instansi->tautan }}"
                            target="_blank"
                            rel="noopener"
                            class="small text-primary">
                            {{ $instansi->tautan }}
                        </a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>

    </div>
</section>
@endif
@endisset


{{-- ================= STRUKTUR ORGANISASI ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fw-bold text-center mb-4 gsap-title">
            Struktur Organisasi
        </h2>

        <div class="row justify-content-center gsap-fade-up">
            <div class="col-lg-10">
                <article class="card border">
                    <div class="card-body text-center">
                        <img src="{{ asset('images/struktur.png') }}"
                            class="img-fluid"
                            alt="Struktur Organisasi">
                    </div>
                </article>
            </div>
        </div>

    </div>
</section>
@endsection