<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Rekomendasi - {{ $category->name }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Scripts (Menggunakan Vite dari Breeze) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        
        <!-- Navigasi -->
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Tombol Kembali -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('welcome') }}" class="text-gray-700 hover:text-gray-900">&larr; Kembali ke Kategori</a>
                    </div>

                    <!-- Link Login/Dashboard (pojok kanan) -->
                    <div class="flex items-center">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Log in</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Konten Utama -->
        <main class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Judul Halaman Kategori -->
                <h1 class="text-3xl font-bold text-gray-900 mb-6">
                    Menampilkan Kategori: <span class="text-gray-800">{{ $category->name }}</span>
                </h1>

                <!-- Grid Produk -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    
                    @forelse ($products as $product)
                        <!-- Product Card (TANPA HARGA) -->
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            
                            <!-- ▼▼▼ BAGIAN GAMBAR SAYA UBAH (Baris 63-66) ▼▼▼ -->
                            <!-- Menggunakan aspect-square (1:1) agar seragam -->
                            <div class="w-full aspect-square bg-gray-200">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                            </div>
                            <!-- ▲▲▲ SAMPAI SINI ▲▲▲ -->
                            
                            <div class="p-4">
                                <!-- Judul Produk -->
                                <h2 class="text-lg font-semibold text-gray-900 mt-1 truncate">{{ $product->title }}</h2>
                                
                                <!-- Tombol Affiliate -->
                                <a href="{{ route('product.visit', $product) }}" target="_blank" class="mt-4 block w-full text-center bg-gray-800 text-white py-2 rounded-md hover:bg-gray-700">
                                    Lihat Produk
                                </a>
                            </div>
                        </div>
                    @empty
                        <!-- Tampilkan ini jika tidak ada produk -->
                        <p class="col-span-full text-gray-500 text-center">Belum ada produk di kategori ini.</p>
                    @endforelse

                </div>

            </div>
        </main>

    </body>
</html>