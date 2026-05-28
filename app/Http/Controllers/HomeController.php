<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('published_at', 'desc')
        ->where('is_published', true)
        ->paginate(8);

        return view('welcome', compact('posts'));
    }
}
