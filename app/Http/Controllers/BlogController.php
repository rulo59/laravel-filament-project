<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // Mostrar lista de posts publicados
    public function index()
    {
        $posts = Post::where('publicado', true)
            ->latest()
            ->paginate(12);

        return view('blog.index', compact('posts'));
    }

    // Mostrar un post individual
    public function show(Post $post)
    {
        // Verificar que el post esté publicado
        if (!$post->publicado) {
            abort(404);
        }

        return view('blog.show', compact('post'));
    }
}
