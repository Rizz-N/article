@props([
    'title',
    'slug',
    'thumb',
    'author',
    'category',
    'desc',
    'content',
    'url',
    'buttonText'
])

<div class="border border-gray-200 rounded-xl overflow-hidden
            flex flex-col bg-white shadow-sm
            hover:shadow-lg transition duration-300">

    <!-- Image -->
    <div class="w-full overflow-hidden">
        <img
            src="{{ $thumb }}"
            alt="{{ $title }}"
            class="w-full h-48 object-cover hover:scale-105 transition duration-300"
        >
    </div>

    <!-- Content -->
    <div class="p-5 flex flex-col gap-4">

        <!-- Category -->
        <span class="text-sm font-medium text-blue-600">
            {{ $category }}
        </span>

        <!-- Title -->
        <h2 class="text-xl font-bold text-gray-800">
            {{ $title }}
        </h2>

        <!-- Description -->
        <p class="text-sm text-gray-500 leading-relaxed">
            {{ $desc }}
        </p>

        <!-- Button -->
        <div class="pt-3 border-t border-gray-100">
            <a href="{{ $url }}"
               class="inline-flex items-center gap-2
                      text-blue-600 font-semibold
                      hover:text-blue-800 transition">
                {{ $buttonText }}
                <span>&rarr;</span>
            </a>
        </div>

    </div>
</div>
