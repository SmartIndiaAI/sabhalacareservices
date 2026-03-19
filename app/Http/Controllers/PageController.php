<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about() { return view('pages.about'); }
    public function services() { return view('pages.services'); }
    
    // Residential Services
    public function resSetup() { return view('pages.residential.setup'); }
    public function resMaintenance() { return view('pages.residential.maintenance'); }
    public function resConsultation() { return view('pages.residential.virtual-consultation'); }

    // Commercial Services
    public function comDesign() { return view('pages.commercial.design'); }
    public function comMaintenance() { return view('pages.commercial.maintenance'); }

    public function blog() { 
        $blogs = \App\Models\Blog::where('is_published', true)->latest()->get();
        return view('pages.blog', compact('blogs')); 
    }

    public function blogShow($slug) {
        $blog = \App\Models\Blog::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('pages.blog_show', compact('blog'));
    }

    public function serviceShow($slug) {
        return view('pages.service_show', ['slug' => $slug]);
    }
}
