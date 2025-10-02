<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Create Post Button -->
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">My Posts</h1>
                        <a href="{{ route('posts.create') }}" 
                           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            + New Post
                        </a>
                    </div>

                    <!-- Posts List -->
                    @if($posts->count())
                        <div class="space-y-4">
                            @foreach($posts as $post)
                                <div class="bg-white dark:bg-gray-700 rounded-lg shadow p-4">
                                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                        {{ $post->title }}
                                    </h2>
                                    <p class="text-sm text-gray-500">
                                        {{ $post->created_at->format('d M Y') }} • {{ $post->category->name ?? 'Uncategorized' }}
                                    </p>
                                    <p class="text-gray-700 dark:text-gray-300 mt-2">
                                        {{ Str::limit($post->content, 100) }}
                                    </p>
                                    <div class="mt-3 flex space-x-2">
                                        <a href="{{ route('posts.edit', $post) }}" 
                                           class="text-yellow-600 border px-3 py-1 rounded">Edit</a>
                                        <form action="{{ route('posts.destroy', $post) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-600 text-white px-3 py-1 rounded">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $posts->links() }}
                        </div>
                    @else
                        <div class="text-center text-gray-500">
                            You have not created any posts yet.
                            <a href="{{ route('posts.create') }}" 
                               class="inline-block mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg">
                                Create your first post
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
