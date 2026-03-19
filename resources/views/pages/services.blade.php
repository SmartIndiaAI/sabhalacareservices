@extends('components.layouts.app')

@section('title', 'Services')

@section('content')
<div class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1416879598555-46e386348ef5?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Our Services</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-lg">
            Everything you need for a perfect garden.
        </p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 flex flex-col group">
            <div class="h-64 overflow-hidden relative">
                <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Garden Design">
            </div>
            <div class="p-8 flex-1">
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Garden Design</h3>
                <p class="text-gray-600 mb-6 leading-relaxed">Custom garden designs tailored to our specific landscape needs. Our experts will layout the perfect oasis for your home.</p>
                <a href="{{ route('services.show', 'garden-design') }}" class="text-primary font-bold hover:text-primary-dark mt-auto inline-block">View Details →</a>
            </div>
        </div>
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 flex flex-col group">
            <div class="h-64 overflow-hidden relative">
                <img src="https://images.unsplash.com/photo-1589923188651-cf7b94a8cfee?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Lawn Care">
            </div>
            <div class="p-8 flex-1">
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Lawn Care</h3>
                <p class="text-gray-600 mb-6 leading-relaxed">Regular mowing, edging, and fertilization for healthy lawns. We make sure your grass stays green year-round.</p>
                <a href="{{ route('services.show', 'lawn-care') }}" class="text-primary font-bold hover:text-primary-dark mt-auto inline-block">View Details →</a>
            </div>
        </div>
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 flex flex-col group">
            <div class="h-64 overflow-hidden relative">
                <img src="https://images.unsplash.com/photo-1622384729111-b040b2f5d72f?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Tree Trimming">
            </div>
            <div class="p-8 flex-1">
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Tree Trimming</h3>
                <p class="text-gray-600 mb-6 leading-relaxed">Pruning and shaping to keep your trees looking their best and growing healthy in your environment.</p>
                <a href="{{ route('services.show', 'tree-trimming') }}" class="text-primary font-bold hover:text-primary-dark mt-auto inline-block">View Details →</a>
            </div>
        </div>
    </div>
</div>
@endsection
