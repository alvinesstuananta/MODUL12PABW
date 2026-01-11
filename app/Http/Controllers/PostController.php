<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;                 

class PostController extends Controller
{
    //get all posts
    public function index()
    {
        $posts = Post::all();
        $posts->each(function ($post){
            if ($post->image) {
                $post->image_url = url('storage/' . $post->image);
            }
        });
        return response()->json($posts);
    }

    //create a new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:225',
            'author' => 'required|string|max:225',
            'article' => 'required',
            'imgae' => 'Nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title','author','article']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('posts',$imageName,'public');
            $data['image'] = $imagePath;
        }

        $post = Post::create($data);

        if ($post->image) {
            $post->image_url = url('storage/' . $post->image);
        }

        return response()->json($post, 201);
    }

    public function show ($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'],404);
        }
        if ($post->image) {
            $post->image_url = url('storage/' . $post->image);
        }

        return response()->json($post);
    }

    //update a post by ID
    public function update(Request $request,$id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $request->validate([
            'title' => 'string|max:225',
            'author' => 'string|max:225',
            'article' => 'nullable',
        ]);

        $data = $request->only(['title','author','article']);

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('posts',$imageName,'public');
            $data['image'] = $imagePath;
        }
        
        $post->update($request->all());

        if ($post->image) {
            $post->image_url = url('storage/' . $post->image);
        }

        return $post;
    }

    //delete a post by ID 
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        } 
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }                                                               

        $post->delete();

        return  response()->json(['message' => 'Post deleted successfully']);
    }
}
