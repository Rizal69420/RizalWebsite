<x-app-layout>
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    @if($brand->logo)
                        <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="h-12 w-12 rounded-lg border border-gray-200 object-contain p-1">
                    @endif
                    <div>
                        <h2 class="text-xl font-bold text-blue-600">Detail Brand: {{ $brand->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $brand->slug }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.brands.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Kembali</a>
                    <a href="{{ route('admin.brands.edit', $brand) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">Edit Brand</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 font-bold text-sm text-gray-800 bg-gray-50/50">
                            <th class="py-3.5 px-4">Nama Produk</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4 text-right">Harga</th>
                            <th class="py-3.5 px-4 text-center">Stok</th>
                            <th class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse($brand->products as $product)
                            <tr>
                                <td class="py-3.5 px-4 font-semibold text-gray-900">{{ $product->name }}</td>
                                <td class="py-3.5 px-4 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-center">{{ $product->stock }}</td>
                                <td class="py-3.5 px-4 text-center">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-indigo-700 hover:underline">Edit Produk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-500">Brand ini belum memiliki produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
