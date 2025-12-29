<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Konten;

class LayananController extends Controller
{
    public function index()
    {
        // Ambil banner dari tabel kontens
        $bannerKonten = Konten::where('key', 'banner_layanan')->first();
        $banner = $bannerKonten ? $bannerKonten->value : null;

        // Ambil semua bidang beserta layanannya
        $bidangs = Bidang::with('layanans')->get();

        return view('visitor.layanan', compact('bidangs', 'banner'));
    }
}
