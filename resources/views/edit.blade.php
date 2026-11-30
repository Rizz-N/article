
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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" >
    
        @foreach ($posts as $post)
            <x-card 
            :id="$post['id']"
            :title="$post['title']"
            :slug="$post['slug']"
            :thumb="$post['thumb']"
            :category="$post['category']"
            :desc="$post['desc']"
            :author="$post['author']"
            :content="$post['content']"
            :url="'/dashboard/edit/' . $post['slug']"
            buttonText="Edit"
            />
            
        @endforeach

    </div>
        

    </div>

</x-layout-admin>
