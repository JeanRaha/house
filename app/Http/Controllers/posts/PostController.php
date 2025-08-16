<?php

namespace App\Http\Controllers\posts;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */  
    public function index()
    {
        $posts = Post::with('user')->get();
        // $posts = Post::with('user')->paginate(4);
        return view('posts.index', compact('posts'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');

    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(PostRequest $request)
    {
        if ($request->hasFile('image')) {
            $imagePath=$request->file('image')->store('uploads/images','public');
        }


        $post = new Post();
        $post->user_id = Auth::id();
        $post->title = $request->input('title');
        $post->prix = $request->input('prix');
        $post->content = $request->input('content');
        $post->quartier = $request->input('quartier');
        $post->numero = $request->input('numero');
        $post->image = $imagePath; 
        $post->save();


        return redirect()->route('posts.index')->with('success', 'Le post a été créé avec succès!');
    }

// seacher post
    public function seacher(Request $request )
    {
        $post = Post::whereAny(['title','quartier','numero','prix'],'like',"%$request->seacher%")->get();
        return view('posts.index',['posts'=>$post,'seacher'=>$request->seacher]);

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // $post = Post::findOrFail($id);
        return view('posts.show',compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->quartier = $request->input('quartier');
        $post->numero = $request->input('numero');

            
        if ($request->hasFile('image')) {
            $imagePath=$request->file('image')->store('uploads/images','public');
            $post->image = $imagePath;
        }

        $post->save();

        return redirect()->route('posts.show',$post->id)->with('success', 'Le post a été mis à jour avec succès!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return to_route('posts.index');
    }
}
