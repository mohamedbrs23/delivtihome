<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Blog;

class BlogController extends Controller
{
 public function index()
{
    $blogs = Blog::where('status', 1)->latest()->paginate(6);
    return view('blog.index', compact('blogs'));
}

public function show($slug)
{
    $blog = Blog::where('slug', $slug)->firstOrFail();
    if ($blog->status != 1) abort(404);
    return view('blog.show', compact('blog'));
}

}

