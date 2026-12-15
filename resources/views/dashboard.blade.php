<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Sistem Manajemen Percetakan
            </h2>
            <div class="space-x-2">
                <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">+ Buat Pesanan Cetak</a>
                <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-md hover:bg-gray-800">Daftar Pesanan</a>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('materials.index') }}" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-md hover:bg-emerald-700">Bahan</a>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 bg-amber-600 text-white text-sm rounded-md hover:bg-amber-700">Produk</a>
                    <a href="{{ route('laporan.index') }}" class="px-4 py-2 bg-purple-600 text-white text-sm rounded-md hover:bg-purple-700">Laporan</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(Auth::user()->role === 'admin')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-sm text-gray-500">Total Semua Pesanan</div>
                    <div class="text-3xl font-bold text-gray-800 mt-1">{{ $totalOrders }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-sm text-gray-500">Total Omzet (Lunas)</div>
                    <div class="text-3xl font-bold text-emerald-600 mt-1">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-sm text-gray-500">Sedang Dalam Produksi</div>
                    <div class="text-3xl font-bold text-amber-600 mt-1">{{ $dalamProduksi }}</div>
                </div>
            </div>

            @if($stokMenipis->count() > 0)
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                    <p class="font-bold text-red-700">Peringatan Stok Bahan Menipis (&lt; 50 unit):</p>
                    <ul class="list-disc pl-5 text-sm text-red-600 mt-1">
                        @foreach($stokMenipis as $item)
                            <li>{{ $item->nama_bahan }} (Sisa: {{ $item->stok_tersedia }} {{ $item->satuan }})</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="font-semibold text-lg mb-4">5 Pesanan Terbaru</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b text-sm text-gray-600">
                            <th class="py-2">Invoice</th>
                            <th class="py-2">Pelanggan</th>
                            <th class="py-2">Total</th>
                            <th class="py-2">Status Produksi</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr class="border-b text-sm">
                                <td class="py-2 font-medium">{{ $order->kode_invoice }}</td>
                                <td class="py-2">{{ $order->user->name }}</td>
                                <td class="py-2">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td class="py-2">{{ $order->status_produksi }}</td>
                                <td class="py-2"><a href="{{ route('orders.show', $order->id) }}" class="text-indigo-600 hover:underline">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="font-semibold text-lg mb-4">Riwayat Pesanan Cetak Anda</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b text-sm text-gray-600">
                            <th class="py-2">Kode Invoice</th>
                            <th class="py-2">Deadline</th>
                            <th class="py-2">Total Harga</th>
                            <th class="py-2">Status Produksi</th>
                            <th class="py-2">Pembayaran</th>
                            <th class="py-2">Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myOrders as $order)
                            <tr class="border-b text-sm">
                                <td class="py-2 font-medium">{{ $order->kode_invoice }}</td>
                                <td class="py-2">{{ $order->deadline_selesai }}</td>
                                <td class="py-2">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td class="py-2"><span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">{{ $order->status_produksi }}</span></td>
                                <td class="py-2">{{ $order->status_pembayaran }}</td>
                                <td class="py-2"><a href="{{ route('orders.show', $order->id) }}" class="text-indigo-600 hover:underline">Lihat Nota</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-center text-gray-500">Belum ada pesanan cetak.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
