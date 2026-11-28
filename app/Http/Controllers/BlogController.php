<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;


class BlogController extends Controller
{
    public function index()
    {
        $data = [
            'blogs' => Post::where('status', 1)->get(),
        ];

        return view('blog', $data);
    }

    public function detail($slug)
    {
        // Fetch the blog post based on the slug
        $data = [
            'detail' => Post::where('slug', $slug)->first(),
        ];

        // If no blog post is found, you can redirect or return an error
        if (!$data['detail']) {
            return redirect()->route('blog.index')->with('error', 'Blog post not found');
        }

        // Return the blog detail view with the 'detail' data
        return view('blog_detail', $data);
    }
}
