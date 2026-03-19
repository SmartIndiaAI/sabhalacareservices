@extends('components.layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
        
        <!-- Product Images -->
        <div>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-[500px] object-cover rounded-xl shadow-lg" onerror="this.src='https://images.unsplash.com/photo-1589923188900-85dae523342b?q=80&w=1000&auto=format&fit=crop'">
            @else
                <img src="https://images.unsplash.com/photo-1589923188900-85dae523342b?q=80&w=1000&auto=format&fit=crop" alt="Temporary Plant Image" class="w-full h-[500px] object-cover rounded-xl shadow-lg">
            @endif
        </div>

        <!-- Product Info -->
        <div>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $product->name }}</h1>
            
            <div class="flex items-center mb-6">
                <div class="text-yellow-400 text-lg mr-2">★★★★★</div>
                <span class="text-gray-500 text-sm">0 Review(s) | <a href="#" class="underline hover:text-primary">Write a review</a></span>
            </div>

            <div class="text-2xl text-gray-900 mb-2">MRP: <span class="font-bold">₹ {{ number_format($product->price, 2) }}</span></div>
            <p class="text-sm text-gray-500 mb-8">Inclusive of taxes</p>

            <form action="{{ route('cart.add', $product->id) }}" method="POST" id="addToCartForm" onsubmit="handleCartSubmit(event, this)">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Package <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="relative">
                            <input type="radio" name="package" id="pkg_plants_only" value="plants_only" class="hidden peer" checked required>
                            <label for="pkg_plants_only" class="block border border-gray-300 rounded p-3 text-center cursor-pointer hover:border-primary peer-checked:border-primary peer-checked:bg-primary-50 peer-checked:text-primary transition">
                                <span class="text-sm font-medium">Plants Only (Sapling Covers)</span>
                            </label>
                        </div>
                        <div class="relative">
                            <input type="radio" name="package" id="pkg_plants_pots" value="plants_pots" class="hidden peer" required>
                            <label for="pkg_plants_pots" class="block border border-gray-300 rounded p-3 text-center cursor-pointer hover:border-primary peer-checked:border-primary peer-checked:bg-primary-50 peer-checked:text-primary transition">
                                <span class="text-sm font-medium">Plants + Pots (Ready to Place)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantity:</label>
                    <div class="flex items-center border border-gray-300 rounded w-32">
                        <button type="button" onclick="document.getElementById('qty').stepDown()" class="px-4 py-2 text-gray-600 hover:text-primary">-</button>
                        <input type="number" id="qty" name="quantity" value="1" min="1" class="w-full text-center focus:outline-none bg-transparent appearance-none border-none pointer-events-none">
                        <button type="button" onclick="document.getElementById('qty').stepUp()" class="px-4 py-2 text-gray-600 hover:text-primary">+</button>
                    </div>
                </div>

                <button type="submit" name="action" value="add" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl shadow-lg transition-colors mb-4 focus:ring-4 focus:ring-primary-200">
                    Add To Cart
                </button>
                <button type="submit" name="action" value="buy_now" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-extrabold py-4 rounded-xl shadow-lg transition-colors focus:ring-4 focus:ring-yellow-200">
                    Buy Now
                </button>
            </form>


            <div class="mt-8 border-t border-gray-200 pt-8">
                <h3 class="font-bold text-gray-900 mb-4 uppercase tracking-wider text-sm">Description</h3>
                <div class="text-gray-600 leading-relaxed">
                    {{ $product->description ?? 'No description provided.' }}
                </div>
            </div>
            
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h3 class="font-bold text-primary mb-2 uppercase tracking-wide text-sm">FREE SHIPPING!!</h3>
                <p class="text-gray-900 font-bold">Breathe Better. Live Better.</p>
            </div>
        </div>

    </div>
</div>
@endsection
