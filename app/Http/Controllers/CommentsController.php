<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;



class CommentsController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function store(Request $request){
        $request->validate([
            'comment' => 'required|string',
            'post_id' => 'required|exists:posts,id',
        ]);

        Comment::create([
            'user_id' => auth()->id() ?? 1,
            'post_id' => $request->post_id,
            'comment' => $request->comment,
        ]);

        return back()->with('success','Cooments added successfully');
    }
}
