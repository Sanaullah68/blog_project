@extends('layouts.app')

@section('content')
  <div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="bg-white rounded-2xl shadow-md p-6">
      {{-- Post Image --}}
      <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://via.placeholder.com/800x400' }}"
        alt="{{ $post->title }}" class="w-full h-64 object-cover rounded-2xl mb-4">

      {{-- Category --}}
      <span class="text-sm text-indigo-600 font-semibold">
        {{ $post->category->name ?? 'Uncategorized' }}
      </span>

      {{-- Title --}}
      <h1 class="text-2xl font-bold mt-2 text-gray-800">{{ $post->title }}</h1>

      {{-- Author & Date --}}
      <div class="text-gray-500 text-sm mt-1">
        ✍️ {{ $post->user->name ?? 'Anonymous' }} | 📅 {{ $post->created_at->format('d M Y') }}
      </div>

      {{-- Content --}}
      <p class="text-gray-700 mt-4 whitespace-pre-line">{{ $post->content }}</p>

      {{-- Comments --}}
      <div class="mt-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">💬 Comments</h2>

        @forelse($post->comments as $comment)
          <div class="border-b border-gray-200 py-2">
            <p class="text-gray-700">{{ $comment->comment }}</p>
            <span class="text-gray-500 text-sm">— {{ $comment->user->name ?? 'Anonymous' }}</span>
          </div>
        @empty
          <p class="text-gray-500">No comments yet.</p>
        @endforelse
      </div>
      {{-- Add Comment --}}
      <div class="mt-6">
        <h3 class="text-lg font-semibold mb-2">Add a Comment</h3>

        <form action="{{ route('comments.store') }}" method="POST" class="space-y-3">
          @csrf
          <input type="hidden" name="post_id" value="{{ $post->id }}">

          <textarea name="comment" rows="3"
            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
            placeholder="Write your comment here...">{{ old('comment') }}</textarea>

          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Submit Comment
          </button>
        </form>
      </div>

      {{-- Back Button --}}
      <a href="{{ route('posts.index') }}"
        class="inline-block mt-6 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
        ← Back to Posts
      </a>
    </div>
  </div>
@endsection