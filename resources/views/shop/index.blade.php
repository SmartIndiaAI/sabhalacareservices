@extends('components.layouts.app')

@section('title', 'Plant Packages')

@section('meta_description', 'Browse our curated collection of plant packages and landscaping products. Find the perfect plants for your garden with Sabhala Care Services.')

@section('content')
<div class="bg-white py-12 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center bg-gray-50 py-16 rounded-3xl">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Plant Packages</h1>
        <!-- Sorting dropdown -->
        <div class="flex justify-end mt-8 items-center max-w-4xl mx-auto">
            <form id="sortForm" action="{{ route('shop.index') }}" method="GET" class="flex items-center space-x-4 bg-white px-6 py-2 rounded-full shadow-sm border border-gray-200">
                <span class="text-sm font-medium text-gray-500 uppercase tracking-widest">Sort by:</span>
                <select name="sort" onchange="document.getElementById('sortForm').submit()" class="border-none bg-transparent text-gray-900 font-bold focus:ring-0 py-0 pl-2 pr-8 cursor-pointer">
                    <option value="" {{ request('sort') == '' ? 'selected' : '' }}>Featured</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
        @forelse($products as $product)
        <div class="group relative bg-gray-50 rounded-lg overflow-hidden flex flex-col h-full shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <a href="{{ route('shop.show', $product->slug) }}" class="flex-grow">
                <div class="overflow-hidden bg-gray-100 relative mb-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://images.unsplash.com/photo-1558904541-efa843a96f09?q=80&w=800&auto=format&fit=crop'">
                    @else
                        <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?q=80&w=800&auto=format&fit=crop" alt="Temporary Plant Image" class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                    <!-- Hover Overlay for View Details -->
                    <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="bg-white text-gray-900 font-bold py-2 px-6 rounded-full shadow-lg">View Details</span>
                    </div>
                </div>
                <div class="px-6 pb-2">
                    <h2 class="text-xl font-bold text-gray-900 group-hover:text-primary transition-colors">{{ $product->name }}</h2>
                    <span class="text-sm text-gray-500 line-clamp-2 mt-2">{{ $product->description }}</span>
                </div>
            </a>
            <div class="px-6 flex justify-between items-center mt-auto pb-6 border-t border-gray-100 pt-4">
                <span class="text-lg font-extrabold text-primary">₹ {{ number_format($product->price, 2) }}</span>
                <form action="{{ route('cart.add', $product->id) }}" method="POST" onsubmit="handleCartSubmit(event, this)">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="package" value="plants_only">
                    <button type="submit" name="action" value="add" class="bg-secondary hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-full shadow transition-colors flex items-center space-x-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>Add</span>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center">
            <h3 class="text-2xl text-gray-500">No plant packages available yet.</h3>
        </div>
        @endforelse
    </div>
</div>
@endsection
