@extends('layouts.app')

@section('content')
<div class="w-full max-w-lg mx-auto bg-white shadow-lg rounded-2xl p-8">
    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Edit Post</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div>
            <label class="block text-sm font-medium mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        {{-- Content --}}
        <div>
            <label class="block text-sm font-medium mb-1">Content</label>
            <textarea name="content" rows="5"
                      class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('content', $post->content) }}</textarea>
        </div>

        {{-- Image --}}
        <div>
            <label class="block text-sm font-medium mb-1">Current Image</label>
            <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://via.placeholder.com/400x200' }}"
                 class="w-32 h-32 object-cover rounded mb-3">
            <input type="file" name="image"
                   class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        {{-- Buttons --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('posts.index') }}"
               class="px-6 py-2 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Update Post
            </button>
        </div>
    </form>
</div>
@endsection
