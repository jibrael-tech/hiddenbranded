<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .btn-primary { @apply bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-semibold px-8 py-3 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg; }
        .btn-secondary { @apply bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white font-medium px-6 py-2.5 rounded-full transition-all duration-300 border border-white/20; }
        .card { @apply bg-white border border-gray-200 rounded-2xl shadow-xl hover:shadow-2xl transition-shadow duration-300; }
        .text-muted { @apply text-gray-600; }
        .nav-link { @apply text-gray-700 hover:text-orange-500 font-medium transition-colors duration-300 relative; }
        .nav-link::after { content: ''; @apply absolute bottom-0 left-0 w-0 h-0.5 bg-orange-500 transition-all duration-300; }
        .nav-link:hover::after { @apply w-full; }
    </style>

    <!-- Scripts -->
    <!-- Using CDN resources - no Vite assets needed -->
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-neutral-900 hover:text-neutral-700 transition-colors duration-300 flex items-center"
>
                        <img src="/images/logoHB.WEBP" alt="Hidden Branded Logo" class="h-10 w-20 mr-2">
                        Hidden Branded
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('catalog') }}" class="nav-link">Katalog</a>
                    <a href="#about" class="nav-link">About Us</a>
                </div>

                <div class="md:hidden">
                    <button type="button" class="text-gray-700 hover:text-orange-500 focus:outline-none focus:text-orange-500 transition-colors duration-300" id="mobile-menu-button">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="{{ route('catalog') }}" class="nav-link block px-3 py-2">Katalog</a>
                    <a href="#about" class="nav-link block px-3 py-2">About Us</a>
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
                        <a href="{{ route('home') }}" class="text-2xl font-bold text-neutral-900 hover:text-neutral-700 transition-colors duration-300 flex items-center"
>
                        <img src="/images/logoHB.WEBP" alt="Hidden Branded Logo" class="h-8 w-8 mr-2">
                        Hidden Branded
                    </a>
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
                        <a href="https://wa.me/6285171601345" class="text-gray-400 hover:text-white transition duration-300">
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
                        <li><a href="mailto:naniyhura@gmail.com" class="text-gray-400 hover:text-white transition duration-300">Kontak Kami</a></li>
                        <li><a href="https://wa.me/6285171601345" class="text-gray-400 hover:text-white transition duration-300">WhatsApp</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Pengiriman</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Bandung, Indonesia</p>
                        <p><i class="fas fa-phone mr-2"></i>+62 851-7160-1345</p>
                        <p><i class="fas fa-envelope mr-2"></i>naniyhura@gmail.com</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; {{ date('Y') }} Hidden Branded. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
