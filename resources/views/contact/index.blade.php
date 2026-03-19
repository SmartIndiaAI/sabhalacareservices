@extends('components.layouts.app')

@section('title', 'Contact Us')

@section('meta_description', 'Contact Sabhala Care Services for professional landscaping services. Get a free quote for garden setup, maintenance, and plant packages.')

@section('content')
<div class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1589923188900-85dae523342b?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Get in Touch</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-lg">
            We'd love to hear from you. Have questions about our services or want to get a quote? Send us a message!
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
        
        <!-- Contact Info -->
        <div>
            <span class="text-yellow-500 font-bold uppercase tracking-wider text-sm mb-3 block">Contact Us</span>
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Reach Out Today</h2>
            
            <div class="space-y-8 mb-12">
                <div class="flex items-start">
                    <div class="bg-yellow-100 p-4 rounded-full text-yellow-600 mr-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Our Location</h4>
                        <p class="text-gray-600">{{ \App\Models\SiteSetting::get('office_address', '1504, 23rd Cross, 10th Main Road, Sahakar Nagar, Bangalore 560092') }}</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="bg-yellow-100 p-4 rounded-full text-yellow-600 mr-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Email Address</h4>
                        <a href="mailto:{{ \App\Models\SiteSetting::get('contact_email', 'support@sabhalacareservices.com') }}" class="text-gray-600 hover:text-primary transition-colors">{{ \App\Models\SiteSetting::get('contact_email', 'support@sabhalacareservices.com') }}</a>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="bg-yellow-100 p-4 rounded-full text-yellow-600 mr-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Phone Number</h4>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::get('contact_phone', '8880482000')) }}" class="text-gray-600 hover:text-primary transition-colors">{{ \App\Models\SiteSetting::get('contact_phone', '+91 88804 82000') }}</a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 rounded-xl overflow-hidden shadow-lg h-64 relative bg-gray-200">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1m2!1s0x3bae176aa119fccf%3A0x6a0c5c363dc86968!2sSahakar%20Nagar%2C%20Bengaluru%2C%20Karnataka%20560092!5e0!3m2!1sen!2sin!4v1683838383838!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-white p-10 rounded-2xl shadow-xl border border-gray-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-8">Send a Message</h3>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" name="phone" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-2">How can we help you?</label>
                    <textarea name="message" rows="5" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl shadow-lg transition-colors">
                    Send Message
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
