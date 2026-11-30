<x-layout>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" >
    
        @foreach ($posts as $post)
            <x-card 
            :title="$post['title']"
            :slug="$post['slug']"
            :thumb="$post['thumb']"
            :category="$post['category']"
            :desc="$post['desc']"
            :author="$post['author']"
            :content="$post['content']"
            :url="'/blogs/' . $post['slug']"
            buttonText="Read More"
            />
            
        @endforeach

    </div>

</x-layout>