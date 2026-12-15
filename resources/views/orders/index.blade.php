<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Pesanan Cetak</h2>
            <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md">+ Pesanan Baru</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap gap-3 mb-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode invoice..." class="rounded-md border-gray-300 text-sm">
                <select name="status" class="rounded-md border-gray-300 text-sm">
                    <option value="">-- Semua Status Produksi --</option>
                    @foreach(['Pending', 'Desain', 'Cetak', 'Finishing', 'Selesai'] as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Filter</button>
                <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md">Reset</a>
            </form>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-sm text-gray-600">
                        <th class="py-2">Invoice</th>
                        <th class="py-2">Pelanggan</th>
                        <th class="py-2">Produk</th>
                        <th class="py-2">Total Harga</th>
                        <th class="py-2">Status Produksi</th>
                        <th class="py-2">Pembayaran</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="border-b text-sm">
                            <td class="py-2 font-semibold">{{ $order->kode_invoice }}</td>
                            <td class="py-2">{{ $order->user->name }}</td>
                            <td class="py-2">{{ $order->items->first()?->product?->nama_produk }} ({{ $order->items->first()?->qty }} pcs)</td>
                            <td class="py-2">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td class="py-2">{{ $order->status_produksi }}</td>
                            <td class="py-2">{{ $order->status_pembayaran }}</td>
                            <td class="py-2 space-x-2">
                                <a href="{{ route('orders.show', $order->id) }}" class="text-indigo-600 hover:underline">Nota</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
