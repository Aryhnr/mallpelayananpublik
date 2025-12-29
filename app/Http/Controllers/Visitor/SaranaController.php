<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Sarana;
use App\Models\Konten;

class SaranaController extends Controller
{
    public function index()
    {
        // Ambil semua sarana
        $saranas = Sarana::all();

        // Ambil banner khusus halaman sarana dari kontens
        $bannerKonten = Konten::where('key', 'banner_sarana')->first();
        $banner = $bannerKonten ? $bannerKonten->value : null;

        return view('visitor.sarana', compact('saranas', 'banner'));
    }
}
