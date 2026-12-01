<x-layout>
    <!-- Container Utama -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- 1. HEADER SECTION (Tentang Kami) -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl mb-6">
                Tentang <span class="text-indigo-600">ARTIKEL</span>
            </h1>
            <p class="text-lg text-gray-600 leading-relaxed">
                Kami adalah platform yang didedikasikan untuk menyajikan tulisan berkualitas, mendalam, dan inspiratif. Misi kami adalah menyebarkan pengetahuan dan ide-ide baru yang dapat membantu Anda tumbuh dan berkembang.
            </p>
        </div>

        <!-- 2. SECTION VISI & MISI -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
            <!-- Card Visi -->
            <div class="bg-indigo-50 rounded-2xl p-8 border border-indigo-100">
                <div class="w-12 h-12 bg-indigo-600 text-white rounded-xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi Kami</h3>
                <p class="text-gray-600 leading-relaxed">
                    Menjadi sumber referensi utama yang terpercaya bagi para pembaca dalam mencari wawasan baru, solusi praktis, dan inspirasi untuk kehidupan sehari-hari maupun pengembangan karir.
                </p>
            </div>

            <!-- Card Misi -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-indigo-600 text-white rounded-xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Misi Kami</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-indigo-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Menyajikan artikel yang akurat, terverifikasi, dan mudah dipahami.
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-indigo-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Menghadirkan perspektif baru dari para penulis yang ahli di bidangnya.
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-indigo-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Membangun komunitas pembaca yang aktif dan haus akan pengetahuan.
                    </li>
                </ul>
            </div>
        </div>

        <!-- 3. SECTION TIM (Optional tapi bagus untuk About) -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Tim di Balik Layar</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Orang-orang berdedikasi yang bekerja keras untuk menyajikan konten terbaik bagi Anda.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Anggota Tim 1 -->
            <div class="text-center group">
                <div class="relative w-40 h-40 mx-auto mb-4 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:border-indigo-100 transition duration-300">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Founder" class="w-full h-full object-cover">
                </div>
                <h4 class="text-lg font-bold text-gray-900">Budi Santoso</h4>
                <p class="text-indigo-600 text-sm font-medium mb-2">Founder & Editor</p>
                <p class="text-gray-500 text-sm">Pecinta literasi dan teknologi yang ingin berbagi wawasan.</p>
            </div>

            <!-- Anggota Tim 2 -->
            <div class="text-center group">
                <div class="relative w-40 h-40 mx-auto mb-4 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:border-indigo-100 transition duration-300">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Writer" class="w-full h-full object-cover">
                </div>
                <h4 class="text-lg font-bold text-gray-900">Siti Rahma</h4>
                <p class="text-indigo-600 text-sm font-medium mb-2">Content Writer</p>
                <p class="text-gray-500 text-sm">Suka menulis tentang gaya hidup dan pengembangan diri.</p>
            </div>

            <!-- Anggota Tim 3 -->
            <div class="text-center group">
                <div class="relative w-40 h-40 mx-auto mb-4 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:border-indigo-100 transition duration-300">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Designer" class="w-full h-full object-cover">
                </div>
                <h4 class="text-lg font-bold text-gray-900">Andi Wijaya</h4>
                <p class="text-indigo-600 text-sm font-medium mb-2">UI/UX Designer</p>
                <p class="text-gray-500 text-sm">Memastikan setiap artikel nyaman dibaca oleh mata Anda.</p>
            </div>

            <!-- Anggota Tim 4 -->
            <div class="text-center group">
                <div class="relative w-40 h-40 mx-auto mb-4 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:border-indigo-100 transition duration-300">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Marketing" class="w-full h-full object-cover">
                </div>
                <h4 class="text-lg font-bold text-gray-900">Dewi Lestari</h4>
                <p class="text-indigo-600 text-sm font-medium mb-2">Marketing</p>
                <p class="text-gray-500 text-sm">Menghubungkan artikel kami dengan pembaca yang tepat.</p>
            </div>
        </div>

    </div>
</x-layout>