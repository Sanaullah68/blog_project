<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('comments')->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $users = \App\Models\User::all();
        $categories = \App\Models\Category::all();
        return view('posts.create', compact('users', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'category' => 'required|string|max:255', // text field instead of category_id
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        // Find or create category by name
        $category = \App\Models\Category::firstOrCreate([
            'name' => $validated['category']
        ]);

        // Assign category_id
        $validated['category_id'] = $category->id;
        unset($validated['category']); // remove the raw text field, not needed in posts table

        // Assign current user
        $validated['user_id'] = auth()->id();

        // Create post
        \App\Models\Post::create($validated);

        return redirect()->route('dashboard')->with('success', 'Post created successfully!');
    }



    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $comments = $post->comments()->latest()->paginate(5);
        $post->load('comments.user', 'category', 'user');
        return view('posts.show', compact('post', 'comments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        $users = \App\Models\User::all();
        $categories = \App\Models\Category::all();

        return view('posts.edit', compact('post', 'users', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');

            $validated['image'] = $path;
        }

        Post::update($validated);


        return redirect()->route('posts.index')->with('success', 'Post is sucessfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post, $id)
    {
        $this->authorize('delete', $post); // Only author can delete
        $post->delete();
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'post is successfully deleted');
    }
}
