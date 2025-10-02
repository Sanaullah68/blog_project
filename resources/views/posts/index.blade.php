@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">📚 Latest Posts</h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 flex flex-col">
                    {{-- Post Image --}}
                    <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://via.placeholder.com/400x200' }}"
                        alt="Post Image" class="w-full h-48 object-cover rounded-t-2xl">

                    {{-- Post Content --}}
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            {{-- Category --}}
                            <span class="text-sm text-indigo-600 font-semibold">
                                {{ $post->category->name ?? 'Uncategorized' }}
                            </span>

                            {{-- Title --}}
                            <h2 class="text-xl font-semibold mt-2 text-gray-800 hover:text-indigo-600">
                                {{ $post->title }}
                            </h2>

                            {{-- Content Snippet --}}
                            <p class="text-gray-600 mt-2 line-clamp-3">
                                {{ Str::limit($post->content, 100) }}
                            </p>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm text-gray-500">
                                {{ $post->user->name ?? 'Anonymous' }}
                            </span>
                            <div class="flex space-x-2">
                                <a href="{{ route('posts.show', $post->id) }}"
                                    class="bg-indigo-600 text-white text-sm px-3 py-1 rounded-lg hover:bg-indigo-700 transition">
                                    Read More
                                </a>
                                @can('update',$post)
                                    <a href="{{ route('posts.edit', $post->id) }}"
                                        class="bg-yellow-500 text-white text-sm px-3 py-1 rounded-lg hover:bg-yellow-600 transition">
                                        Edit
                                    </a>
                                @endcan
                                @can('delete',$post)
                                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-600 text-white text-sm px-3 py-1 rounded-lg hover:bg-red-700 transition">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection