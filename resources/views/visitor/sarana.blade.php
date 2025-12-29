@extends('layouts.app')

{{-- ================= HEADER ================= --}}
@section('header')
@php
$bannerUrl = $banner
? asset('storage/' . (is_array($banner) ? $banner[0] : $banner))
: asset('images/default-banner.jpg');
@endphp

<div class="container-fluid page-header py-5 mb-5 position-relative"
    style="background-image: url('{{ $bannerUrl }}'); background-size: cover; background-position: center;">

    {{-- Overlay --}}
    <div class="position-absolute top-0 start-0 w-100 h-100"
        style="background: rgba(0,0,0,0.5);"></div>

    {{-- Header Content --}}
    <div class="container py-5 position-relative text-start" style="z-index:2;">
        <h1 class="display-5 fw-bold text-white mb-0">
            Fasilitas
        </h1>
        <p class="text-white-50 mt-2 mb-0">
            Daftar Fasilitas yang Tersedia
        </p>
    </div>
</div>
@endsection

<style>
    /* ======= FACILITY CARD COMPANY PROFILE ======= */
    .facility-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .facility-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.12);
    }

    .facility-img {
        width: 100%;
        height: 220px;
        background: #f2f2f2;
    }

    .facility-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .facility-body {
        padding: 22px;
        text-align: center;
        margin-top: auto;
    }

    .facility-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    /* responsive optional */
    @media (max-width: 768px) {
        .facility-img {
            height: 180px;
        }
    }
</style>

@section('content')
<section class="container-xxl py-5">
    <div class="container">
        <h2 class="display-5 text-center mb-5">Fasilitas</h2>
        <div class="row g-4">
            @foreach ($saranas as $sarana)
            <div class="col-lg-4 col-md-6">
                <div class="facility-card h-100">

                    <div class="facility-img">
                        <img src="{{ asset('storage/' . $sarana->gambar) }}"
                            alt="{{ $sarana->nama }}">
                    </div>

                    <div class="facility-body">
                        <h5 class="facility-title">{{ $sarana->nama }}</h5>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection