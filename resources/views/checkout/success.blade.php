@extends('components.layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 text-center">
    <div class="max-w-md mx-auto">
        <div class="mb-8 flex justify-center">
            @if(session('checkout_method') === 'cod')
                <div class="bg-yellow-100 p-6 rounded-full">
                    <svg class="w-16 h-16 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            @else
                <div class="bg-green-100 p-6 rounded-full">
                    <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            @endif
        </div>
        
        @if(session('checkout_method') === 'cod')
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Order Placed!</h1>
            <p class="text-lg text-gray-600 mb-10">{{ session('success_message', 'Thank you for your order. Please pay with cash on delivery.') }}</p>
        @else
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Payment Successful!</h1>
            <p class="text-lg text-gray-600 mb-10">Thank you for your order. We've received your payment and will start processing your plants right away.</p>
        @endif
        
        <div class="space-y-4">
            <a href="{{ route('dashboard') }}" class="block w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl shadow-lg transition-colors">
                View My Orders
            </a>
            <a href="{{ route('shop.index') }}" class="block w-full bg-white border-2 border-primary text-primary hover:bg-primary hover:text-white font-bold py-4 rounded-xl transition-all">
                Continue Shopping
            </a>
        </div>
        
        <div class="mt-12 text-sm text-gray-500">
            A confirmation email has been sent to your registered address.
        </div>
    </div>
</div>
@endsection
