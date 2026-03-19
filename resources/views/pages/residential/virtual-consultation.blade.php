@extends('components.layouts.app')

@section('title', 'Virtual Garden Consultation')

@section('content')
<!-- Hero Section -->
<div class="bg-gray-900 pt-64 pb-32 relative overflow-hidden text-center md:text-left">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="flex-1">
                <h1 class="text-6xl md:text-8xl font-black text-white mb-8 uppercase italic leading-none tracking-tighter">Expert <span class="text-secondary">Advice</span> <br>Anywhere</h1>
                <p class="text-white/80 text-2xl mb-12 font-medium italic max-w-2xl leading-relaxed">
                    Not sure why your plants are drooping? Need a layout plan? Book a 1-on-1 video call with our master horticulturists.
                </p>
            </div>
            <div class="flex-shrink-0">
                <div class="bg-white/5 backdrop-blur-2xl p-10 rounded-[3rem] border border-white/10 shadow-3xl text-center">
                    <div class="text-secondary font-black text-6xl mb-2 italic">₹ 1,499</div>
                    <div class="text-white/40 text-sm font-bold uppercase tracking-widest mb-8">30-Minute Video Session</div>
                    <a href="{{ route('contact.index') }}" class="w-full block bg-primary hover:bg-primary-dark text-white font-black py-5 px-12 rounded-2xl shadow-xl transition-all uppercase tracking-widest text-lg">
                        Book Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- What we cover -->
<div class="py-40 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-20 items-center">
            <div>
                <h2 class="text-4xl font-black text-gray-900 mb-8 uppercase leading-tight">What to Expect from <span class="text-primary italic">Consultation</span></h2>
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center text-secondary flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-1">Diagnosis & Treatment</h4>
                            <p class="text-gray-600 font-medium">Identify pests, diseases, or nutrient deficiencies via high-res video.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center text-secondary flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-1">Space Optimization</h4>
                            <p class="text-gray-600 font-medium">Expert advice on balcony/terrace layouts based on sun path analysis.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1542314636-628886071424?q=80&w=1000&auto=format&fit=crop" class="rounded-[3rem] shadow-2xl" alt="Consultation">
                <div class="absolute -bottom-10 -left-10 bg-primary text-white p-8 rounded-3xl shadow-xl max-w-xs">
                    <p class="italic text-lg font-bold">"Solved my mealybug problem in under 15 minutes! Worth every paisa."</p>
                    <p class="mt-4 text-secondary font-black">- Aarti K., Home Gardener</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
