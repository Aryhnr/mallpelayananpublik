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
            Kontak
        </h1>
        <p class="text-white-50 mt-2 mb-0">
            Informasi Kontak yang Tersedia
        </p>
    </div>
</div>
@endsection

@section('content')
<div class="container py-5">
    <div class="row g-4">

    <div class="col-md-6 col-lg-3">
    <div class="card contact-card h-100 text-center p-4">
        <div class="contact-icon tiktok">
            <i class="fa-brands fa-tiktok"></i>
        </div>
        <h6 class="contact-title">TikTok</h6>
        <p class="contact-desc">@mppbangkalan</p>
        <a href="https://www.tiktok.com/@mppbangkalan"
           target="_blank"
           class="stretched-link"></a>
    </div>
</div>

<div class="col-md-6 col-lg-3">
    <div class="card contact-card h-100 text-center p-4">
        <div class="contact-icon email">
            <i class="fas fa-envelope"></i>
        </div>
        <h6 class="contact-title">Email</h6>
        <p class="contact-desc">dpmptsp@bangkalankab.go.id</p>
        <a href="mailto:dpmptsp@bangkalankab.go.id"
           class="stretched-link"></a>
    </div>
</div>

<div class="col-md-6 col-lg-3">
    <div class="card contact-card h-100 text-center p-4">
        <div class="contact-icon phone">
            <i class="fas fa-phone"></i>
        </div>
        <h6 class="contact-title">Telepon</h6>
        <p class="contact-desc">031 3095 020</p>
    </div>
</div>

<div class="col-md-6 col-lg-3">
    <div class="card contact-card h-100 text-center p-4">
        <div class="contact-icon instagram">
            <i class="fab fa-instagram"></i>
        </div>
        <h6 class="contact-title">Instagram</h6>
        <p class="contact-desc">@mppbangkalan</p>
        <a href="https://www.instagram.com/mppbangkalan/"
           target="_blank"
           class="stretched-link"></a>
    </div>
</div>


</div>

<style>

    .contact-card {
    border: 1px solid #eef1f5;
    border-radius: 14px;
    background: #fff;
    transition: all .3s ease;
    box-shadow: 0 6px 18px rgba(0,0,0,.06);
}

.contact-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,.10);
}

.contact-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    font-size: 22px;
    color: #fff;
}

.contact-icon.tiktok { background: #000; }
.contact-icon.email { background: #0d6efd; }
.contact-icon.phone { background: #198754; }
.contact-icon.instagram {
    background: linear-gradient(135deg,#833ab4,#fd1d1d,#fcb045);
}

.contact-title {
    font-weight: 600;
    margin-bottom: 4px;
    color: #212529;
}

.contact-desc {
    font-size: 0.95rem;
    color: #6c757d;
    margin-bottom: 0;
}

/* Card wrapper */
.contact-card {
    border: none;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    position: relative;
}

.contact-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(0,0,0,0.12);
}

/* Icon wrapper */
.icon-wrapper {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007BFF, #00CFFF);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    transition: transform 0.3s ease, background 0.3s ease;
}

.contact-card:hover .icon-wrapper {
    transform: scale(1.1);
    background: linear-gradient(135deg, #00CFFF, #007BFF);
}

/* Link styling */
.contact-link {
    display: block;
    margin-top: 8px;
    font-weight: 600;
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-card:hover .contact-link {
    color: #007BFF;
}
</style>


    <!-- Google Map -->
    <div class="row mt-5">
        <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
            <div class="position-relative rounded shadow" style="min-height: 450px;">
                <iframe class="position-absolute w-100 h-100 border-0 rounded"
                        style="object-fit: cover;"
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15838.594371548501!2d112.7434568!3d-7.0505145!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd805b9e369e391%3A0x85ecda9f6b84e4f0!2sMal%20Pelayanan%20Publik%20MPP%20Bangkalan!5e0!3m2!1sid!2sid!4v1732447945433!5m2!1sid!2sid"
                        allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-scale {
        transition: transform 0.3s;
    }

    .hover-scale:hover {
        transform: translateY(-5px);
    }

    .card a {
        color: #0d6efd;
        text-decoration: none;
        transition: color 0.3s;
    }

    .card a:hover {
        color: #084298;
    }
</style>
@endsection
