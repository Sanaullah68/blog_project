<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('comments')->get();
        return view('posts.index',compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $users = \App\Models\User::all();
        $categories = \App\Models\Category::all();
       return view('posts.create', compact('users','categories'));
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
        ]);

        if($request->hasFile('image')){
            $path = $request->file('image')->store('images','public');

            $validated['image'] = $path;
        }

        $validated['user_id'] = auth()->id() ?? 1;
        $validated['category_id'] = 1;

        Post::create($validated);

        return redirect()->route('posts.index')->with('success','Post is sucessfully created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
       return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if($request->hasFile('image')){
            $path = $request->file('image')->store('images','public');

            $validated['image'] = $path;
        }

        $validated['user_id'] = auth()->id() ?? 1;
        $validated['category_id'] = 1;

        Post::update($validated);

        return redirect()->route('posts.index')->with('success','Post is sucessfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')->with('success','post is successfully deleted');
    }
}
