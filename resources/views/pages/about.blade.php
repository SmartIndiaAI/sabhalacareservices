@extends('components.layouts.app')

@section('title', 'About Us')

@section('meta_description', 'Learn about Sabhala Care Services - your trusted partner for sustainable landscaping and garden care. Discover our mission to create beautiful, eco-friendly green spaces.')

@section('content')
<div class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1589923188900-85dae523342b?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6">About Sabhala Care Services</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-lg">
            Driven by our belief that sustainability and affordability go hand in hand.
        </p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission & Vision</h2>
            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                Sabhala Care Services Network is a social enterprise that builds sustainable and beautiful green spaces. We bring the best-kept secrets for a greener, cleaner city space right to your door.
            </p>
            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                Our team of expert botanists, landscapers, and gardeners work tirelessly to transform ordinary spaces into breathtaking gardens. We believe everyone deserves a piece of nature in their urban lifestyle.
            </p>
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-green-50 p-6 rounded-xl border border-green-100">
                    <h4 class="text-2xl font-bold text-primary mb-2">500+</h4>
                    <p class="text-gray-600">Gardens Transformed</p>
                </div>
                <div class="bg-green-50 p-6 rounded-xl border border-green-100">
                    <h4 class="text-2xl font-bold text-primary mb-2">50+</h4>
                    <p class="text-gray-600">Expert Botanists</p>
                </div>
            </div>
        </div>
        <div class="relative h-[600px] rounded-2xl overflow-hidden shadow-2xl">
            <img src="{{ asset('images/ai/about_mission.png') }}" class="w-full h-full object-cover" alt="Garden design and maintenance process" loading="lazy">
        </div>
    </div>
</div>
@endsection
