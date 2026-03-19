@extends('components.layouts.app')

@section('title', 'Home')

@section('meta_description', 'Professional landscaping and garden care services. Transform your outdoor space with Sabhala Care Services - expert garden setup, maintenance, and plant packages.')

@section('content')
<section class="relative bg-[#0F5B36] overflow-hidden">
    <!-- Faint leaf bg pattern -->
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1622384729111-b040b2f5d72f?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-10 mix-blend-overlay"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-24 lg:py-18 flex flex-col lg:flex-row items-center justify-between">
        
        <!-- Left Side Text -->
        <div class="w-full lg:w-1/2 mb-12 lg:mb-0">
            <span class="text-secondary font-bold tracking-[0.2em] uppercase text-xs mb-4 block">WELCOME TO SABHALA CARE SERVICES LANDSCAPING</span>
            <h1 class="text-5xl lg:text-7xl font-extrabold text-[#F5F2C8] leading-tight mb-6">
                Make Your Home <br>Like A Garden
            </h1>
            <p class="text-lg text-white/80 mb-10 max-w-md font-light leading-relaxed">
                We know your outdoor space is an investment, we handle everything from start to finish to ensure your peace of mind.
            </p>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('shop.index') }}" class="bg-secondary hover:bg-secondary-dark text-gray-900 font-bold py-3 px-8 rounded-full transition-colors text-sm">
                    Get Started →
                </a>
                <a href="{{ route('about') }}" class="bg-transparent border border-white hover:bg-secondary hover:text-gray-900 border-secondary text-secondary hover:border-transparent font-bold py-3 px-8 rounded-full transition-all duration-300 text-sm">
                    Read More
                </a>
            </div>
        </div>
        
        <!-- Right Side Images (Circular Layout) -->
        <div class="w-full lg:w-1/2 relative h-[400px] lg:h-[500px]">
            <!-- Top Circle -->
            <div class="absolute top-0 lg:top-10 left-[10%] lg:left-[20%] w-56 h-56 rounded-full border-[6px] border-secondary overflow-hidden shadow-2xl z-20">
                <img src="{{ asset('images/ai/hero_top.png') }}" class="w-full h-full object-cover" alt="Lush Garden Path">
            </div>
            <!-- Bottom Circle -->
            <div class="absolute bottom-0 right-[10%] lg:right-[15%] w-64 h-64 rounded-full border-[6px] border-white overflow-hidden shadow-2xl z-10">
                <img src="{{ asset('images/ai/hero_bottom.png') }}" class="w-full h-full object-cover" alt="Gardening Tools & Plants">
            </div>
            <!-- Small Leaves Decoration -->
            <img src="https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?q=80&w=200&auto=format&fit=crop" class="absolute top-1/2 left-1/4 w-12 h-12 rounded-full border-2 border-white object-cover opacity-80" alt="Vibrant Green Leaf" loading="lazy">
        </div>

    </div>
</section>

<!-- Stats Bar -->
<section class="bg-white py-12 relative z-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center text-center md:divide-x md:divide-secondary gap-y-8">
            <div class="w-full md:w-1/3">
                <h4 class="text-4xl font-extrabold text-primary mb-1">33+</h4>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Plant Creations</p>
            </div>
            <div class="w-full md:w-1/3 px-4">
                <h4 class="text-4xl font-extrabold text-primary mb-1">200+</h4>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Happy Customers</p>
            </div>
            <div class="w-full md:w-1/3">
                <h4 class="text-4xl font-extrabold text-primary mb-1">120+</h4>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Gardens Designed</p>
            </div>
        </div>
    </div>
</section>

<!-- About / Welcome Section -->
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Images Left (Overlapping Collage) -->
            <div class="relative h-[500px]">
                <div class="absolute top-0 left-0 w-64 h-80 rounded-2xl overflow-hidden shadow-2xl z-10 border-4 border-white">
                    <img src="{{ asset('images/ai/service_com.png') }}" class="w-full h-full object-cover" alt="Landscaping work">
                </div>
                <div class="absolute bottom-10 right-10 w-64 h-64 rounded-2xl border-[6px] border-primary overflow-hidden shadow-2xl z-20">
                    <img src="https://images.unsplash.com/photo-1589923188900-85dae523342b?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover" alt="Soil preparation">
                </div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-24 h-24 rounded-full border-4 border-secondary overflow-hidden shadow-xl z-30">
                    <img src="{{ asset('images/ai/hero_bottom.png') }}" class="w-full h-full object-cover" alt="Small plants" loading="lazy">
                </div>
                <!-- Mini text badge -->
                <div class="absolute bottom-0 left-0 bg-primary text-white py-2 px-6 rounded-lg shadow-lg z-30 border border-white/20">
                    <h5 class="text-xl font-bold mb-0 flex items-center gap-2">30+ <span class="text-xs font-normal">Years of Experience</span></h5>
                </div>
            </div>
            
            <!-- Text Right -->
            <div class="pl-0 lg:pl-10">
                <span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-3 block">URBAN MALI</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6 leading-none">Beautifying One Yard<br> At A Time</h2>
                <p class="text-gray-500 mb-6 text-sm font-medium leading-relaxed max-w-lg">
                    We bring the best-kept secrets for a greener, cleaner city space right to your door. We specialize in transforming spaces to create beautiful, sustainable environments around you.
                </p>
                <p class="text-gray-500 mb-8 text-sm font-medium leading-relaxed max-w-lg">
                    Some people don't just dream of a beautiful yard, they work for it. We are the creators building perfect green spaces that elevate your lifestyle, health, and peace of mind.
                </p>
                <a href="{{ route('about') }}" class="bg-secondary hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-full transition-colors inline-block text-sm">
                    Read More →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Previews -->
<section class="py-24 bg-white relative z-20 mt-12 lg:mt-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-3 block">SERVICES</span>
        <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Beauty Once Seen Is Never Lost</h2>
        <p class="text-gray-500 max-w-2xl mx-auto mb-16 text-sm font-medium">
            Our specialized services to keep your garden thriving and vibrant. We are always there to help you maintain your beautiful green space.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16 px-4">
            <!-- Box 1: Residential -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-shadow duration-300 text-left group border border-gray-100 h-full flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('images/ai/service_res.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Residential Garden Setup" loading="lazy">
                    <div class="absolute top-4 left-4 bg-secondary w-10 h-10 rounded-full flex items-center justify-center shadow-lg text-white font-black text-xl">
                        R
                    </div>
                </div>
                <div class="p-8 flex-grow">
                    <h3 class="text-xl font-extrabold text-[#0F5B36] mb-3">Residential Gardening</h3>
                    <p class="text-gray-500 mb-6 text-sm leading-relaxed">Turn your home into a lush sanctuary. We specialize in balcony, terrace, and backyard garden setups.</p>
                </div>
                <div class="px-8 pb-8 mt-auto">
                    <a href="{{ route('services.res-setup') }}" class="text-secondary font-bold hover:text-yellow-600 text-sm flex items-center gap-2">Learn More <span class="text-lg">→</span></a>
                </div>
            </div>
            <!-- Box 2: Commercial -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-shadow duration-300 text-left group border border-gray-100 h-full flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('images/ai/service_com.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Commercial Landscaping" loading="lazy">
                    <div class="absolute top-4 left-4 bg-secondary w-10 h-10 rounded-full flex items-center justify-center shadow-lg text-white font-black text-xl">
                        C
                    </div>
                </div>
                <div class="p-8 flex-grow">
                    <h3 class="text-xl font-extrabold text-[#0F5B36] mb-3">Enterprise Landscaping</h3>
                    <p class="text-gray-500 mb-6 text-sm leading-relaxed">Sustainable landscape architecture for corporate offices, retail hubs, and high-rise developments.</p>
                </div>
                <div class="px-8 pb-8 mt-auto">
                    <a href="{{ route('services.com-design') }}" class="text-secondary font-bold hover:text-yellow-600 text-sm flex items-center gap-2">Learn More <span class="text-lg">→</span></a>
                </div>
            </div>
            <!-- Box 3: Consultation -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-shadow duration-300 text-left group border border-gray-100 h-full flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('images/ai/service_consult.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Garden Consultation" loading="lazy">
                    <div class="absolute top-4 left-4 bg-secondary w-10 h-10 rounded-full flex items-center justify-center shadow-lg text-white font-black text-xl">
                        V
                    </div>
                </div>
                <div class="p-8 flex-grow">
                    <h3 class="text-xl font-extrabold text-[#0F5B36] mb-3">Virtual Consultation</h3>
                    <p class="text-gray-500 mb-6 text-sm leading-relaxed">Expert gardening advice anywhere. Book a 1-on-1 video call with our master horticulturists.</p>
                </div>
                <div class="px-8 pb-8 mt-auto">
                    <a href="{{ route('services.res-consultation') }}" class="text-secondary font-bold hover:text-yellow-600 text-sm flex items-center gap-2">Learn More <span class="text-lg">→</span></a>
                </div>
            </div>
        </div>
    </div>
</section>
</section>

<!-- Process Section -->
<section class="py-24 bg-[#F2F9F4]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-primary">
        <span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-3 block">OUR PROCESS</span>
        <h2 class="text-4xl md:text-5xl font-extrabold mb-6">We Handle Everything For You</h2>
        <p class="text-primary/70 max-w-2xl mx-auto text-sm font-medium">
            Our process is simple and transparent. We take care of everything from start to finish. We are always there to help you maintain your beautiful green space.
        </p>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="pl-0 lg:pl-8">
                <span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-3 block">WHY US</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-[#0F5B36] mb-6 leading-none">Why Choose Us?</h2>
                <p class="text-gray-500 mb-10 text-sm font-medium leading-relaxed max-w-lg">
                    We know that developing a landscape requires both a focus on aesthetics and a practical approach. We are the creators building perfect green spaces.
                </p>
                <div class="space-y-8">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="flex items-center justify-center h-8 w-8 rounded-full bg-secondary text-white font-bold text-xs shadow-md shadow-secondary/30">✔</div>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-sm font-extrabold text-[#0F5B36]">Built To Design</h4>
                            <p class="mt-1 text-xs text-gray-500 leading-relaxed font-medium">We work with you to understand your needs and create a landscaping plan that meets your unique aesthetic.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="flex items-center justify-center h-8 w-8 rounded-full bg-secondary text-white font-bold text-xs shadow-md shadow-secondary/30">✔</div>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-sm font-extrabold text-[#0F5B36]">Ongoing Lawn Care</h4>
                            <p class="mt-1 text-xs text-gray-500 leading-relaxed font-medium">Consistent maintenance services ensuring your garden stays beautiful throughout the year.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <div class="flex items-center justify-center h-8 w-8 rounded-full bg-secondary text-white font-bold text-xs shadow-md shadow-secondary/30">✔</div>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-sm font-extrabold text-[#0F5B36]">Landscaping & Hardscaping</h4>
                            <p class="mt-1 text-xs text-gray-500 leading-relaxed font-medium">We incorporate patios, walkways, and other hardscaping elements seamlessly.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="relative h-[600px] w-full mt-12 lg:mt-0">
                <!-- Top Right Main Image -->
                <div class="absolute right-0 top-0 w-[45%] h-[40%] rounded-2xl overflow-hidden shadow-2xl z-10 border-4 border-white">
                    <img src="{{ asset('images/ai/hero_top.png') }}" class="w-full h-full object-cover" alt="Landscape Design Sketch">
                </div>
                <!-- Middle Circle Overlap -->
                <div class="absolute right-[30%] top-[30%] w-48 h-48 rounded-full overflow-hidden shadow-2xl z-30 border-[6px] border-white">
                    <img src="{{ asset('images/ai/hero_bottom.png') }}" class="w-full h-full object-cover" alt="Lush Plant Detail">
                </div>
                <!-- Bottom Right Image -->
                <div class="absolute right-0 bottom-[10%] w-[35%] h-[35%] rounded-2xl overflow-hidden shadow-2xl z-20 border-4 border-secondary/30">
                    <img src="{{ asset('images/ai/service_res.png') }}" class="w-full h-full object-cover" alt="Modern Garden Setup">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-24 bg-[#0F5B36] text-white overflow-hidden relative">
    <!-- Subtle background pattern -->
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1622384729111-b040b2f5d72f?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-10 mix-blend-overlay"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-3 block">TRUSTED BY OUR CUSTOMERS</span>
        <h2 class="text-4xl md:text-5xl font-extrabold mb-16 text-white">What Our Clients Say</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            <div class="bg-white text-gray-900 px-8 py-10 rounded-2xl shadow-xl relative mt-4 md:mt-0 lg:mt-6">
                <div class="text-secondary text-sm mb-6 tracking-widest break-words flex gap-1">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <p class="mb-8 text-gray-500 font-medium text-sm leading-relaxed border-l-2 border-primary pl-4">"Absolutely transformed our backyard! The team was professional, prompt, and the result is stunning."</p>
                <div class="flex items-center">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-10 h-10 rounded-full mr-4 border-2 border-primary/20" alt="Client">
                    <div>
                        <h5 class="font-extrabold text-sm text-[#0F5B36]">Priya Ramesh</h5>
                        <p class="text-xs text-secondary font-bold">Bangalore</p>
                    </div>
                </div>
            </div>
            <div class="bg-white text-gray-900 px-8 py-10 rounded-2xl shadow-xl lg:-mt-4 relative">
                <div class="text-secondary text-sm mb-6 tracking-widest break-words flex gap-1">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <p class="mb-8 text-gray-500 font-medium text-sm leading-relaxed border-l-2 border-primary pl-4">"The plant packages are totally worth it! Healthy plants and they even potted them for me perfectly."</p>
                <div class="flex items-center">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-10 rounded-full mr-4 border-2 border-primary/20" alt="Client">
                    <div>
                        <h5 class="font-extrabold text-sm text-[#0F5B36]">Arjun Nair</h5>
                        <p class="text-xs text-secondary font-bold">New Delhi</p>
                    </div>
                </div>
            </div>
            <div class="bg-white text-gray-900 px-8 py-10 rounded-2xl shadow-xl relative mt-4 md:mt-0 lg:mt-6">
                <div class="text-secondary text-sm mb-6 tracking-widest break-words flex gap-1">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 fill-current text-gray-200" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <p class="mb-8 text-gray-500 font-medium text-sm leading-relaxed border-l-2 border-primary pl-4">"Great landscaping services. We hired them for our commercial space and it looks incredibly professional."</p>
                <div class="flex items-center">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" class="w-10 h-10 rounded-full mr-4 border-2 border-primary/20" alt="Client">
                    <div>
                        <h5 class="font-extrabold text-sm text-[#0F5B36]">Divya Menon</h5>
                        <p class="text-xs text-secondary font-bold">Mumbai</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-3 block">POPULAR PACKAGES</span>
        <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Featured Plant Packages</h2>
        <p class="text-gray-500 max-w-2xl mx-auto mb-16 text-sm font-medium">
            Explore our curated collection of plant packages designed to transform your space.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($products as $product)
            <!-- Product Card -->
            <div class="group relative bg-white rounded-lg overflow-hidden flex flex-col h-full shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <a href="{{ route('shop.show', $product->slug) }}" class="flex-grow">
                    <div class="overflow-hidden bg-gray-100 relative mb-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://images.unsplash.com/photo-1558904541-efa843a96f09?q=80&w=800&auto=format&fit=crop'">
                        @else
                            <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?q=80&w=800&auto=format&fit=crop" alt="Plant Package" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-gray-900 font-bold py-2 px-6 rounded-full shadow-lg">View Details</span>
                        </div>
                    </div>
                    <div class="px-6 pb-2">
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary transition-colors">{{ $product->name }}</h3>
                        <span class="text-sm text-gray-500 line-clamp-2 mt-2">{{ $product->description }}</span>
                    </div>
                </a>
                <div class="px-6 flex justify-between items-center mt-auto pb-6 border-t border-gray-100 pt-4">
                    <span class="text-lg font-extrabold text-primary">₹ {{ number_format($product->price, 2) }}</span>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" onsubmit="handleCartSubmit(event, this)">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="package" value="plants_only">
                        <button type="submit" name="action" value="add" class="bg-secondary hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-full shadow transition-colors flex items-center space-x-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <span>Add</span>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-3 py-20 text-center bg-white rounded-3xl border border-dashed border-gray-200">
                <p class="text-gray-400 font-bold uppercase tracking-widest">Products Coming Soon...</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            <a href="{{ route('shop.index') }}" class="inline-block bg-primary hover:bg-green-700 text-white font-bold py-4 px-10 rounded-full transition-colors text-sm shadow-lg">
                View All Products →
            </a>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="py-24 bg-white relative z-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-3 block text-primary">RECENT NEWS</span>
        <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6 uppercase tracking-tighter italic">Latest From <span class="text-secondary">Our Blog</span></h2>
        <p class="text-gray-500 max-w-2xl mx-auto mb-16 text-sm font-medium">
            Stay updated with our latest gardening tips, trends, and sustainable landscaping guides.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($blogs as $blog)
            <!-- Blog Post Card -->
            <div class="bg-white rounded-[2rem] overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_50px_rgb(0,0,0,0.1)] transition-all duration-500 text-left group border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                <div class="relative h-56 overflow-hidden">
                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $blog->title }}" onerror="this.src='{{ asset('images/ai/hero_top.png') }}'">
                    @else
                        <img src="{{ asset('images/ai/hero_top.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Blog Image Placeholder">
                    @endif
                    <div class="absolute top-4 left-4 bg-secondary text-white text-[10px] font-black px-3 py-1 rounded-full shadow-lg uppercase tracking-widest">
                        New Post
                    </div>
                </div>
                <div class="p-8 flex-grow flex flex-col">
                    <div class="text-[10px] text-primary/40 mb-3 flex items-center gap-2 font-black uppercase tracking-widest">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}
                    </div>
                    <h3 class="text-xl font-black text-primary mb-4 line-clamp-2 leading-tight uppercase tracking-tighter italic">{{ $blog->title }}</h3>
                    <div class="mt-auto">
                        <a href="{{ route('blog.show', $blog->slug) }}" class="text-secondary font-black hover:text-secondary-dark text-xs flex items-center gap-2 uppercase tracking-widest group/link">
                            Read Full Story 
                            <span class="transform group-hover/link:translate-x-2 transition-transform duration-300">→</span>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 py-20 text-center bg-gray-50 rounded-3xl border border-dashed border-gray-200">
                <p class="text-gray-400 font-bold uppercase tracking-widest">Insights Coming Soon...</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Footer CTA -->
<section class="bg-[#F6CA10] py-16 text-center lg:text-left">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row justify-between items-center gap-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold text-[#0F5B36]">Ready to Transform Your Garden?</h2>
            <p class="text-[#0F5B36] font-medium text-sm mt-1">We bring your vision to life with professional landscaping.</p>
        </div>
        <a href="{{ route('contact.index') }}" class="inline-block bg-[#0F5B36] hover:bg-[#0A3D24] text-white font-bold py-4 px-10 rounded-full transition-colors whitespace-nowrap text-sm shadow-xl">
            Get Free Quote →
        </a>
    </div>
</section>

@endsection
