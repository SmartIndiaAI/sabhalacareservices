@extends('components.layouts.app')

@section('title', 'Service Details')

@section('content')
<!-- Hero Section -->
<div class="bg-primary pt-32 pb-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1558904541-efa843a96f09?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-primary to-transparent opacity-80"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-block px-4 py-1 rounded-full bg-secondary text-white font-bold text-xs uppercase tracking-wider mb-6">
            Detailed Overview
        </span>
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">Professional Services</h1>
        <div class="w-24 h-1.5 bg-secondary mx-auto mb-8 rounded-full"></div>
        <p class="text-white/80 max-w-2xl mx-auto text-xl">
            We deliver exceptional landscaping and gardening services tailored to your exact needs.
        </p>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 -mt-16 relative z-20">
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-16 border border-gray-100">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 mb-6">Transforming Ordinary Spaces into Extraordinary Gardens</h2>
                <div class="w-16 h-1 bg-secondary mb-8"></div>
                
                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                    Our comprehensive approach to gardening ensures that every aspect of your outdoor or indoor space is meticulously planned, executed, and maintained. We combine horticultural expertise with creative design to build environments that thrive.
                </p>
                
                <ul class="space-y-6 mb-10">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center mt-1 mr-4">
                            <svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">Custom Landscape Design</h4>
                            <p class="text-gray-600 mt-1">Tailored layouts that maximize space, sunlight, and aesthetic appeal.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center mt-1 mr-4">
                            <svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">Expert Soil Analysis</h4>
                            <p class="text-gray-600 mt-1">We test and prepare the perfect soil composition for your specific plants.</p>
                        </div>
                    </li>
                </ul>
                
                <a href="{{ route('contact.index') }}" class="inline-block bg-primary hover:bg-primary-dark text-white font-bold py-4 px-10 rounded-full shadow-lg transition-transform transform hover:-translate-y-1">
                    Request a Consultation
                </a>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1592424001804-1f1911488bc6?q=80&w=600&auto=format&fit=crop" class="w-full h-64 object-cover rounded-2xl shadow-md" alt="Service feature 1">
                <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4ce11?q=80&w=600&auto=format&fit=crop" class="w-full h-80 object-cover rounded-2xl shadow-lg -mt-16" alt="Service feature 2">
            </div>
            
        </div>
    </div>
</div>

<!-- CTA -->
<div class="bg-gray-50 py-20 border-t border-gray-100">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6">Ready to start your project?</h2>
        <p class="text-xl text-gray-600 mb-10">Let's discuss how we can bring your vision to life with our expert team.</p>
        <div class="flex justify-center space-x-6">
            <a href="{{ route('contact.index') }}" class="bg-secondary hover:bg-yellow-600 text-white font-bold py-4 px-10 rounded-full shadow-lg transition-colors">
                Contact Us Now
            </a>
        </div>
    </div>
</div>
@endsection
