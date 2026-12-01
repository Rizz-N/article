<x-layout>
    <!-- Container Utama -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <!-- 1. HERO SECTION -->
        <div class="relative rounded-2xl overflow-hidden mb-12 bg-indigo-600">
            <div class="absolute inset-0">
                <!-- Ganti URL di bawah dengan gambar Anda -->
                <img src="https://images.unsplash.com/photo-1499750310159-5b5b2a8d3b1e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Hero Background" class="w-full h-full object-cover opacity-40">
            </div>
            <div class="relative px-6 py-16 sm:px-12 sm:py-24 lg:px-16 flex flex-col items-center text-center">
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-500/30 text-indigo-100 text-sm font-semibold mb-4 backdrop-blur-sm border border-indigo-400/30">
                    Selamat Datang di ARTIKEL
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl mb-6">
                    Temukan Ide & <span class="text-indigo-200">Inspirasi Baru</span>
                </h1>
                <p class="max-w-2xl text-lg text-indigo-100 mb-8">
                    Jelajahi kumpulan artikel menarik seputar teknologi, gaya hidup, dan tips bermanfaat lainnya. Dibaca oleh ribuan orang setiap harinya.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition shadow-lg">
                        Mulai Baca
                    </a>
                    <a href="#" class="bg-transparent border border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white/10 transition">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. SECTION ARTIKEL TERBARU -->
        <div class="flex justify-between items-end mb-8 border-b pb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Artikel Terbaru</h2>
                <p class="text-gray-500 text-sm mt-1">Konten pilihan minggu ini</p>
            </div>
            <a href="#" class="text-indigo-600 font-semibold hover:text-indigo-800 text-sm flex items-center gap-1">
                Lihat Semua 
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <!-- Grid Artikel -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Card Artikel 1 -->
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300 group">
                <div class="relative overflow-hidden h-48">
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Artikel 1" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-gray-700">
                        Teknologi
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-xs text-gray-500 mb-3 gap-4">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            12 Okt 2023
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            5 min read
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition">
                        <a href="#">Masa Depan AI: Bagaimana Teknologi Mengubah Cara Kita Bekerja</a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        Kecerdasan buatan bukan lagi sekadar fiksi ilmiah. Pelajari bagaimana AI merevolusi industri dan apa yang perlu Anda persiapkan...
                    </p>
                    <a href="#" class="inline-flex items-center text-indigo-600 font-semibold text-sm hover:gap-2 transition-all">
                        Baca Selengkapnya <span>&rarr;</span>
                    </a>
                </div>
            </article>

            <!-- Card Artikel 2 -->
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300 group">
                <div class="relative overflow-hidden h-48">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Artikel 2" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-gray-700">
                        Produktivitas
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-xs text-gray-500 mb-3 gap-4">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            10 Okt 2023
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            3 min read
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition">
                        <a href="#">5 Kebiasaan Pagi yang Dapat Meningkatkan Fokus Anda</a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        Memulai hari dengan cara yang tepat sangat penting untuk produktivitas. Simak tips sederhana namun efektif berikut ini...
                    </p>
                    <a href="#" class="inline-flex items-center text-indigo-600 font-semibold text-sm hover:gap-2 transition-all">
                        Baca Selengkapnya <span>&rarr;</span>
                    </a>
                </div>
            </article>

            <!-- Card Artikel 3 -->
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300 group">
                <div class="relative overflow-hidden h-48">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Artikel 3" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-gray-700">
                        Bisnis
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-xs text-gray-500 mb-3 gap-4">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            08 Okt 2023
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            7 min read
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition">
                        <a href="#">Strategi Digital Marketing untuk UMKM di Tahun 2024</a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        Persaingan bisnis semakin ketat. Pelajari strategi pemasaran digital yang tepat sasaran dan ramah budget untuk usaha Anda...
                    </p>
                    <a href="#" class="inline-flex items-center text-indigo-600 font-semibold text-sm hover:gap-2 transition-all">
                        Baca Selengkapnya <span>&rarr;</span>
                    </a>
                </div>
            </article>

        </div>
    </div>
</x-layout>