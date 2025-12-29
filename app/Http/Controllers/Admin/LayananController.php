<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Bidang;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        // ambil layanan beserta relasi bidang, ubah paginate sesuai kebutuhan
        $layanans = Layanan::with('bidang')->orderBy('id', 'desc')->paginate(15);
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        $bidangs = Bidang::orderBy('bidang')->get();
        return view('admin.layanan.create', compact('bidangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bidang_id' => 'required|exists:bidangs,id',
        ]);

        Layanan::create([
            'name' => $request->name,
            'bidang_id' => $request->bidang_id,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        $bidangs = Bidang::orderBy('bidang')->get();
        return view('admin.layanan.edit', compact('layanan', 'bidangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bidang_id' => 'required|exists:bidangs,id',
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update([
            'name' => $request->name,
            'bidang_id' => $request->bidang_id,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
