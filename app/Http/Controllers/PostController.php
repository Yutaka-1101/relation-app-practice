<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $tag = request('tag');
        $posts = Post::with(['comments', 'tags'])->whereHas('tags', function ($q) use ($tag) {
            $q->where('name', $tag);
        })->get();

        return view("posts/index", ['posts' => $posts]);
    }
}
