<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Webtoon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi untuk genre items */
        .genre-item {
            position: relative;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .genre-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: #2563eb;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .genre-item:hover::after,
        .genre-item.active::after {
            width: 80%;
        }
        
        .genre-item:hover {
            transform: scale(1.08);
            background-color: #2563eb;
            color: white;
        }
        
        .genre-item.active {
            background-color: #2563eb;
            color: white;
        }
        
        /* Animasi untuk kartu webtoon */
        .webtoon-card {
            transition: all 0.3s ease;
        }
        
        .webtoon-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Scrollbar sembunyi tapi masih bisa discroll */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        /* Animasi smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Animasi untuk gambar webtoon */
        .webtoon-image {
            transition: transform 0.5s ease;
        }
        
        .webtoon-card:hover .webtoon-image {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm py-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-700">WEBTOON INDONESIA</a>
                <div class="flex space-x-6">
                    <a href="{{ route('kategori.index') }}" class="text-blue-700 font-semibold border-b-2 border-blue-700">Kategori</a>
                    <a href="#" class="text-gray-600 hover:text-blue-700">Popular</a>
                    <a href="#" class="text-gray-600 hover:text-blue-700">Webtoon Shop</a>
                    <a href="#" class="text-gray-600 hover:text-blue-700">Kreator 101</a>
                </div>
            </div>
            <div>
                <a href="#" class="text-gray-600 hover:text-blue-700">Masuk</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-6">
        <!-- Header Kategori -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-blue-700 mb-2">Kategori Webtoon</h1>
            <p class="text-gray-600">Jelajahi berbagai genre webtoon menarik di bawah ini</p>
        </div>

        <!-- Filter dan Statistik -->
        <div class="flex justify-between items-center mb-6">
            <div class="text-gray-600">561 serial ditemukan</div>
            <div class="flex space-x-4">
                <div class="flex items-center space-x-2">
                    <span class="text-gray-600">Urutkan:</span>
                    <select class="border rounded px-2 py-1 text-sm">
                        <option>Berdasarkan Jumlah Like</option>
                        <option>Berdasarkan Tanggal Rilis</option>
                        <option>Berdasarkan Rating</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- NAVBAR KATEGORI HORIZONTAL -->
        @php
            $genres = [
                'DRAMA', 'FANTASI', 'KERAJAAN', 'KOMEDI', 'AKSI', 'SLICE OF LIFE', 
                'ROMANTIS', 'THRILLER', 'HOROR', 'WEBNOVEL', 'LOKAL'
            ];
        @endphp

        <div class="overflow-x-auto whitespace-nowrap flex gap-3 pb-4 mb-10 border-b border-blue-100 scrollbar-hide">
            @foreach($genres as $genre)
                <a href="#{{ Str::slug($genre) }}"
                   class="genre-item inline-block px-4 py-2 bg-white text-blue-700 font-semibold rounded-xl shadow-sm transition-all duration-300 ease-in-out">
                    {{ $genre }}
                </a>
            @endforeach
        </div>

        <!-- Webtoon Terpopuler -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-blue-700 mb-6">Webtoon Populer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Webtoon 1 -->
                <div class="webtoon-card bg-white rounded-xl shadow overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="https://via.placeholder.com/300x400/4F46E5/FFFFFF?text=BETTER+YET+BEG" 
                             alt="BETTER YET, BEG" 
                             class="w-full h-64 object-cover webtoon-image">
                        <div class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">NEW</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800 mb-1">BETTER YET, BEG</h3>
                        <p class="text-gray-600 text-sm mb-2">Dedes</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-700 font-bold">8.1JT</span>
                            <span class="text-gray-500 text-sm">★ 4.8</span>
                        </div>
                    </div>
                </div>
                
                <!-- Webtoon 2 -->
                <div class="webtoon-card bg-white rounded-xl shadow overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="https://via.placeholder.com/300x400/7C3AED/FFFFFF?text=The+Second+Marriage" 
                             alt="The Second Marriage" 
                             class="w-full h-64 object-cover webtoon-image">
                        <div class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">NEW</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800 mb-1">The Second Marriage</h3>
                        <p class="text-gray-600 text-sm mb-2">Alphatari / Heretee</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-700 font-bold">24.5JT</span>
                            <span class="text-gray-500 text-sm">★ 4.9</span>
                        </div>
                    </div>
                </div>
                
                <!-- Webtoon 3 -->
                <div class="webtoon-card bg-white rounded-xl shadow overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="https://via.placeholder.com/300x400/059669/FFFFFF?text=Ayah+Abu" 
                             alt="Ayah, Abu Tidak Mau Men..." 
                             class="w-full h-64 object-cover webtoon-image">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800 mb-1">Ayah, Abu Tidak Mau Men...</h3>
                        <p class="text-gray-600 text-sm mb-2">Real / yuri</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-700 font-bold">72.423</span>
                            <span class="text-gray-500 text-sm">★ 4.7</span>
                        </div>
                    </div>
                </div>
                
                <!-- Webtoon 4 -->
                <div class="webtoon-card bg-white rounded-xl shadow overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="https://via.placeholder.com/300x400/DC2626/FFFFFF?text=Status+Window" 
                             alt="Status Window to the..." 
                             class="w-full h-64 object-cover webtoon-image">
                        <div class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">NEW</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800 mb-1">Status Window to the...</h3>
                        <p class="text-gray-600 text-sm mb-2">Te Soul / RODI</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-700 font-bold">80.977</span>
                            <span class="text-gray-500 text-sm">★ 4.6</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LOOP SETIAP GENRE -->
        @foreach($genres as $genre)
        <section id="{{ Str::slug($genre) }}" class="mb-12 scroll-mt-20">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-blue-700">{{ $genre }}</h2>
                <a href="#" class="text-blue-500 hover:underline text-sm">Lihat Semua</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @for($i = 1; $i <= 5; $i++)
                <div class="webtoon-card group bg-white rounded-xl shadow hover:shadow-xl transition-all duration-300 ease-in-out overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="https://via.placeholder.com/300x400/3B82F6/FFFFFF?text={{ urlencode($genre) }}+{{ $i }}" 
                             alt="{{ $genre }} {{ $i }}"
                             class="w-full h-56 object-cover webtoon-image">
                    </div>
                    <div class="p-3 text-center">
                        <h3 class="font-semibold text-gray-800 truncate">{{ $genre }} {{ $i }}</h3>
                        <p class="text-blue-700 font-bold mb-2">{{ rand(5, 50) }}.{{ rand(100, 999) }}JT</p>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded-full transition-all duration-300">
                            Baca
                        </button>
                    </div>
                </div>
                @endfor
            </div>
        </section>
        @endforeach
    </div>

    <script>
        // JavaScript untuk menangani animasi genre
        document.addEventListener('DOMContentLoaded', function() {
            const genreItems = document.querySelectorAll('.genre-item');
            
            // Tambahkan event listener untuk setiap item genre
            genreItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    // Hapus kelas active dari semua item
                    genreItems.forEach(i => i.classList.remove('active'));
                    
                    // Tambahkan kelas active ke item yang diklik
                    this.classList.add('active');
                });
            });
            
            // Set genre pertama sebagai aktif secara default
            if (genreItems.length > 0) {
                genreItems[0].classList.add('active');
            }
        });
    </script>
</body>
</html>