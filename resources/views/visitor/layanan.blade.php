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
            Layanan
        </h1>
        <p class="text-white-50 mt-2 mb-0">
            Daftar Layanan Publik yang Tersedia
        </p>
    </div>
</div>
@endsection

{{-- ================= CONTENT ================= --}}
@section('content')
<div class="container-xxl py-5">
<div class="container">

   {{-- ================= SEARCH ================= --}}
<div class="mb-4">
    <label for="searchLayanan" class="form-label fw-semibold visually-hidden">
        Cari Layanan
    </label>
    <input type="text"
           id="searchLayanan"
           class="form-control shadow-sm rounded-pill"
           placeholder="Cari Layanan..."
           style="border: 2px solid #6F4E37; background-color: #fff;">
</div>


    {{-- ================= ACCORDION ================= --}}
    <div class="accordion accordion-flush" id="accordionLayanan">

        @forelse($bidangs as $bidang)
        <div class="accordion-item border bidang-item mb-3">

            {{-- Header --}}
            <h2 class="accordion-header" id="heading{{ $bidang->id }}">
                <button class="accordion-button collapsed fw-semibold text-dark bg-light"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $bidang->id }}"
                        aria-expanded="false"
                        aria-controls="collapse{{ $bidang->id }}">
                    {{ $bidang->bidang }}
                </button>
            </h2>

            {{-- Body --}}
            <div id="collapse{{ $bidang->id }}"
                 class="accordion-collapse collapse"
                 data-bs-parent="#accordionLayanan">

                <div class="accordion-body px-0">

                    <ul class="list-group list-group-flush">

                        @forelse($bidang->layanans as $layanan)
                        <li class="list-group-item d-flex justify-content-between align-items-center layanan-item py-3">

                            <span>
                                {{ $layanan->name }}
                            </span>

                            <a href="{{ route('bidang.layanan.persyaratan', [
                                    'bidang' => $bidang->id,
                                    'layanan' => $layanan->id
                                ]) }}"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Detail
                            </a>

                        </li>
                        @empty
                        <li class="list-group-item text-muted">
                            Tidak terdapat layanan pada bidang ini
                        </li>
                        @endforelse

                    </ul>

                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-muted">
            Data bidang layanan belum tersedia
        </p>
        @endforelse

    </div>

    {{-- ================= EMPTY RESULT ================= --}}
    <div id="emptyResult"
         class="text-center text-muted mt-4 d-none">
        Layanan yang Anda cari tidak ditemukan
    </div>

</div>
</div>
@endsection

{{-- ================= SCRIPT ================= --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchLayanan');
    const bidangItems = document.querySelectorAll('.bidang-item');
    const emptyResult = document.getElementById('emptyResult');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        let found = false;

        bidangItems.forEach(bidang => {
            let bidangMatch = false;

            bidang.querySelectorAll('.layanan-item').forEach(item => {
                const match = item.textContent.toLowerCase().includes(keyword);
                item.style.display = match ? 'flex' : 'none';
                if (match) bidangMatch = true;
            });

            bidang.style.display = bidangMatch || keyword === '' ? '' : 'none';
            if (bidangMatch) found = true;
        });

        emptyResult.classList.toggle('d-none', found || keyword === '');
    });

});
</script>
@endpush
