<x-app-layout>
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-12 flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">My Profile</h1>
                    <p class="mt-2 text-lg text-gray-600">Manage your account and view your green orders.</p>
                </div>
                <div class="mt-4 md:mt-0 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center rounded-full bg-white px-6 py-3 text-sm font-bold text-gray-900 shadow-sm border border-gray-200 hover:bg-gray-50 hover:border-gray-300 transition-all">
                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Edit Information
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex w-full sm:w-auto items-center justify-center rounded-full bg-red-50 text-red-600 px-6 py-3 text-sm font-bold shadow-sm border border-red-100 hover:bg-red-100 hover:border-red-200 transition-all">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white p-8 md:p-12 shadow-xl rounded-[2rem] border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Order History
                </h2>
                
                @if(auth()->user()->orders->count() > 0)
                    <div class="space-y-6">
                        @foreach(auth()->user()->orders()->orderBy('created_at', 'desc')->get() as $order)
                            <div class="border border-gray-100 bg-gray-50 rounded-2xl p-6 hover:shadow-md transition-shadow">
                                <div class="flex flex-col md:flex-row md:justify-between md:items-center border-b border-gray-200 pb-4 mb-4">
                                    <div class="mb-4 md:mb-0">
                                        <p class="text-sm text-gray-500 font-medium">Order Placed</p>
                                        <p class="text-gray-900 font-bold">{{ $order->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="mb-4 md:mb-0">
                                        <p class="text-sm text-gray-500 font-medium">Payment</p>
                                        <div>
                                            @if($order->payment_status === 'success')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 uppercase tracking-widest">
                                                    Success
                                                </span>
                                            @elseif($order->payment_status === 'cod')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 uppercase tracking-widest">
                                                    COD
                                                </span>
                                            @elseif($order->payment_status === 'pending')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 uppercase tracking-widest">
                                                    Pending
                                                </span>
                                            @elseif($order->payment_status === 'failed')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 uppercase tracking-widest">
                                                    Failed
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-800 uppercase tracking-widest">
                                                    {{ $order->payment_status }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-4 md:mb-0">
                                        <p class="text-sm text-gray-500 font-medium">Order Status</p>
                                        <div>
                                            @if($order->status === 'delivered')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 uppercase tracking-widest">
                                                    Delivered
                                                </span>
                                            @elseif($order->status === 'shipping' || $order->status === 'out for delivery')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 uppercase tracking-widest">
                                                    {{ $order->status }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 uppercase tracking-widest">
                                                    {{ $order->status ?? 'Pending' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-4 md:mb-0">
                                        <p class="text-sm text-gray-500 font-medium">Total Amount</p>
                                        <p class="text-gray-900 font-bold text-lg">₹{{ number_format($order->total, 2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium md:text-right">Order ID</p>
                                        <p class="text-gray-900 font-mono text-sm md:text-right">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                    <div class="w-full flex-grow flex-1">
                                        @php $items = is_string($order->items) ? json_decode($order->items, true) : $order->items; @endphp
                                        @if($items)
                                            <div class="space-y-3">
                                                @foreach($items as $item)
                                                    <div class="flex items-start sm:items-center justify-between bg-white p-3 rounded-xl border border-gray-100 shadow-sm">
                                                        <div class="flex items-center">
                                                            <span class="w-8 h-8 min-w-[2rem] rounded-full bg-primary/10 text-primary flex items-center justify-center text-sm font-bold mr-3">{{ $item['quantity'] }}</span>
                                                            <span class="font-bold text-gray-900 leading-tight">{{ $item['name'] }}</span>
                                                        </div>
                                                        <span class="text-gray-500 capitalize text-xs font-medium bg-gray-50 px-2 py-1 rounded-lg border border-gray-200 ml-3 text-right">{{ str_replace('_', ' ', $item['package'] ?? 'plants only') }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-gray-500 italic text-sm">No items found</p>
                                        @endif
                                    </div>

                                    @if($order->payment_status === 'pending' || $order->payment_status === 'failed')
                                        <div class="flex-shrink-0">
                                            <a href="{{ route('checkout.resume', $order->id) }}" class="inline-block px-3 py-1.5 bg-secondary hover:bg-yellow-600 focus:ring-4 focus:ring-yellow-200 text-white text-[10px] font-bold uppercase tracking-widest rounded transition-all shadow-sm whitespace-nowrap">
                                                Resume
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                        <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No purchases yet</h3>
                        <p class="text-gray-500 mb-8 max-w-md mx-auto">You haven't placed any orders. Discover our exclusive plant packages to bring nature indoors.</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center rounded-xl bg-primary hover:bg-primary-dark px-8 py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl transition-all hover:scale-105">
                            Browse Packages
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
