<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instansi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstansiController extends Controller
{
    public function index()
    {
        $instansis = Instansi::all();
        return view('admin.instansi.index', compact('instansis'));
    }

    public function create()
    {
        return view('admin.instansi.create');
    }

    

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'tautan' => 'nullable|url',
        ]);

        $filename = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();

            // simpan ke storage/app/public/instansi
            $file->storeAs('instansi', $filename, 'public');

        }

        Instansi::create([
            'nama' => $request->nama,
            'gambar' => 'instansi/' . $filename,  // simpan TANPA "public/"
            'tautan' => $request->tautan,
        ]);

        return redirect()->route('admin.instansi.index')->with('success', 'Instansi berhasil ditambahkan');
    }


   
    public function edit($id) {
    $instansi = Instansi::findOrFail($id);
    return view('admin.instansi.edit', compact('instansi'));
}


    public function update(Request $request, Instansi $instansi)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tautan' => 'nullable|url',
        ]);

        $data = [
            'nama' => $request->nama,
            'tautan' => $request->tautan,
        ];

        // jika ada upload gambar baru
        if ($request->hasFile('gambar')) {

            // hapus gambar lama
            if ($instansi->gambar && Storage::exists('public/' . $instansi->gambar)) {
                Storage::delete('public/' . $instansi->gambar);
            }

            // upload baru
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('instansi', $filename, 'public');


            // simpan ke database TANPA "public/"
            $data['gambar'] = 'instansi/' . $filename;
        }

        $instansi->update($data);

        return redirect()->route('admin.instansi.index')->with('success', 'Instansi berhasil diperbarui');
    }


    public function destroy(Instansi $instansi)
    {
        if ($instansi->gambar && Storage::exists('public/' . $instansi->gambar)) {
            Storage::delete('public/' . $instansi->gambar);
        }

        $instansi->delete();

        return redirect()->route('admin.instansi.index')->with('success', 'Instansi berhasil dihapus');
    }
}
