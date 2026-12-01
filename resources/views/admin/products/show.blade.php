<x-app-layout>
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-xl font-bold text-blue-600">Detail Produk</h2>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Kembali</a>
                    <a href="{{ route('admin.products.edit', $product) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">Edit Produk</a>
                </div>
            </div>

            <div class="grid gap-6 p-6 md:grid-cols-3">
                <div class="md:col-span-1">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full rounded-xl border border-gray-200 object-cover">
                    @else
                        <div class="aspect-square rounded-xl border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-400">Tidak ada foto</div>
                    @endif
                </div>
                <dl class="grid gap-4 sm:grid-cols-2 md:col-span-2">
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-gray-500">Nama Produk</dt>
                        <dd class="mt-1 text-lg font-bold text-gray-900">{{ $product->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Kategori</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $product->category->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Brand</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $product->brand->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Harga</dt>
                        <dd class="mt-1 font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Stok</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $product->stock }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-gray-500">Deskripsi</dt>
                        <dd class="mt-1 whitespace-pre-line text-gray-900">{{ $product->description ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-gray-500">Spesifikasi</dt>
                        <dd class="mt-1 whitespace-pre-line text-gray-900">{{ $product->specifications ?: '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
