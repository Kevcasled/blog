<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user', 'category')->latest()->paginate(15);
        return view('admin.posts.index', compact('posts'));
    }

    public function changeStatus(Request $request, Post $post)
    {
        $request->validate(['status' => 'required|in:draft,published']);
        $post->update(['status' => $request->status]);

        return redirect()->route('admin.posts.index')->with('success', 'Estado del post actualizado.');
    }

    public function destroy(Post $post)
    {
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post eliminado.');
    }
}
