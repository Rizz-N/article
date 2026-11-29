
<x-layout>
    <div>

        <!-- Tombol Back -->
        <div class="mb-6">
            <a href="/blogs"
               class="inline-flex items-center gap-2
                      text-indigo-700 font-medium
                      hover:text-indigo-900 transition">
                <span>&larr;</span>
                Kembali ke artikel
            </a>
        </div>

        <!-- Artikel -->
        <article class="bg-white border border-gray-200
                        rounded-2xl overflow-hidden shadow-sm">

            <!-- Image -->
            <div class="w-full">
                <img
                    src="{{ $post['thumb'] }}"
                    alt="{{ $post['title'] }}"
                    class="w-full h-64 md:h-96 object-cover"
                >
            </div>

            <div class="p-6 md:p-10">

                <!-- Category -->
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-indigo-100 text-indigo-700
                                 px-3 py-1 rounded-full text-sm
                                 font-semibold">
                        {{ $post['category'] }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-3xl md:text-4xl
                           font-bold text-gray-900
                           leading-tight mb-4">
                    {{ $post['title'] }}
                </h1>

                <!-- Description -->
                <p class="text-gray-500 text-lg leading-relaxed">
                    {{ $post['desc'] }}
                </p>

                <!-- Author & Date -->
                <div class="flex flex-col sm:flex-row
                            sm:items-center sm:justify-between
                            gap-4 border-y border-gray-100
                            py-5 my-6">

                    <!-- Author -->
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full
                                    bg-indigo-100 text-indigo-700
                                    flex items-center justify-center">
                            <span class="font-bold">A</span>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $post['author'] }}
                            </p>
                            <p class="text-sm text-gray-400">
                                Penulis
                            </p>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="text-sm text-gray-500">
                        <p class="font-medium text-gray-700">
                            28 November 2026
                        </p>
                        <p>Tanggal publikasi</p>
                    </div>

                </div>

                <!-- Content -->
                <div class="prose prose-lg max-w-none
                            text-gray-700 leading-relaxed">
                    <p>
                        {{$post['content']}}
                    </p>
                </div>

            </div>
        </article>

    </div>
</x-layout>
