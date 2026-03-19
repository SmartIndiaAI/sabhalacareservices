@extends('components.layouts.app')

@section('title', 'Residential Services')

@section('content')
<!-- Hero Section -->
<div class="bg-primary py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1598902108854-10e335adac99?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-30"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 leading-tight">Bring Nature to Your <span class="text-secondary">Home</span></h1>
            <p class="text-white/90 text-xl mb-10 leading-relaxed">
                Transform your balconies, terraces, and backyards into lush green retreats. Sabhala Care Services specializes in sustainable residential gardening.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('contact.index') }}" class="bg-secondary hover:bg-secondary-dark text-white font-bold py-4 px-10 rounded-xl shadow-xl transition-all border-b-4 border-yellow-700 active:border-b-0 active:translate-y-1">
                    GET A FREE VISIT
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Garden Setup Services -->
<div class="py-24 bg-white" id="setup">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-gray-900 mb-4 uppercase tracking-tight">Garden Setup</h2>
            <div class="w-24 h-1.5 bg-secondary mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Balcony Garden -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 group hover:bg-white hover:shadow-2xl transition-all duration-300">
                <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mb-6 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Balcony Gardens</h3>
                <p class="text-gray-600 leading-relaxed">Perfect for apartments. We use vertical planters and smart space-saving solutions to create your private sky-oasis.</p>
            </div>

            <!-- Terrace Garden -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 group hover:bg-white hover:shadow-2xl transition-all duration-300">
                <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mb-6 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Terrace Gardens</h3>
                <p class="text-gray-600 leading-relaxed">Expand your living space. We design lush rooftop landscapes with irrigation systems and sustainable soil mixes.</p>
            </div>

            <!-- Backyard Garden -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 group hover:bg-white hover:shadow-2xl transition-all duration-300">
                <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mb-6 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Backyard Gardens</h3>
                <p class="text-gray-600 leading-relaxed">Turn your land into a food forest or a zen retreat. Expert vegetable patches and ornamental landscaping.</p>
            </div>
        </div>
    </div>
</div>

<!-- Maintenance Packages -->
<div class="py-24 bg-gray-50" id="maintenance">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-gray-900 mb-4 uppercase tracking-tight text-primary">Maintenance Packages</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Professional care for your plants by trained Sabhala Care Services farmers.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-5xl mx-auto">
            <!-- Silver Plan -->
            <div class="bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100 flex flex-col relative overflow-hidden group">
                <div class="absolute top-0 right-0 bg-gray-200 py-2 px-10 rotate-45 transform translate-x-8 translate-y-4 font-bold text-xs uppercase text-gray-600">Starter</div>
                <h3 class="text-3xl font-extrabold text-gray-900 mb-4">Silver Plan</h3>
                <div class="text-primary font-black text-5xl mb-6 italic italic">₹ 4,999 <span class="text-sm text-gray-400 not-italic font-medium">/ 3 Months</span></div>
                <ul class="space-y-4 mb-10 flex-1">
                    <li class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Professional Gardener Visit (Twice a month)
                    </li>
                    <li class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Organic Fertilizers Included
                    </li>
                    <li class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Soil Health Monitoring
                    </li>
                </ul>
                <a href="{{ route('contact.index') }}" class="block text-center bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-2xl transition-all shadow-lg group-hover:scale-105">
                    ENROLL NOW
                </a>
            </div>

            <!-- Platinum Plan -->
            <div class="bg-primary rounded-[3rem] p-10 shadow-2xl border border-primary-dark flex flex-col relative overflow-hidden group transform lg:scale-105">
                <div class="absolute top-0 right-0 bg-secondary py-2 px-10 rotate-45 transform translate-x-8 translate-y-4 font-bold text-xs uppercase text-white">Best Value</div>
                <h3 class="text-3xl font-extrabold text-white mb-4">Platinum Plan</h3>
                <div class="text-secondary font-black text-5xl mb-6 italic">₹ 14,999 <span class="text-sm text-white/60 not-italic font-medium">/ 12 Months</span></div>
                <ul class="space-y-4 mb-10 flex-1">
                    <li class="flex items-center text-white/90">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Professional Gardener Visit (4 times a month)
                    </li>
                    <li class="flex items-center text-white/90">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Premium Organic Supplies Included
                    </li>
                    <li class="flex items-center text-white/90">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Free Virtual Consultations (Anytime)
                    </li>
                    <li class="flex items-center text-white/90">
                        <svg class="w-5 h-5 text-secondary mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        Pest & Disease Management Guarantee
                    </li>
                </ul>
                <a href="{{ route('contact.index') }}" class="block text-center bg-secondary hover:bg-secondary-dark text-white font-bold py-4 rounded-2xl transition-all shadow-lg group-hover:scale-105">
                    GO FULL PLATINUM
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Why Choose Us -->
<div class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="flex-1">
                <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=1000&auto=format&fit=crop" class="rounded-3xl shadow-2xl" alt="Maintenance">
            </div>
            <div class="flex-1">
                <h2 class="text-4xl font-black text-gray-900 mb-8 uppercase">Why Trust <span class="text-primary">Sabhala Care Services</span>?</h2>
                <div class="space-y-8">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold">1</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Social Impact</h4>
                            <p class="text-gray-600 italic">We empower migrant farmers and provide them with stable, professional livelihoods.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold">2</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Sustainable Solutions</h4>
                            <p class="text-gray-600">We use only organic fertilizers and indigenous plant species that thrive in Indian climates.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
