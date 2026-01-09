@extends('layouts.app')

@section('title', 'Katalog - ECENEM')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Katalog - ECENEM</h1>

                <!-- Filters -->
                <form method="GET" action="{{ route('catalog') }}" class="mb-8 bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select name="category" id="category" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Kategori</option>
                                <option value="kaos" {{ request('category') == 'kaos' ? 'selected' : '' }}>Kaos</option>
                                <option value="kemeja" {{ request('category') == 'kemeja' ? 'selected' : '' }}>Kemeja</option>
                                <option value="jaket" {{ request('category') == 'jaket' ? 'selected' : '' }}>Jaket</option>
                                <option value="celana" {{ request('category') == 'celana' ? 'selected' : '' }}>Celana</option>
                                <option value="sepatu" {{ request('category') == 'sepatu' ? 'selected' : '' }}>Sepatu</option>
                            </select>
                        </div>
                        <div>
                            <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                            <select name="brand" id="brand" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Brand</option>
                                @foreach($brands as $brandOption)
                                    <option value="{{ $brandOption }}" {{ request('brand') == $brandOption ? 'selected' : '' }}>{{ $brandOption }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Produk</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama produk..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                <i class="fas fa-search mr-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Special Filters -->
                <div class="flex flex-wrap gap-2 mb-6">
                    <a href="{{ route('catalog', ['filter' => 'best-seller']) }}" class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium hover:bg-yellow-200">
                        <i class="fas fa-star mr-2"></i>Best Seller
                    </a>
                    <a href="{{ route('catalog', ['filter' => 'new-stock']) }}" class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-medium hover:bg-green-200">
                        <i class="fas fa-plus mr-2"></i>New Stock
                    </a>
                    <a href="{{ route('catalog') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 rounded-full text-sm font-medium hover:bg-gray-200">
                        <i class="fas fa-times mr-2"></i>Clear Filters
                    </a>
                </div>

                <!-- Bulk Purchase Button -->
                <div class="mb-6">
                    <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20melakukan%20pembelian%20massal.%20Bisakah%20kami%20diskusikan%20harga%20khusus?" target="_blank" class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        <i class="fab fa-whatsapp mr-2"></i>Pembelian Masif - Diskon Khusus
                    </a>
                </div>

                <!-- Products Grid -->
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300">
                                <div class="aspect-w-1 aspect-h-1 bg-gray-200">
                                    @if($product->image)
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                                    @else
                                        <img src="https://via.placeholder.com/300x300?text=No+Image" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="flex items-start justify-between mb-2">
                                        <h3 class="text-lg font-semibold text-gray-900 line-clamp-2">{{ $product->name }}</h3>
                                        @if($product->is_best_seller)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-star mr-1"></i>Best Seller
                                            </span>
                                        @endif
                                        @if($product->is_new_stock)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-plus mr-1"></i>New
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600 mb-2">{{ $product->brand }}</p>
                                    <p class="text-xl font-bold text-blue-600 mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <div class="flex items-center justify-between">
                                        <a href="{{ route('product.show', $product) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Lihat Detail
                                        </a>
                                        <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20memesan%20{{ urlencode($product->name) }}.%20Harga:%20Rp{{ number_format($product->price, 0, ',', '.') }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-green-600 text-white text-sm rounded-md hover:bg-green-700">
                                            <i class="fab fa-whatsapp mr-1"></i>Pesan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-search text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-xl font-medium text-gray-900 mb-2">Tidak ada produk ditemukan</h3>
                        <p class="text-gray-500 mb-4">Coba ubah filter pencarian atau kata kunci.</p>
                        <a href="{{ route('catalog') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="fas fa-refresh mr-2"></i>Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
