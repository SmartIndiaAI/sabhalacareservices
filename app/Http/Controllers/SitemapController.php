<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Product;

class SitemapController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('is_published', true)->get();
        $products = Product::all();

        return response()->view('sitemap', [
            'blogs' => $blogs,
            'products' => $products,
        ])->header('Content-Type', 'text/xml');
    }
}
