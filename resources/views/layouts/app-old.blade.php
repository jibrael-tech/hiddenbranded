<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                        <i class="fas fa-tshirt mr-2"></i>
                        Reseller Pakaian
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-300">Beranda</a>
                    <a href="{{ route('catalog') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-300">Katalog</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-300">Kontak</a>
                </div>

                <div class="md:hidden">
                    <button type="button" class="text-gray-700 hover:text-blue-600 focus:outline-none focus:text-blue-600" id="mobile-menu-button">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 block px-3 py-2 font-medium">Beranda</a>
                    <a href="{{ route('catalog') }}" class="text-gray-700 hover:text-blue-600 block px-3 py-2 font-medium">Katalog</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 block px-3 py-2 font-medium">Kontak</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-tshirt text-2xl text-blue-400 mr-2"></i>
                        <span class="text-xl font-bold">Reseller Pakaian</span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Toko online pakaian branded berkualitas dengan harga terbaik untuk Anda.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/6281234567890" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Produk</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('catalog', ['category' => 'kaos']) }}" class="text-gray-400 hover:text-white transition duration-300">Kaos</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'kemeja']) }}" class="text-gray-400 hover:text-white transition duration-300">Kemeja</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'jaket']) }}" class="text-gray-400 hover:text-white transition duration-300">Jaket</a></li>
                        <li><a href="{{ route('catalog', ['category' => 'celana']) }}" class="text-gray-400 hover:text-white transition duration-300">Celana</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Layanan</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('catalog') }}" class="text-gray-400 hover:text-white transition duration-300">Katalog Produk</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition duration-300">Kontak Kami</a></li>
                        <li><a href="https://wa.me/6281234567890" class="text-gray-400 hover:text-white transition duration-300">WhatsApp</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Pengiriman</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</p>
                        <p><i class="fas fa-phone mr-2"></i>+62 812-3456-7890</p>
                        <p><i class="fas fa-envelope mr-2"></i>info@resellerpakaian.com</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; {{ date('Y') }} Reseller Pakaian Branded. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    @vite(['resources/js/app.js'])

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
