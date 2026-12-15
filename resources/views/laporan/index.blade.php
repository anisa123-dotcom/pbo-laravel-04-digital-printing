<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Rekapitulasi Pendapatan Percetakan</h2>
            <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Cetak Laporan</button>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="mb-4 text-lg font-bold text-emerald-700">
                Total Omzet Lunas: Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </div>

            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b bg-gray-50 text-gray-600">
                        <th class="p-2">Kode Invoice</th>
                        <th class="p-2">Tanggal</th>
                        <th class="p-2">Pelanggan</th>
                        <th class="p-2">Item Cetak</th>
                        <th class="p-2 text-right">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="border-b">
                            <td class="p-2 font-medium">{{ $order->kode_invoice }}</td>
                            <td class="p-2">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="p-2">{{ $order->user->name }}</td>
                            <td class="p-2">{{ $order->items->first()?->product?->nama_produk }}</td>
                            <td class="p-2 text-right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
