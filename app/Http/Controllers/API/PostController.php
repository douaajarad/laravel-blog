<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
public function index() {
        return Post::with(['user','category','tags','comments.user'])->get();
    }
    public function show(Post $post) {
        return $post->load(['user','category','tags','comments.user']);
    }

    public function store(Request $request) {
        $post = auth()->user()->posts()->create($request->only('title','content','category_id'));
        if($request->tags){
            $post->tags()->sync($request->tags);
        }
        return response()->json($post, 201);
    }

    public function update(Request $request, Post $post) {
        $this->authorize('update', $post);
        $post->update($request->only('title','content','category_id'));
        if($request->tags){
            $post->tags()->sync($request->tags);
        }
        return response()->json($post);
    }

    public function destroy(Post $post) {
        $this->authorize('delete', $post);
        $post->delete();
        return response()->json(null, 204);
    }
}
