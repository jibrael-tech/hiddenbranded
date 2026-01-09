@extends('layouts.app')

@section('title', 'Hidden Branded - Toko Baju Sisa Ekspor Terpercaya')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

body {
    background-color: #f8fafc;
    color: #1f2937;
    font-family: 'Inter', sans-serif;
}
.hero-bg {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
    position: relative;
    overflow: hidden;
}
.hero-bg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 30% 40%, rgba(255, 165, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 60%, rgba(255, 69, 0, 0.1) 0%, transparent 50%);
    pointer-events: none;
}
.brand-logo {
    transition: transform 0.3s ease, opacity 0.3s ease;
    cursor: pointer;
    opacity: 0.8;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100px;
}
.brand-logo:hover {
    transform: scale(1.05);
    opacity: 1;
}
.brand-logo img {
    max-height: 100px;
    max-width: 100%;
    object-fit: contain;
}
.hero-headline {
    font-family: 'Inter', sans-serif;
    font-weight: 800;
    color: white;
    line-height: 1.1;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}
.hero-subtext {
    font-family: 'Inter', sans-serif;
    font-weight: 400;
    color: #e5e7eb;
    font-size: 1.125rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.hero-subtext .line {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 0.75rem 1rem;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}
.hero-subtext i {
    color: #f97316;
    font-size: 1.25em;
}
.hero-visual {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 24px;
    padding: 2rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}
.stat-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 1.5rem;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.3);
}
.stat-card i {
    color: #f97316;
    font-size: 2em;
    margin-bottom: 0.5rem;
}
.stat-card h3 {
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}
.stat-card p {
    color: #e5e7eb;
    font-size: 0.75rem;
    font-weight: 300;
}

.shorts-wrapper {
  width: 300px;
  height: 533px;
}

.shorts-wrapper iframe {
  width: 100%;
  height: 100%;
}
</style>

<!-- Hero Section -->
<section class="hero-bg text-white py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="hero-headline text-5xl lg:text-6xl mb-6">
                    Kualitas Kelas Atas,<br>
                    Harga Ga Bikin Waswas!
                </h1>
                <div class="hero-whatsapp mb-8 flex justify-center gap-4">
                    <div class="text-center">
                        <a href="https://wa.me/6285171601345" target="_blank" class="inline-block">
                            <i class="fab fa-whatsapp text-green-500 text-6xl mb-2"></i>
                        </a>
                        <p class="text-white text-sm">Chat WhatsApp</p>
                    </div>
                    <div class="text-center">
                        <a href="https://www.instagram.com/hiddenbranded?igsh=bG45bzZnYmxtMWpy" target="_blank" class="inline-block">
                            <i class="fab fa-instagram text-pink-500 text-6xl mb-2"></i>
                        </a>
                        <p class="text-white text-sm">Instagram</p>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <div class="shorts-wrapper">
                    <iframe
                        src="https://www.youtube.com/embed/uTFNIkCqTjI"
                        frameborder="0"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gradient-to-r from-gray-900 to-gray-800">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <h3>10 Year Experience</h3>
                <p>Trusted expertise in premium fashion</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-shield-alt"></i>
                <h3>100% Original</h3>
                <p>Authentic products guaranteed</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-star"></i>
                <h3>High Quality & Low Price</h3>
                <p>Premium value for everyone</p>
            </div>
        </div>
    </div>
</section>

<!-- Brand Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">

        <div class="flex flex-wrap justify-center items-center gap-8">
            <div class="brand-logo">
                <img src="/assets/brands/h&m.png" alt="H&M">
            </div>
            <div class="brand-logo">
                <img src="/assets/brands/wrangler1.png" alt="Wrangler">
            </div>
            <div class="brand-logo">
                <img src="/assets/brands/carhartt.png" alt="Carhartt">
            </div>
            <div class="brand-logo">
                <img src="/assets/brands/TNF1.png" alt="The North Face">
            </div>
        </div>
    </div>
</section>

<!-- Education Section -->
<section class="py-16 bg-gray-50" id="education">
    <div class="max-w-5xl mx-auto px-6">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">Apa Itu Sisa Ekspor?</h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <div class="card p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Definisi Sisa Ekspor</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Sisa ekspor adalah produk fashion berkualitas tinggi yang tidak terjual di pasar internasional dan dikembalikan ke negara asal. Produk ini memiliki kualitas yang sama dengan yang dijual di toko resmi, namun tersedia dengan harga lebih terjangkau.

Hidden Branded secara khusus memilih produk-produk terbaik dari sisa ekspor ini, memastikan setiap item yang kami jual memenuhi standar kualitas tinggi.
                </p>
            </div>

            <div class="card p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Ciri-ciri Produk Sisa Ekspor</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-orange-500 mt-1 mr-3"></i>
                        <span>Kualitas bahan premium dan jahitan rapi</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-orange-500 mt-1 mr-3"></i>
                        <span>Design dan model terkini dari brand ternama</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-orange-500 mt-1 mr-3"></i>
                        <span>Harga kompetitif hingga 70% lebih murah</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-orange-500 mt-1 mr-3"></i>
                        <span>Stok terbatas dan eksklusif</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-orange-500 mt-1 mr-3"></i>
                        <span>Garansi kualitas dan autentisitas</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-16 mb-8">
            <hr class="border-t-2 border-neutral-900/80 w-full">
        </div>

        <div class="text-center">
            <h3 class="text-2xl font-bold text-white bg-gray-800 px-4 py-2 rounded-lg mb-8 inline-block">Our Product</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                    <img src="/images/baju1.jpg" alt="Contoh produk 1" class="w-full h-48 object-contain">
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                    <img src="/images/baju2.JPG" alt="Contoh produk 2" class="w-full h-48 object-contain">
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                    <img src="/images/baju3.JPG" alt="Contoh produk 3" class="w-full h-48 object-contain">
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                    <img src="/images/baju4.JPG" alt="Contoh produk 4" class="w-full h-48 object-contain">
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                    <img src="/images/baju5.JPG" alt="Contoh produk 5" class="w-full h-48 object-contain">
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-sm">
                    <img src="/images/baju6.JPG" alt="Contoh produk 6" class="w-full h-48 object-contain">
                </div>
            </div>
        </div>

    </div>
</section>




@endsection
