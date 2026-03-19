@extends('components.layouts.app')

@section('title', 'Landscape Design - Commercial')

@section('content')
<!-- Hero Section -->
<div class="bg-primary pt-32 pb-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-6xl md:text-9xl font-black text-white mb-8 tracking-tighter uppercase italic leading-none text-white">Enterprise <br><span class="text-secondary">Ecosystems</span></h1>
        <p class="text-white/90 text-2xl max-w-4xl mx-auto mb-16 font-medium italic leading-relaxed">
            Sustainable landscape architecture for corporate offices, retail hubs, and high-rise developments.
        </p>
        <a href="{{ route('contact.index') }}" class="bg-white text-primary font-black py-8 px-20 rounded-[2rem] shadow-3xl hover:bg-secondary hover:text-white transition-all transform hover:scale-105 tracking-widest uppercase text-2xl">
            Get a Design Quote
        </a>
    </div>
</div>

<!-- Sector Focus -->
<div class="py-40 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 group hover:bg-primary transition-all duration-300">
                <h3 class="text-xl font-black mb-4 group-hover:text-white uppercase">Corporate Offices</h3>
                <p class="text-gray-600 group-hover:text-white/80">Lobby living walls and workspace "jungles" for employee wellness.</p>
            </div>
            <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 group hover:bg-primary transition-all duration-300">
                <h3 class="text-xl font-black mb-4 group-hover:text-white uppercase">Retail Spaces</h3>
                <p class="text-gray-600 group-hover:text-white/80">Experiential greenery to increase dwell-time and customer ROI.</p>
            </div>
            <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 group hover:bg-primary transition-all duration-300">
                <h3 class="text-xl font-black mb-4 group-hover:text-white uppercase">Hospitality</h3>
                <p class="text-gray-600 group-hover:text-white/80">Lush resort landscapes and restaurant terrace design.</p>
            </div>
            <div class="p-8 bg-gray-50 rounded-3xl border border-gray-100 group hover:bg-primary transition-all duration-300">
                <h3 class="text-xl font-black mb-4 group-hover:text-white uppercase">Real Estate</h3>
                <p class="text-gray-600 group-hover:text-white/80">Master planning for gated communities and amenity spaces.</p>
            </div>
        </div>
    </div>
</div>

<!-- Sustainability Section -->
<div class="py-40 bg-gray-900 border-y border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-20">
            <div class="flex-1">
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=1000&auto=format&fit=crop" class="rounded-[4rem] shadow-2xl transform rotate-3" alt="Sustainability">
            </div>
            <div class="flex-1">
                <span class="text-secondary font-black tracking-widest uppercase mb-4 block italic">Our Mission</span>
                <h2 class="text-6xl font-black text-white mb-8 uppercase leading-tight italic tracking-tighter">Beyond <span class="text-primary italic">Aesthetics</span></h2>
                <p class="text-white/70 text-2xl mb-12 leading-relaxed font-medium italic">
                    "We don't just plant trees; we engineer ecosystems. Our commercial designers focus on water efficiency, indigenous biodiversity, and aesthetic alignment."
                </p>
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <div class="text-4xl font-black text-secondary italic mb-2">90%</div>
                        <p class="text-white/40 text-sm font-bold uppercase tracking-widest leading-relaxed">Water efficiency via smart irrigation</p>
                    </div>
                    <div>
                        <div class="text-4xl font-black text-secondary italic mb-2">100%</div>
                        <p class="text-white/40 text-sm font-bold uppercase tracking-widest leading-relaxed">Indigenous plant species selection</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
