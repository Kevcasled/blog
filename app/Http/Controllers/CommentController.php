<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'text' => 'required|min:5',
        ]);

        $post->comments()->create([
            'user_id' => auth()->id(),
            'text' => $request->text,
        ]);

        return redirect()->route('posts.show', $post)->with('success', 'Comentario añadido.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        $post = $comment->post;
        $comment->delete();

        return redirect()->route('posts.show', $post)->with('success', 'Comentario eliminado.');
    }
}
