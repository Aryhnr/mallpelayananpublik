<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sarana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SaranaController extends Controller
{
    public function index()
    {
        $saranas = Sarana::latest()->paginate(10);
        return view('admin.sarana.index', compact('saranas'));
    }

    public function create()
    {
        return view('admin.sarana.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'nama'   => 'required|string|max:255',
        'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // 🔥 SATU BARIS INI SAJA
    $path = $request->file('gambar')->store('sarana', 'public');
    // hasil: sarana/namafile.png

    Sarana::create([
        'nama'   => $request->nama,
        'gambar' => $path, // SIMPAN PATH LANGSUNG
    ]);

    return redirect()
        ->route('admin.sarana.index')
        ->with('success', 'Sarana berhasil ditambahkan');
}


    public function edit($id)
    {
        $sarana = Sarana::findOrFail($id);
        return view('admin.sarana.edit', compact('sarana'));
    }

    public function update(Request $request, Sarana $sarana)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama' => $request->nama,
        ];

        // jika upload gambar baru
        if ($request->hasFile('gambar')) {

            // hapus gambar lama
            if ($sarana->gambar && Storage::exists('public/' . $sarana->gambar)) {
                Storage::delete('public/' . $sarana->gambar);
            }

            // upload gambar baru
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('sarana', $filename, 'public');

            // simpan ke DB tanpa "public/"
            $data['gambar'] = 'sarana/' . $filename;
        }

        $sarana->update($data);

        return redirect()
            ->route('admin.sarana.index')
            ->with('success', 'Sarana berhasil diperbarui');
    }

    public function destroy(Sarana $sarana)
    {
        // hapus file fisik
        if ($sarana->gambar && Storage::exists('public/' . $sarana->gambar)) {
            Storage::delete('public/' . $sarana->gambar);
        }

        $sarana->delete();

        return redirect()
            ->route('admin.sarana.index')
            ->with('success', 'Sarana berhasil dihapus');
    }
}
