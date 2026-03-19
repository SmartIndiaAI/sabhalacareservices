@extends('components.layouts.app')

@section('title', 'Home Garden Maintenance')

@section('content')
<!-- Hero Section -->
<div class="bg-gray-900 pt-64 pb-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1416879598555-46e386348ef5?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center text-white">
        <h1 class="text-6xl md:text-8xl font-black mb-8 uppercase tracking-tighter italic leading-none">Pristine <span class="text-secondary">Gardens</span>, Zero Effort</h1>
        <p class="text-white/80 text-2xl max-w-3xl mx-auto mb-12 font-medium italic">
            Professional horticulturists at your doorstep. Choose a plan that fits your garden's needs.
        </p>
    </div>
</div>

<!-- Pricing Section -->
<div class="py-40 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-24">
            <span class="text-secondary font-black tracking-widest uppercase mb-4 block italic">Our Plans</span>
            <h2 class="text-5xl font-black text-gray-900 uppercase tracking-tighter">Choose Your <span class="text-primary italic">Maintenance</span></h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <!-- Silver -->
            <div class="border-2 border-gray-100 rounded-[3rem] p-10 hover:border-primary/20 transition-all hover:shadow-2xl bg-gray-50/50 flex flex-col">
                <div class="mb-8">
                    <h3 class="text-2xl font-black text-gray-900 mb-2">SILVER PLAN</h3>
                    <p class="text-gray-500 font-bold">The Starter Package</p>
                </div>
                <div class="text-primary font-black text-4xl mb-8 italic">₹ 5,192 <span class="text-sm text-gray-400 not-italic font-medium">/ 3 Months</span></div>
                <ul class="space-y-4 mb-10 flex-1">
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Professional visit (Twice a month)
                    </li>
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Organic Fertilizers Included
                    </li>
                </ul>
                <a href="{{ route('contact.index') }}" class="block text-center bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl transition-all shadow-lg">ENROLL NOW</a>
            </div>

            <!-- Gold -->
            <div class="border-4 border-primary rounded-[3rem] p-10 shadow-2xl bg-white flex flex-col relative transform scale-105">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-secondary text-white px-8 py-2 rounded-full font-black text-sm uppercase tracking-widest shadow-lg">Most Popular</div>
                <div class="mb-8">
                    <h3 class="text-2xl font-black text-gray-900 mb-2">GOLD PLAN</h3>
                    <p class="text-gray-500 font-bold">The Complete Care</p>
                </div>
                <div class="text-primary font-black text-4xl mb-8 italic">₹ 9,204 <span class="text-sm text-gray-400 not-italic font-medium">/ 6 Months</span></div>
                <ul class="space-y-4 mb-10 flex-1">
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Weekly Professional Visits
                    </li>
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Premium Organic Nutrients
                    </li>
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Soil Health Audit
                    </li>
                </ul>
                <a href="{{ route('contact.index') }}" class="block text-center bg-primary hover:bg-primary-dark text-white font-black py-5 rounded-2xl transition-all shadow-xl">CHOOSE GOLD</a>
            </div>

            <!-- Platinum -->
            <div class="border-2 border-gray-100 rounded-[3rem] p-10 hover:border-primary/20 transition-all hover:shadow-2xl bg-gray-50/50 flex flex-col">
                <div class="mb-8 text-white">
                    <h3 class="text-2xl font-black text-gray-900 mb-2">PLATINUM</h3>
                    <p class="text-gray-500 font-bold">The VIP Treatment</p>
                </div>
                <div class="text-primary font-black text-4xl mb-8 italic">₹ 18,290 <span class="text-sm text-gray-400 not-italic font-medium">/ 12 Months</span></div>
                <ul class="space-y-4 mb-10 flex-1">
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Bi-Weekly Elite Visits
                    </li>
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Free Seeds & Saplings
                    </li>
                    <li class="flex items-center font-bold text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Pest Management Guarantee
                    </li>
                </ul>
                <a href="{{ route('contact.index') }}" class="block text-center bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl transition-all shadow-lg">GO PLATINUM</a>
            </div>
        </div>
    </div>
</div>
@endsection
