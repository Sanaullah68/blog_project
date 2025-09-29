@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <a href="{{ route('posts.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700">+ New Post</a>
  </div>

  @if($posts->count())
    <div class="space-y-4">
      @foreach($posts as $post)
        <div class="bg-white rounded-lg shadow p-4 flex items-start">
          <img src="{{ $post->image ? asset('storage/'.$post->image) : 'https://via.placeholder.com/120x80' }}"
               class="w-32 h-20 object-cover rounded mr-4">
          <div class="flex-1">
            <div class="flex justify-between items-start">
              <div>
                <h2 class="text-lg font-semibold">{{ $post->title }}</h2>
                <p class="text-sm text-gray-500">{{ $post->created_at->format('d M Y') }} • {{ $post->category->name ?? 'Uncategorized' }}</p>
              </div>
              <div class="flex space-x-2">
                <a href="{{ route('posts.edit', $post->id) }}" class="text-yellow-600 px-3 py-1 rounded border">Edit</a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                  @csrf
                  @method('DELETE')
                  <button class="bg-red-600 text-white px-3 py-1 rounded">Delete</button>
                </form>
              </div>
            </div>
            <p class="text-gray-700 mt-2 line-clamp-2">{{ Str::limit($post->content, 150) }}</p>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-6">
      {{ $posts->links() }} {{-- pagination links --}}
    </div>
  @else
    <div class="bg-white rounded-lg shadow p-6 text-center">
      <p class="text-gray-600">You have not created any posts yet.</p>
      <a href="{{ route('posts.create') }}" class="inline-block mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg">Create your first post</a>
    </div>
  @endif
</div>
@endsection
