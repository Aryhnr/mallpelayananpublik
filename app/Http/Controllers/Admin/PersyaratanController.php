<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Persyaratan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class PersyaratanController extends Controller
{

    public function index(Request $request)
    {
        $query = Persyaratan::with('layanan')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('durasi', 'like', "%{$search}%")
                    ->orWhere('biaya', 'like', "%{$search}%")
                    ->orWhere('produk_layanan', 'like', "%{$search}%")
                    ->orWhereHas('layanan', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $persyaratans = $query->paginate(10)->withQueryString();

        return view('admin.persyaratan.index', compact('persyaratans'));
    }



    public function create()
    {
        $layanans = Layanan::all();
        return view('admin.persyaratan.create', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required',
            'prosedur' => 'required',
            'mekanisme' => 'required',
            'durasi' => 'required',
            'biaya' => 'required',
            'produk_layanan' => 'required',
        ]);

        Persyaratan::create($request->all());

        return redirect()->route('admin.persyaratan.index')
            ->with('success', 'Persyaratan berhasil ditambahkan.');
    }

    public function edit(Persyaratan $persyaratan)
    {
        $layanans = Layanan::all();
        return view('admin.persyaratan.edit', compact('persyaratan', 'layanans'));
    }

    public function update(Request $request, Persyaratan $persyaratan)
    {
        $request->validate([
            'layanan_id' => 'required',
            'prosedur' => 'required',
            'mekanisme' => 'required',
            'durasi' => 'required',
            'biaya' => 'required',
            'produk_layanan' => 'required',
        ]);

        $persyaratan->update($request->all());

        return redirect()->route('admin.persyaratan.index')
            ->with('success', 'Persyaratan berhasil diperbarui.');
    }

    public function destroy(Persyaratan $persyaratan)
    {
        $persyaratan->delete();
        return redirect()->route('admin.persyaratan.index')
            ->with('success', 'Persyaratan berhasil dihapus.');
    }
}
