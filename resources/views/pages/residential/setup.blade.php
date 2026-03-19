@extends('components.layouts.app')

@section('title', 'Garden Setup - Residential')

@section('content')
<!-- Hero Section -->
<div class="bg-primary pt-32 pb-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1558905619-17153c246dbc?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-6xl md:text-8xl font-black text-white mb-8 uppercase tracking-tighter leading-none italic">Create Your <span class="text-secondary">Dream Garden</span></h1>
        <p class="text-white/90 text-2xl max-w-3xl mx-auto mb-12 leading-relaxed font-medium italic">
            From urban balconies to backyard food forests, we help you design and build sustainable green retreats at home.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6">
            <a href="#quote" class="bg-white text-primary hover:bg-secondary hover:text-white font-black py-6 px-12 rounded-2xl shadow-2xl transition-all transform hover:scale-105 tracking-widest uppercase text-lg">
                Book a Site Visit
            </a>
            <div class="flex items-center justify-center gap-4 text-white/80 font-bold uppercase tracking-widest text-sm">
                <span class="w-10 h-[2px] bg-secondary"></span>
                Consultation Included
                <span class="w-10 h-[2px] bg-secondary"></span>
            </div>
        </div>
    </div>
</div>

<!-- Process Section -->
<div class="py-40 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-24">
            <h2 class="text-5xl font-black text-gray-900 mb-6 uppercase tracking-tighter italic">Our Setup <span class="text-primary italic">Process</span></h2>
            <div class="w-32 h-2 bg-secondary mx-auto rounded-full"></div>
            <p class="mt-8 text-gray-500 max-w-2xl mx-auto text-xl font-medium">Four steps to a thriving home sanctuary.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 text-center">
            <div class="relative">
                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary font-black text-3xl mx-auto mb-6 border-4 border-white shadow-xl">1</div>
                <h4 class="text-xl font-bold mb-3">Site Visit</h4>
                <p class="text-gray-600">Expert evaluation of sunlight, space, and water.</p>
            </div>
            <div class="relative">
                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary font-black text-3xl mx-auto mb-6 border-4 border-white shadow-xl">2</div>
                <h4 class="text-xl font-bold mb-3">Custom Design</h4>
                <p class="text-gray-600">Tailored plan for your aesthetic and culinary needs.</p>
            </div>
            <div class="relative">
                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary font-black text-3xl mx-auto mb-6 border-4 border-white shadow-xl">3</div>
                <h4 class="text-xl font-bold mb-3">Execution</h4>
                <p class="text-gray-600">Sourcing plants, soil mix, and professional installation.</p>
            </div>
            <div class="relative">
                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary font-black text-3xl mx-auto mb-6 border-4 border-white shadow-xl">4</div>
                <h4 class="text-xl font-bold mb-3">Handover</h4>
                <p class="text-gray-600">Guidance on care and long-term maintenance.</p>
            </div>
        </div>
    </div>
</div>

<!-- Quote Form -->
<div id="quote" class="py-40 bg-gray-50 border-y border-gray-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-[4rem] p-10 md:p-20 shadow-2xl border border-gray-100">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-black text-gray-900 mb-3 uppercase tracking-tighter italic">Request a <span class="text-primary">Proposal</span></h2>
                <p class="text-gray-500 text-lg italic">Tell us about your space and we'll be in touch!</p>
            </div>
            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-2xl mb-6">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="text" name="name" placeholder="Your Name" class="w-full px-6 py-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-primary/20 font-bold" required>
                    <input type="email" name="email" placeholder="Email Address" class="w-full px-6 py-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-primary/20 font-bold" required>
                </div>
                <input type="tel" name="phone" placeholder="Phone Number" class="w-full px-6 py-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-primary/20 font-bold" required>
                <textarea name="message" rows="5" placeholder="How can we help you?" class="w-full px-6 py-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-primary/20 font-bold" required></textarea>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-5 rounded-2xl transition-all shadow-xl tracking-widest uppercase">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
