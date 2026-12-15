<?php

namespace App\Http\Controllers;

use App\Models\PaperMaterial;
use Illuminate\Http\Request;

class PaperMaterialController extends Controller
{
    public function index()
    {
        $materials = PaperMaterial::latest()->get();
        return view('materials.index', compact('materials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan'     => 'required|string|max:150',
            'harga_per_unit' => 'required|numeric|min:0',
            'stok_tersedia'  => 'required|numeric|min:0',
            'satuan'         => 'required|in:lembar,meter',
        ]);

        PaperMaterial::create($validated);
        return back()->with('success', 'Bahan cetak berhasil ditambahkan.');
    }

    public function update(Request $request, PaperMaterial $material)
    {
        $validated = $request->validate([
            'nama_bahan'     => 'required|string|max:150',
            'harga_per_unit' => 'required|numeric|min:0',
            'stok_tersedia'  => 'required|numeric|min:0',
            'satuan'         => 'required|in:lembar,meter',
        ]);

        $material->update($validated);
        return back()->with('success', 'Bahan cetak berhasil diperbarui.');
    }

    public function destroy(PaperMaterial $material)
    {
        $material->delete();
        return back()->with('success', 'Bahan cetak berhasil dihapus.');
    }
}
