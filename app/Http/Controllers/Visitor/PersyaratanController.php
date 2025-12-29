<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Layanan;

class PersyaratanController extends Controller
{
    public function show(Bidang $bidang, Layanan $layanan)
    {
        // Pastikan layanan ini milik bidang ini
        if ($layanan->bidang_id != $bidang->id) {
            abort(404);
        }

        // Load persyaratan
        $layanan->load('persyaratans');

        return view('visitor.persyaratan', compact('bidang', 'layanan'));
    }
}
