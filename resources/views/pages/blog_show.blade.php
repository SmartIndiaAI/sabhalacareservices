@extends('components.layouts.app')

@section('title', $blog->title)

@section('content')
<!-- Hero Section -->
<div class="bg-primary py-24 relative overflow-hidden">
    @if($blog->image)
        <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('{{ asset('storage/' . $blog->image) }}');"></div>
    @else
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1592424001804-1f1911488bc6?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-30"></div>
    @endif
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-block px-4 py-1 rounded-full bg-yellow-500 text-white font-bold text-xs uppercase tracking-wider mb-6">
            {{ $blog->created_at->format('M d, Y') }}
        </span>
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">{{ $blog->title }}</h1>
        <div class="w-20 h-1 bg-secondary mx-auto mb-8"></div>
    </div>
</div>

<!-- Blog Content -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden -mt-24 relative z-20 border border-gray-100">
        <div class="p-8 md:p-16">
            <div class="prose prose-lg prose-green max-w-none">
                {!! $blog->content !!}
            </div>
            
            <div class="mt-16 pt-8 border-t border-gray-100 flex justify-between items-center flex-wrap gap-4">
                <a href="{{ route('blog') }}" class="inline-flex items-center space-x-2 text-primary hover:text-secondary transition-colors font-bold uppercase tracking-wider text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Back to all posts</span>
                </a>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-500 text-sm font-medium">Share:</span>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-secondary hover:text-white transition-all transform hover:scale-110">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
