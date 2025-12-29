<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bidang;

class BidangController extends Controller
{
    // Menampilkan daftar bidang
   
    public function index() {
    $bidangs = Bidang::all();
    return view('admin.bidang.index', compact('bidangs'));
}

    // Tampilkan form tambah bidang
    public function create()
    {
        return view('admin.bidang.create');
    }

    // Simpan bidang baru
    public function store(Request $request)
    {
        $request->validate([
            'bidang' => 'required|string|max:255',
        ], [
            'bidang.required' => 'Nama bidang harus diisi.',
        ]);

        Bidang::create([
            'bidang' => $request->bidang
        ]);

        return redirect()->route('admin.bidang.index')
            ->with('success', 'Bidang berhasil ditambahkan');
    }

    // Tampilkan form edit bidang
    public function edit($id)
    {
        $bidang = Bidang::findOrFail($id);
        return view('admin.bidang.edit', compact('bidang'));
    }

    // Update bidang
    public function update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'bidang' => 'required|string|max:255',
        ]);

        $bidang->update([
            'bidang' => $request->bidang
        ]);

        return redirect()->route('admin.bidang.index')
            ->with('success', 'Bidang berhasil diperbarui');
    }

    // Hapus bidang
    public function destroy(Bidang $bidang)
    {
        $bidang->delete();

        return redirect()->route('admin.bidang.index')
            ->with('success', 'Bidang berhasil dihapus');
    }

    // Method persyaratan untuk menampilkan layanan & persyaratan di bidang
    public function persyaratan(Bidang $bidang)
    {
        // Ambil semua layanan beserta persyaratan di bidang ini
        $layanans = $bidang->layanans()->with('persyaratans')->get();

        return view('admin.bidang.persyaratan', compact('bidang', 'layanans'));
    }
}
