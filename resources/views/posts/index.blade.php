<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Blog Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">


    <main class="max-w-4xl mx-auto px-4">

        @extends('layouts.app')

        @section('content')
            <div class="container mx-auto px-4 py-8">
                <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">📚 Latest Posts</h1>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($posts as $post)
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300">
                            <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://via.placeholder.com/400x200' }}" alt="Post Image"
                                class="w-full h-48 object-cover rounded-t-2xl">

                            <div class="p-5">
                                <span class="text-sm text-indigo-600 font-semibold">
                                    {{ $post->category->name ?? 'Uncategorized' }}
                                </span>

                                <h2 class="text-xl font-semibold mt-2 text-gray-800 hover:text-indigo-600">
                                    {{ $post->title }}
                                </h2>

                                <p class="text-gray-600 mt-2 line-clamp-3">
                                    {{ Str::limit($post->content, 100) }}
                                </p>

                                <div class="mt-4 flex items-center justify-between">
                                    <span class="text-sm text-gray-500">
                                        ✍️ {{ $post->user->name ?? 'Anonymous' }}
                                    </span>
                                    <a href="{{ route('posts.show', $post->id) }}"
                                        class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endsection

    </main>

    <!-- <footer class="bg-white shadow p-4 mt-6 text-center text-gray-500">
        &copy; 2025 My Blog
    </footer> -->

</body>

</html>