@extends('components.layouts.app')

@section('title', 'Blog')

@section('meta_description', 'Read our latest gardening tips, landscaping advice, and plant care guides from Sabhala Care Services experts.')

@section('content')
<div class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1592424001804-1f1911488bc6?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Latest News & Blog</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-lg">
            Tips, tricks, and stories from our gardening experts.
        </p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        @forelse($blogs as $blog)
        <!-- Blog Card -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 flex flex-col">
            @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" class="w-full h-56 object-cover" alt="{{ $blog->title }}" onerror="this.src='https://images.unsplash.com/photo-1416879598555-46e386348ef5?q=80&w=600&auto=format&fit=crop'">
            @else
                <img src="https://images.unsplash.com/photo-1416879598555-46e386348ef5?q=80&w=600&auto=format&fit=crop" class="w-full h-56 object-cover" alt="Blog Image Placeholder">
            @endif
            <div class="p-6 flex-1 flex flex-col">
                <span class="text-xs font-bold text-yellow-500 uppercase tracking-wider mb-2 block">{{ $blog->created_at->format('M d, Y') }}</span>
                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $blog->title }}</h3>
                <div class="text-gray-600 mb-4 line-clamp-3 prose prose-sm">{!! strip_tags($blog->content) !!}</div>
                <a href="{{ route('blog.show', $blog->slug) }}" class="text-primary font-bold hover:underline mt-auto inline-block">Read More →</a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-20">
            <h3 class="text-2xl text-gray-500">No blog posts available yet. Check back soon!</h3>
        </div>
        @endforelse
    </div>
</div>
@endsection
