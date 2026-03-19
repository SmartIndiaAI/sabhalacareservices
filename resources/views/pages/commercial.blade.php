@extends('components.layouts.app')

@section('title', 'Commercial Services')

@section('content')
<!-- Hero Section -->
<div class="bg-gray-900 py-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 tracking-tighter uppercase italic"><span class="text-secondary">Commercial</span> Green spaces</h1>
        <p class="text-white/80 max-w-3xl mx-auto text-xl mb-12">
            Scaleable landscape solutions for corporate offices, hotels, hospitals, and real estate developers. Sustainable greenery that boosts productivity and ROI.
        </p>
        <a href="{{ route('contact.index') }}" class="inline-block bg-primary hover:bg-primary-dark text-white font-black py-5 px-12 rounded-full shadow-2xl transition-all transform hover:scale-105 tracking-widest uppercase">
            REQUEST A PROPOSAL
        </a>
    </div>
</div>

<!-- Commercial Offerings -->
<div class="py-24 bg-white" id="landscape">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div>
                <span class="text-secondary font-bold tracking-widest uppercase mb-2 block">Enterprise Design</span>
                <h2 class="text-4xl font-black text-gray-900 mb-8 uppercase leading-tight">Landscape <span class="text-primary italic">Architecture</span> & Strategy</h2>
                <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                    We don't just plant trees; we engineer ecosystems. Our commercial designers focus on water efficiency, indigenous biodiversity, and aesthetic alignment with your brand identity.
                </p>
                <ul class="space-y-4 mb-10">
                    <li class="flex items-start">
                        <div class="mt-1 bg-primary/20 p-1 rounded-md text-primary mr-4"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg></div>
                        <span class="font-bold text-gray-800">Vertical Corporate Greenery (Living Walls)</span>
                    </li>
                    <li class="flex items-start">
                        <div class="mt-1 bg-primary/20 p-1 rounded-md text-primary mr-4"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg></div>
                        <span class="font-bold text-gray-800">Sustainable Campus Landscaping</span>
                    </li>
                    <li class="flex items-start">
                        <div class="mt-1 bg-primary/20 p-1 rounded-md text-primary mr-4"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg></div>
                        <span class="font-bold text-gray-800">Interior Office "Jungle" Layouts</span>
                    </li>
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop" class="mt-10 rounded-3xl shadow-xl hover:-translate-y-2 transition-transform duration-500" alt="Commercial 1">
                <img src="{{ asset('images/commercial_lobby.png') }}" class="rounded-3xl shadow-xl hover:-translate-y-2 transition-transform duration-500" alt="Commercial 2">
            </div>
        </div>
    </div>
</div>

<!-- Professional Maintenance -->
<div class="py-24 bg-gray-50 border-y border-gray-100" id="maintenance">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row-reverse gap-16 items-center">
            <div class="flex-1">
                <span class="text-primary font-bold tracking-widest uppercase mb-2 block">Always Green</span>
                <h2 class="text-4xl font-black text-gray-900 mb-8 uppercase leading-tight">Professional <span class="text-secondary italic">Horticulture</span> Teams</h2>
                <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                    Commercial spaces require consistency. Our trained horticulturists manage your green assets with scientific precision, providing regular reporting on soil health, pest control, and growth indices.
                </p>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="p-6 bg-white rounded-2xl shadow-sm border border-gray-100">
                        <div class="text-3xl font-black text-primary mb-1">98%</div>
                        <div class="text-xs text-gray-500 font-bold uppercase tracking-widest">Client Retention</div>
                    </div>
                    <div class="p-6 bg-white rounded-2xl shadow-sm border border-gray-100">
                        <div class="text-3xl font-black text-secondary mb-1">500k+</div>
                        <div class="text-xs text-gray-500 font-bold uppercase tracking-widest">Sq. Ft managed</div>
                    </div>
                </div>
                <a href="{{ route('contact.index') }}" class="text-lg font-bold text-primary hover:text-primary-dark underline decoration-secondary decoration-4 underline-offset-8">Book a Site Evaluation →</a>
            </div>
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-secondary/10 rounded-full blur-3xl"></div>
                    <img src="https://images.unsplash.com/photo-1416879598555-46e386348ef5?q=80&w=1000&auto=format&fit=crop" class="rounded-[4rem] shadow-2xl relative z-10" alt="Maintenance">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="py-24 bg-primary relative overflow-hidden">
    <div class="absolute inset-0 bg-white opacity-5 pattern-dots"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-4xl font-black text-white mb-8 uppercase tracking-tighter">Ready to <span class="text-secondary italic">Greening</span> Your enterprise?</h2>
        <p class="text-white/70 max-w-2xl mx-auto mb-10 text-lg italic">"A green workspace isn't a luxury; it's a commitment to your team's wellbeing and our planet's future."</p>
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="{{ route('contact.index') }}" class="bg-white text-primary font-black py-5 px-12 rounded-full shadow-2xl hover:bg-secondary hover:text-white transition-all transform hover:scale-105 tracking-widest uppercase">
                GET QUOTE
            </a>
            <a href="{{ route('about') }}" class="border-2 border-white/30 text-white hover:bg-white/10 font-bold py-5 px-12 rounded-full transition-all tracking-widest uppercase">
                LEARN OUR MISSION
            </a>
        </div>
    </div>
</div>
@endsection
