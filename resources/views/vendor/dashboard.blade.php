@extends('components.layouts.app')

@section('title', 'Vendor Dashboard')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative" role="alert">
                <span class="block sm:inline font-medium">{{ session('success') }}</span>
            </div>
        @endif
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Vendor Dashboard</h1>
                <p class="mt-2 text-lg text-gray-600">Only your assigned orders and contacts appear here.</p>
            </div>
            <form method="POST" action="{{ route('vendor.logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center rounded-full bg-red-50 text-red-600 px-6 py-3 text-sm font-bold shadow-sm border border-red-100 hover:bg-red-100 hover:border-red-200 transition-all">
                    Sign Out
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="bg-white p-8 shadow-xl rounded-3xl border border-gray-100">
                <h2 class="text-2xl font-extrabold text-gray-900 mb-6">Assigned Orders</h2>

                @if($orders->count() === 0)
                    <p class="text-gray-600">No assigned orders yet.</p>
                @else
                    <div class="space-y-4">
                        @foreach($orders as $order)
                            <div class="border border-gray-100 bg-gray-50 rounded-2xl p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium">Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                                        <p class="font-bold text-gray-900 mt-1">₹{{ number_format($order->total, 2) }}</p>
                                        <p class="text-sm text-gray-600 mt-1">Payment Method: <span class="font-semibold">{{ strtoupper($order->payment_method ?? 'RAZORPAY') }}</span></p>
                                        <div class="mt-3">
                                            <form method="POST" action="{{ route('vendor.orders.update-status', $order) }}" class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                                @csrf
                                                @method('PATCH')
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm text-gray-600 font-medium">Payment:</span>
                                                    <select name="payment_status" class="text-xs rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary/50 py-1.5 pl-2 pr-8">
                                                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="success" {{ $order->payment_status === 'success' || $order->payment_status === 'paid' ? 'selected' : '' }}>Success</option>
                                                    </select>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm text-gray-600 font-medium">Order:</span>
                                                    <select name="status" class="text-xs rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary/50 py-1.5 pl-2 pr-8">
                                                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="shipping" {{ $order->status === 'shipping' ? 'selected' : '' }}>Shipping</option>
                                                        <option value="out for delivery" {{ $order->status === 'out for delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                    </select>
                                                </div>
                                                <button type="submit" class="text-xs bg-primary text-white px-3 py-1.5 rounded-lg hover:bg-primary-dark transition font-semibold">Update</button>
                                            </form>
                                        </div>
                                        <p class="text-xs text-gray-400 mt-3">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                                    </div>
                                    <div class="text-right">
                                        @if($order->delivery_lat && $order->delivery_lng)
                                            <a class="text-sm font-bold text-primary hover:text-primary-dark" target="_blank" rel="noopener"
                                               href="https://www.google.com/maps?q={{ $order->delivery_lat }},{{ $order->delivery_lng }}">
                                                Map
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white p-8 shadow-xl rounded-3xl border border-gray-100">
                <h2 class="text-2xl font-extrabold text-gray-900 mb-6">Assigned Contacts</h2>

                @if($contacts->count() === 0)
                    <p class="text-gray-600">No assigned contacts yet.</p>
                @else
                    <div class="space-y-4">
                        @foreach($contacts as $contact)
                            <div class="border border-gray-100 bg-gray-50 rounded-2xl p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $contact->name }}</p>
                                        <p class="text-sm text-gray-600 mt-1">{{ $contact->email }}</p>
                                        @if($contact->phone)
                                            <p class="text-sm text-gray-600 mt-1">Phone: <span class="font-semibold">{{ $contact->phone }}</span></p>
                                        @endif
                                        <p class="text-xs text-gray-500 mt-1">Status: <span class="font-semibold">{{ strtoupper($contact->status) }}</span></p>
                                    </div>
                                    <div class="text-right text-xs text-gray-500">
                                        {{ $contact->created_at->format('M d, Y') }}
                                    </div>
                                </div>
                                <p class="text-sm text-gray-700 mt-3 whitespace-pre-line">{{ $contact->message }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

