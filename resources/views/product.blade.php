@extends('layouts.app')

@section('title', $product->name . ' - ECENEM')

@section('content')
<!-- Product Detail -->
<section class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Product Image -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-tshirt text-6xl text-gray-400"></i>
                    </div>
                @endif

                @if($product->is_best_seller || $product->is_new_stock)
                <div class="p-4 border-t">
                    <div class="flex space-x-2">
                        @if($product->is_best_seller)
                            <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full">Best Seller</span>
                        @endif
                        @if($product->is_new_stock)
                            <span class="bg-green-500 text-white text-sm px-3 py-1 rounded-full">New Stock</span>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-4">
                    <span class="text-sm text-blue-600 font-semibold bg-blue-100 px-2 py-1 rounded">{{ $product->brand }}</span>
                    <span class="text-sm text-gray-500 ml-2">{{ $product->category }}</span>
                </div>

                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>

                <div class="text-3xl font-bold text-green-600 mb-6">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                <div class="space-y-4 mb-6">
                    @if($product->description)
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>
                    @endif

                    @if($product->size)
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Size</h3>
                        <p class="text-gray-600">{{ $product->size }}</p>
                    </div>
                    @endif

                    @if($product->color)
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Warna</h3>
                        <p class="text-gray-600">{{ $product->color }}</p>
                    </div>
                    @endif

                    @if($product->stock_quantity)
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Stok</h3>
                        <p class="text-gray-600">{{ $product->stock_quantity }} pcs tersedia</p>
                    </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20membeli%20{{ urlencode($product->name) }}%20dengan%20harga%20Rp%20{{ number_format($product->price, 0, ',', '.') }}.%20Apakah%20masih%20tersedia?"
                       class="w-full bg-green-500 text-white py-3 px-6 rounded-lg font-semibold hover:bg-green-600 transition duration-300 flex items-center justify-center">
                        <i class="fab fa-whatsapp mr-2"></i> Pesan via WhatsApp
                    </a>

                    <a href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20bertanya%20tentang%20produk%20{{ urlencode($product->name) }}.%20Apakah%20bisa%20untuk%20pembelian%20masif?"
                       class="w-full bg-blue-500 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-600 transition duration-300 flex items-center justify-center">
                        <i class="fab fa-whatsapp mr-2"></i> Pembelian Masif
                    </a>

                    <a href="{{ route('catalog') }}" class="w-full bg-gray-200 text-gray-800 py-3 px-6 rounded-lg font-semibold hover:bg-gray-300 transition duration-300 text-center block">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Produk Terkait</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $relatedProduct)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="aspect-w-1 aspect-h-1 bg-gray-200">
                    @if($relatedProduct->image)
                        <img src="{{ Storage::url($relatedProduct->image) }}" alt="{{ $relatedProduct->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                            <i class="fas fa-tshirt text-3xl text-gray-400"></i>
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <span class="text-sm text-blue-600 font-semibold">{{ $relatedProduct->brand }}</span>
                    <h3 class="font-semibold text-gray-800 mb-2">{{ $relatedProduct->name }}</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-green-600">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
                        <a href="{{ route('product.show', $relatedProduct) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition duration-300">
                            Lihat
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
