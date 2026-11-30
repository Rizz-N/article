<x-layout-admin>

    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-indigo-950">
                Edit Article
            </h1>
            <p class="text-gray-500 mt-2">
                Perbarui informasi artikel Anda.
            </p>
        </div>

        <!-- Form Edit -->
        <form
              method="POST"
              class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 md:p-8">

            @csrf
            @method('PUT')

            <h2 class="text-xl font-bold text-gray-800 mb-6">
                Informasi Artikel
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Title -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-2">
                        Judul Artikel
                    </label>

                    <input type="text"
                           name="title"
                           value="{{ old('title', $post['title']) }}"
                           class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">

                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-2">
                        Slug
                    </label>

                    <input type="text"
                           name="slug"
                           value="{{ old('slug', $post['slug']) }}"
                           class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">

                    @error('slug')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author -->
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">
                        Author
                    </label>

                    <input type="text"
                           name="author"
                           value="{{ old('author', $post['author']) }}"
                           class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">

                    @error('author')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">
                        Category
                    </label>

                    <select name="category"
                            class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">

                        @foreach (['Technology', 'Education', 'News', 'Programming', 'Design'] as $category)
                            <option value="{{ $category }}"
                                {{ old('category', $post['category']) == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach

                    </select>

                    @error('category')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Thumbnail -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-2">
                        Thumbnail URL
                    </label>

                    <input type="url"
                           name="thumb"
                           value="{{ old('thumb', $post['thumb']) }}"
                           class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">

                    @error('thumb')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <!-- Current Thumbnail -->
                    <div class="mt-4">
                        <p class="text-sm text-gray-500 mb-2">
                            Thumbnail saat ini:
                        </p>

                        <img src="{{ $post['thumb'] }}"
                             alt="{{ $post['title'] }}"
                             class="w-48 h-32 object-cover rounded-lg">
                    </div>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-2">
                        Description
                    </label>

                    <textarea name="desc"
                              rows="3"
                              class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">{{ old('desc', $post['desc']) }}</textarea>

                    @error('desc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-2">
                        Content
                    </label>

                    <textarea name="content"
                              rows="12"
                              class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">{{ old('content', $post['content']) }}</textarea>

                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-6 border-t">

                <a href=""
                   class="px-6 py-3 border rounded-lg text-gray-700 font-semibold text-center hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-3 bg-indigo-950 text-white rounded-lg font-semibold hover:bg-indigo-800 transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>

        <!-- Delete Article -->
        <div class="bg-white border border-red-200 rounded-2xl p-6">

            <h2 class="text-lg font-bold text-red-700">
                Hapus Artikel
            </h2>

            <p class="text-sm text-gray-500 mt-2 mb-4">
                Artikel yang dihapus tidak dapat dikembalikan.
            </p>

            <form 
                  method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg font-semibold transition">
                    Hapus Artikel
                </button>

            </form>

        </div>

    </div>

</x-layout-admin>