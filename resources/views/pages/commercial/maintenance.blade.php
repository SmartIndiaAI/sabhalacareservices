@extends('components.layouts.app')

@section('title', 'Landscape Maintenance - Commercial')

@section('content')
<!-- Hero Section -->
<div class="bg-gray-50 pt-64 pb-32 relative overflow-hidden text-center">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1416879598555-46e386348ef5?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-5"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <h1 class="text-7xl md:text-9xl font-black text-gray-900 mb-8 tracking-tighter uppercase italic leading-none">Always <br><span class="text-primary italic">Pristine</span></h1>
        <p class="text-gray-600 text-2xl max-w-3xl mx-auto mb-16 font-medium italic">
            Professional horticulture teams for 24/7 commercial landscape upkeep and property value enhancement.
        </p>
        <div class="flex flex-wrap justify-center gap-6">
            <div class="px-10 py-4 bg-white border-2 border-gray-100 rounded-2xl font-black text-gray-500 shadow-xl flex items-center gap-3">
                <span class="w-4 h-4 bg-secondary rounded-full animate-pulse"></span>
                500k+ Sq. Ft Managed
            </div>
        </div>
    </div>
</div>

<!-- Features Grid -->
<div class="py-40 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
            <div class="text-center">
                <div class="w-20 h-20 bg-primary rounded-3xl flex items-center justify-center text-white mx-auto mb-8 transform -rotate-6 shadow-xl">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 21.355r-.015-.015V21a14.663 14.663 0 007.618-3.04"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4 uppercase italic">Regular Care</h3>
                <p class="text-gray-500 leading-relaxed font-bold italic">Scientific precision in watering, pruning, and feeding schedules.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-secondary rounded-3xl flex items-center justify-center text-white mx-auto mb-8 transform rotate-6 shadow-xl">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4 uppercase italic">Pest Control</h3>
                <p class="text-gray-500 leading-relaxed font-bold italic">Bi-weekly audits to detect and treat infestations organically.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-primary rounded-3xl flex items-center justify-center text-white mx-auto mb-8 transform -rotate-12 shadow-xl">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21h8a2 2 0 002-2v-9a2 2 0 00-2-2H8a2 2 0 00-2 2v9a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4 uppercase italic">Health Reporting</h3>
                <p class="text-gray-500 leading-relaxed font-bold italic">Monthly reports on plant health indices and carbon footprint impact.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="py-40 bg-gray-900">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-5xl md:text-7xl font-black text-white mb-12 uppercase italic leading-none tracking-tighter">Scaleable <span class="text-secondary">Solutions</span> <br>for Growing Businesses</h2>
        <a href="{{ route('contact.index') }}" class="inline-block bg-primary hover:bg-secondary text-white font-black py-8 px-16 rounded-[2rem] transition-all shadow-3xl tracking-widest uppercase text-xl transform hover:scale-105">
            Request Site Audit
        </a>
    </div>
</div>
@endsection
