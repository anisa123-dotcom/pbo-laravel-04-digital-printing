<?php

namespace App\Http\Controllers;

use App\Models\PrintCategory;
use Illuminate\Http\Request;

class PrintCategoryController extends Controller
{
    public function index()
    {
        $categories = PrintCategory::latest()->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori'  => 'required|string|max:100',
            'tipe_kalkulasi' => 'required|in:offset,large_format,digital',
            'deskripsi'      => 'nullable|string',
        ]);

        PrintCategory::create($validated);
        return back()->with('success', 'Kategori cetak berhasil ditambahkan.');
    }

    public function update(Request $request, PrintCategory $category)
    {
        $validated = $request->validate([
            'nama_kategori'  => 'required|string|max:100',
            'tipe_kalkulasi' => 'required|in:offset,large_format,digital',
            'deskripsi'      => 'nullable|string',
        ]);

        $category->update($validated);
        return back()->with('success', 'Kategori cetak berhasil diperbarui.');
    }

    public function destroy(PrintCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori cetak berhasil dihapus.');
    }
}
