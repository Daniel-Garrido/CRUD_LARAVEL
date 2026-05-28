<x-layouts.app>
    
    <ul class="space-y-4 mb-4">
        
        @foreach ($posts as $post)
            <li>
                <article class="bg-dark rounded shadow-lg">
                    
                    <div class="px-6 py-2">
                        <img class="h-72cw-full object-cover object-center" src="{{$post->image}}" alt="">
                        
                        <h1 class="" >{{$post->title}}</h1>

                        <a href="{{ route('posts.show', $post) }}" class="text-blue-500 hover:underline">Read more</a>
                        
                        <div class="">
                            {{ $post->excerpt }}
                        </div>
                    </div>

                </article>
            </li>
        @endforeach

    </ul>

    <div>
        {{ $posts->links() }}
    </div>

</x-layouts.app>