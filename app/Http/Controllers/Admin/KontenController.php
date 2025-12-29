<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    // Tampilkan halaman index Blade
    public function index()
    {
        $kontens = Konten::all();
        return view('admin.konten.index', compact('kontens'));
    }

    // Form tambah konten
    public function create()
    {
        return view('admin.konten.create');
    }

    // Simpan konten baru
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|unique:kontens,key',
            'type' => 'required|in:text,image,mixed',
            'value' => 'required_without:images',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $data = [
            'key' => $request->key,
            'type' => $request->type,
            'value' => $request->value ?? null,
        ];

        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('konten', 'public');
            }
            $data['value'] = json_encode($images);
        }

        Konten::create($data);
        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil ditambahkan');
    }

    // Form edit konten
    public function edit($id)
    {
        $konten = Konten::findOrFail($id);
        return view('admin.konten.edit', compact('konten'));
    }

    // Update konten
    public function update(Request $request, $id)
    {
        $konten = Konten::findOrFail($id);

        $request->validate([
            'type' => 'in:text,image,mixed',
            'value' => 'nullable',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->has('type')) $konten->type = $request->type;

        if ($request->hasFile('images')) {
            if ($konten->isImage() && is_array($konten->value)) {
                foreach ($konten->value as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('konten', 'public');
            }
            $konten->value = $images;
        } elseif ($request->has('value')) {
            $konten->value = $request->value;
        }

        $konten->save();
        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil diperbarui');
    }

    // Hapus konten
    public function destroy($id)
    {
        $konten = Konten::findOrFail($id);

        if ($konten->isImage() && is_array($konten->value)) {
            foreach ($konten->value as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $konten->delete();
        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil dihapus');
    }
}
