<?php

namespace App\Http\Controllers;

use App\Models\PrintProduct;
use App\Models\PrintCategory;
use Illuminate\Http\Request;

class PrintProductController extends Controller
{
    public function index()
    {
        $products   = PrintProduct::with('category')->latest()->get();
        $categories = PrintCategory::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:print_categories,id',
            'nama_produk'   => 'required|string|max:150',
            'harga_dasar'   => 'required|numeric|min:0',
            'minimal_order' => 'required|integer|min:1',
        ]);

        PrintProduct::create($validated);
        return back()->with('success', 'Produk cetak berhasil ditambahkan.');
    }

    public function update(Request $request, PrintProduct $product)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:print_categories,id',
            'nama_produk'   => 'required|string|max:150',
            'harga_dasar'   => 'required|numeric|min:0',
            'minimal_order' => 'required|integer|min:1',
        ]);

        $product->update($validated);
        return back()->with('success', 'Produk cetak berhasil diperbarui.');
    }

    public function destroy(PrintProduct $product)
    {
        $product->delete();
        return back()->with('success', 'Produk cetak berhasil dihapus.');
    }
}
