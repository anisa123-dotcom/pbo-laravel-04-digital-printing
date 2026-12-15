<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PrintProduct;
use App\Models\PaperMaterial;
use App\Services\OrderPricingService;
use App\Services\InvoiceReceipt;
use App\Traits\FormatsCurrency;
use App\Exceptions\InsufficientMaterialStockException;
use App\Exceptions\InvalidPrintDimensionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    use FormatsCurrency;

    public function __construct(private OrderPricingService $pricingService)
    {
    }

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product', 'items.material'])->latest();

        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('search')) {
            $query->where('kode_invoice', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status_produksi', $request->status);
        }

        $orders = $query->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products  = PrintProduct::with('category')->get();
        $materials = PaperMaterial::all();
        return view('orders.create', compact('products', 'materials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'       => 'required|exists:print_products,id',
            'material_id'      => 'required|exists:paper_materials,id',
            'qty'              => 'required|integer|min:1',
            'panjang_cm'       => 'nullable|numeric|min:0',
            'lebar_cm'         => 'nullable|numeric|min:0',
            'deadline_selesai' => 'required|date|after_or_equal:today',
            'file_desain'      => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:10240',
            'catatan'          => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $product  = PrintProduct::with('category')->findOrFail($validated['product_id']);
            $material = PaperMaterial::findOrFail($validated['material_id']);

            $printJob  = $this->pricingService->createPrintJobInstance($product, $material, $request->all());
            $breakdown = $printJob->getCostBreakdown();

            $filePath = null;
            if ($request->hasFile('file_desain')) {
                $filePath = $request->file('file_desain')->store('desain_pelanggan', 'public');
            }

            $order = Order::create([
                'user_id'          => Auth::id(),
                'kode_invoice'     => $this->generateInvoiceCode(Order::count() + 1),
                'deadline_selesai' => $validated['deadline_selesai'],
                'total_harga'      => $breakdown['total_akhir'],
                'status_produksi'  => 'Pending',
                'catatan'          => $validated['catatan'] ?? null,
            ]);

            OrderItem::create([
                'order_id'    => $order->id,
                'product_id'  => $product->id,
                'material_id' => $material->id,
                'qty'         => $validated['qty'],
                'panjang_cm'  => $validated['panjang_cm'] ?? null,
                'lebar_cm'    => $validated['lebar_cm'] ?? null,
                'file_desain' => $filePath,
                'subtotal'    => $breakdown['total_akhir'],
            ]);

            $stokTerpakai = $product->category->tipe_kalkulasi === 'large_format'
                ? max(1.0, ($validated['panjang_cm'] / 100) * ($validated['lebar_cm'] / 100)) * $validated['qty']
                : $validated['qty'];

            $material->decrement('stok_tersedia', $stokTerpakai);

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Estimasi pengerjaan: ' . $breakdown['estimasi_hari'] . ' hari kerja.');

        } catch (InsufficientMaterialStockException | InvalidPrintDimensionException $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['business_error' => $e->getMessage()]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }

    public function show(Order $order, InvoiceReceipt $receiptGenerator)
    {
        $order->load(['user', 'items.product.category', 'items.material']);
        $summary = $receiptGenerator->buildSummary($order);

        return view('orders.show', compact('order', 'summary'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status_produksi'   => 'required|in:Pending,Desain,Cetak,Finishing,Selesai',
            'status_pembayaran' => 'required|in:Belum Lunas,Lunas',
        ]);

        $order->update($request->only(['status_produksi', 'status_pembayaran']));

        return back()->with('success', 'Status produksi & pembayaran berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
