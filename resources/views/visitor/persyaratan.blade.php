@extends('layouts.app')

@section('title', 'Persyaratan Layanan - ' . ($layanan->name ?? 'Tidak Diketahui'))

@section('content')
<div class="container my-5">

    {{-- HEADER --}}
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary px-3 py-2 mb-3">
            {{ $bidang->bidang ?? '-' }}
        </span>
        <h1 class="fw-bold mt-3">Persyaratan Layanan</h1>
    </div>

    @if($layanan)
        @if($layanan->persyaratans->count())
            @foreach($layanan->persyaratans as $persyaratan)
                <div class="card border-0 shadow-sm rounded-4 mb-5">
                    
                    {{-- CARD HEADER --}}
                    <div class="bg-primary text-white p-4 rounded-top">
                        <h4 class="mb-0 fw-semibold">{{ $layanan->name }}</h4>
                    </div>

                    {{-- CARD BODY --}}
                    <div class="card-body p-4">

                        <div class="row g-4">

                            {{-- Persyaratan --}}
                            <div class="col-md-6">
                                <div class="border rounded-4 p-4 h-100">
                                    <h6 class="fw-semibold text-primary mb-3">Persyaratan</h6>
                                    <ul class="mb-0 ps-3">
                                        @foreach(explode("\n", $persyaratan->prosedur ?? '') as $item)
                                            @if(trim($item) !== '')
                                                <li class="mb-1">{{ $item }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            {{-- Mekanisme --}}
                            <div class="col-md-6">
                                <div class="border rounded-4 p-4 h-100">
                                    <h6 class="fw-semibold text-primary mb-3">Mekanisme</h6>
                                    <ol class="mb-0 ps-3">
                                        @foreach(explode("\n", $persyaratan->mekanisme ?? '') as $item)
                                            @if(trim($item) !== '')
                                                <li class="mb-1">{{ $item }}</li>
                                            @endif
                                        @endforeach
                                    </ol>
                                </div>
                            </div>

                        </div>

                        {{-- INFO RINGKAS --}}
                        <div class="row text-center mt-4 g-3">
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-4 h-100">
                                    <small class="text-muted d-block mb-1">Durasi</small>
                                    <span class="fw-semibold">{{ $persyaratan->durasi ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-4 h-100">
                                    <small class="text-muted d-block mb-1">Biaya</small>
                                    <span class="fw-semibold">{{ $persyaratan->biaya ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-4 h-100">
                                    <small class="text-muted d-block mb-1">Produk Layanan</small>
                                    <span class="fw-semibold">{{ $persyaratan->produk_layanan ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-warning text-center mb-0">
                Belum ada persyaratan untuk layanan ini.
            </div>
        @endif
    @else
        <div class="alert alert-danger text-center">
            Layanan tidak ditemukan.
        </div>
    @endif

    {{-- BACK BUTTON --}}
    <div class="text-center">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4 mt-3">
            Kembali
        </a>
    </div>

</div>
@endsection
