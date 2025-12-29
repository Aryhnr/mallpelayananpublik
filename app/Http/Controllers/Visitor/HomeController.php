<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use App\Models\Instansi;

class HomeController extends Controller
{
    public function index()
    {
        // Carousel
        $carouselKonten = Konten::where('key','carousel')->first();
        $carousel = [];
        if($carouselKonten) {
            // decode JSON jika tipe array
            $carousel = is_array($carouselKonten->value) 
                ? $carouselKonten->value 
                : (is_string($carouselKonten->value) ? json_decode($carouselKonten->value, true) : [$carouselKonten->value]);
        }

        // Latar belakang
        $latarBelakangKonten = Konten::where('key','latar_belakang')->first();
        $latarBelakang = $latarBelakangKonten ? $latarBelakangKonten->value : null;

        // Visi & Misi
        $visi = Konten::where('key','visi')->first()->value ?? null;
        $misi = Konten::where('key','misi')->first()->value ?? null;

        // Kode Etik & Maklumat
        $kodeEtik = Konten::where('key','kode_etik')->first()->value ?? null;
        $maklumatPelayanan = Konten::where('key','maklumat_pelayanan')->first()->value ?? null;

        // Instansi
        $instansis = Instansi::all();

        // Kirim semua data ke view
        return view('visitor.home', compact(
            'carousel',
            'latarBelakang',
            'visi',
            'misi',
            'kodeEtik',
            'maklumatPelayanan',
            'instansis'
        ));
    }
}
