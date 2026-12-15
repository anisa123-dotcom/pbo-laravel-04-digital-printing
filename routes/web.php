<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaperMaterialController;
use App\Http\Controllers\PrintProductController;
use App\Http\Controllers\PrintCategoryController;
use App\Models\Order;
use App\Models\PaperMaterial;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->role === 'admin') {
        $totalOrders   = Order::count();
        $pendapatan    = Order::where('status_pembayaran', 'Lunas')->sum('total_harga');
        $dalamProduksi = Order::whereIn('status_produksi', ['Desain', 'Cetak', 'Finishing'])->count();
        $stokMenipis   = PaperMaterial::where('stok_tersedia', '<', 50)->get();
        $recentOrders  = Order::with('user')->latest()->take(5)->get();

        return view('dashboard', compact('totalOrders', 'pendapatan', 'dalamProduksi', 'stokMenipis', 'recentOrders'));
    }

    $myOrders = Order::with('items.product')->where('user_id', $user->id)->latest()->get();
    return view('dashboard', compact('myOrders'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // 4 Entitas CRUD Utama
    Route::resource('orders', OrderController::class);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::resource('materials', PaperMaterialController::class);
    Route::resource('products', PrintProductController::class);
    Route::resource('categories', PrintCategoryController::class);

    // Laporan Rekapitulasi Keuangan & Produksi (Khusus Admin)
    Route::get('/laporan', function () {
        abort_if(Auth::user()->role !== 'admin', 403, 'Hanya Admin yang dapat mengakses laporan.');
        $orders = Order::with(['user', 'items.product'])->where('status_pembayaran', 'Lunas')->latest()->get();
        $totalOmzet = $orders->sum('total_harga');
        return view('laporan.index', compact('orders', 'totalOmzet'));
    })->name('laporan.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
