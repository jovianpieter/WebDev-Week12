<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Routing\Controller;

class BlogController extends Controller{
    public function HalBlog()
    {
        $blogs = Blog::all();
        return view('blog', compact('blogs'));
    }
}