@extends('components.layouts.app')

@section('title', 'Your Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-10">Shopping Cart</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2">
            @if(session('cart') && count(session('cart')) > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <ul class="divide-y divide-gray-100">
                        @foreach(session('cart') as $id => $details)
                            <li class="p-6 flex items-center justify-between">
                                <div class="flex items-center">
                                    @if($details['image'])
                                        <img src="{{ \Illuminate\Support\Str::startsWith($details['image'], ['http://', 'https://']) ? $details['image'] : Storage::url($details['image']) }}" alt="{{ $details['name'] }}" class="w-20 h-20 object-cover rounded-lg mr-6">
                                    @else
                                        <div class="w-20 h-20 bg-gray-200 rounded-lg mr-6 hidden sm:block"></div>
                                    @endif
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900">{{ $details['name'] }}</h3>
                                        <p class="text-gray-500 text-sm mt-1">Package: {{ ucwords(str_replace('_', ' ', $details['package'])) }}</p>
                                        <p class="text-gray-900 font-medium mt-2">₹ {{ number_format($details['price'], 2) }} x {{ $details['quantity'] }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xl font-bold text-gray-900 mb-3">₹ {{ number_format($details['price'] * $details['quantity'], 2) }}</p>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">Remove</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <p class="text-gray-500 text-lg mb-6">Your cart is currently empty.</p>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-primary hover:bg-primary-dark text-white font-bold py-3 px-8 rounded-full transition-colors">
                        Return to Shop
                    </a>
                </div>
            @endif
        </div>

        <div class="lg:col-span-1">
            <div class="bg-gray-50 rounded-xl p-8 sticky top-24">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-4">Order Summary</h2>
                
                @php $total = 0 @endphp
                @foreach((array) session('cart') as $id => $details)
                    @php $total += $details['price'] * $details['quantity'] @endphp
                @endforeach
                
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-bold text-gray-900">₹ {{ number_format($total, 2) }}</span>
                </div>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-gray-600">Shipping</span>
                    <span class="text-green-600 font-bold">Free</span>
                </div>
                
                <div class="border-t border-gray-200 pt-6 mb-8 flex justify-between items-center">
                    <span class="text-xl font-bold text-gray-900">Total</span>
                    <span class="text-2xl font-extrabold text-primary">₹ {{ number_format($total, 2) }}</span>
                </div>
                
                @if(session('cart') && count(session('cart')) > 0)
                    <a href="{{ route('checkout.index') }}" class="block w-full text-center bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl shadow-lg transition-colors">
                        Proceed to Checkout
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
