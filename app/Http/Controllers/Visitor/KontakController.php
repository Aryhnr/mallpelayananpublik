<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Konten;

class KontakController extends Controller
{
    public function index()
    {
        // Ambil banner khusus halaman kontak dari tabel kontens
        $bannerKonten = Konten::where('key', 'banner_kontak')->first();
        $banner = $bannerKonten ? $bannerKonten->value : null;

        return view('visitor.kontak', compact('banner'));
    }
}
