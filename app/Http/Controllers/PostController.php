<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Post as GlobalPost;

class PostController extends Controller
{
    public function index(Post $post)
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.index');
    }

    public function store(Request $request)
    {
        // dd($request->title);
        $request['slug'] = Str::slug($request->title).'-'.time();
        // dd(request()->input('slug'));
        $val = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'desc' => ['required'],
            'slug' => ['required']
        ]);
        // $slug = $request->title;
        // Post::create($request->all());
        // dd(Str::slug($slug));
        Post::create($val);
        return redirect()->route('posts.index')->with('success', 'ok post create');
    }

    public function show($post)
    {
        $post = Post::find($post);
        return view('posts.show', compact('post'));
    }

    public function destroy(Post $post)
    {
        Post::findOrFail($post->slug)->delete();
     
        return redirect()->route('posts.index')->with('success', 'delete');
    }
}
