<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommentController extends Controller
{
public function store(Request $request, Post $post) {
        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content
        ]);
        return response()->json($comment, 201);
    }

    public function update(Request $request, Comment $comment) {
        $this->authorize('update', $comment);
        $comment->update($request->only('content'));
        return response()->json($comment);
    }

    public function destroy(Comment $comment) {
        $this->authorize('delete', $comment);
        $comment->delete();
        return response()->json(null, 204);
    }
}
