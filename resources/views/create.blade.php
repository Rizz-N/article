
<x-layout-admin>

    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-indigo-950">
                Create Article
            </h1>

            <p class="text-gray-500 mt-2">
                Tambahkan artikel baru ke website Anda.
            </p>
        </div>

        <!-- Form -->
        <form action="/admin/posts" method="POST"
              class="bg-white border border-gray-200
                     rounded-2xl shadow-sm p-6 md:p-8">

            @csrf

            <!-- Informasi Artikel -->
            <div class="mb-8">

                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    Informasi Artikel
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- Title -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold
                                      text-gray-700 mb-2">
                            Judul Artikel
                        </label>

                        <input type="text"
                               name="title"
                               placeholder="Masukkan judul artikel"
                               value="{{ old('title') }}"
                               class="w-full border border-gray-300
                                      rounded-lg px-4 py-3 outline-none
                                      focus:ring-2 focus:ring-indigo-500">

                        @error('title')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold
                                      text-gray-700 mb-2">
                            Slug
                        </label>

                        <input type="text"
                               name="slug"
                               placeholder="judul-artikel-anda"
                               value="{{ old('slug') }}"
                               class="w-full border border-gray-300
                                      rounded-lg px-4 py-3 outline-none
                                      focus:ring-2 focus:ring-indigo-500">

                        @error('slug')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Author -->
                    <div>
                        <label class="block text-sm font-semibold
                                      text-gray-700 mb-2">
                            Author
                        </label>

                        <input type="text"
                               name="author"
                               placeholder="Nama penulis"
                               value="{{ old('author') }}"
                               class="w-full border border-gray-300
                                      rounded-lg px-4 py-3 outline-none
                                      focus:ring-2 focus:ring-indigo-500">

                        @error('author')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-semibold
                                      text-gray-700 mb-2">
                            Category
                        </label>

                        <select name="category"
                                class="w-full border border-gray-300
                                       rounded-lg px-4 py-3 outline-none
                                       focus:ring-2 focus:ring-indigo-500">

                            <option value="">Pilih kategori</option>
                            <option value="Technology">Technology</option>
                            <option value="Education">Education</option>
                            <option value="News">News</option>

                        </select>

                        @error('category')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Thumbnail -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold
                                      text-gray-700 mb-2">
                            Thumbnail URL
                        </label>

                        <input type="url"
                               name="thumb"
                               placeholder="https://example.com/image.jpg"
                               value="{{ old('thumb') }}"
                               class="w-full border border-gray-300
                                      rounded-lg px-4 py-3 outline-none
                                      focus:ring-2 focus:ring-indigo-500">

                        @error('thumb')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold
                                      text-gray-700 mb-2">
                            Description
                        </label>

                        <textarea name="desc"
                                  rows="3"
                                  placeholder="Tuliskan deskripsi singkat artikel..."
                                  class="w-full border border-gray-300
                                         rounded-lg px-4 py-3 outline-none
                                         focus:ring-2 focus:ring-indigo-500">{{ old('desc') }}</textarea>

                        @error('desc')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>

            </div>

            <!-- Content -->
            <div class="border-t border-gray-200 pt-6">

                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    Konten Artikel
                </h2>

                <label class="block text-sm font-semibold
                              text-gray-700 mb-2">
                    Content
                </label>

                <textarea name="content"
                          rows="12"
                          placeholder="Tuliskan konten artikel secara lengkap..."
                          class="w-full border border-gray-300
                                 rounded-lg px-4 py-3 outline-none
                                 focus:ring-2 focus:ring-indigo-500">{{ old('content') }}</textarea>

                @error('content')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Buttons -->
            <div class="flex flex-col-reverse sm:flex-row
                        justify-end gap-3 border-t border-gray-200
                        pt-6 mt-6">

                <a href="/admin/posts"
                   class="px-6 py-3 rounded-lg border
                          border-gray-300 text-gray-700
                          font-semibold text-center
                          hover:bg-gray-50 transition">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-3 rounded-lg
                               bg-indigo-950 text-white
                               font-semibold hover:bg-indigo-800
                               transition">
                    + Simpan Artikel
                </button>

            </div>

        </form>

    </div>

</x-layout-admin>
