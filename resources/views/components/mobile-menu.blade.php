@props(['open' => false])

<div x-data="{ open: @entangle('open').live }" class="md:hidden">
    <!-- Mobile menu button -->
    <div class="flex items-center justify-between px-4 py-2 border-b border-gray-200">
        <div class="flex items-center">
            <img src="{{ asset('logo_scs.jpeg') }}" alt="SCS Logo" class="h-10 w-auto object-contain">
        </div>
        <button @click="open = !open" type="button" class="text-gray-500 hover:text-gray-700 focus:outline-none focus:text-gray-700">
            <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Mobile menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" class="bg-white border-b border-gray-200">
        <div class="px-4 py-4 space-y-4">
            <!-- Navigation Links -->
            <a href="{{ url('/') }}" class="block text-base font-medium {{ request()->is('/') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Home</a>
            <a href="{{ route('about') }}" class="block text-base font-medium {{ request()->routeIs('about') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">About</a>

            <!-- Residential Services -->
            <div>
                <div class="text-base font-medium text-gray-600 mb-2">Residential</div>
                <div class="pl-4 space-y-2">
                    <a href="{{ route('services.res-setup') }}" class="block text-sm text-gray-500 hover:text-primary transition-colors">Garden Setup</a>
                    <a href="{{ route('services.res-maintenance') }}" class="block text-sm text-gray-500 hover:text-primary transition-colors">Home Maintenance</a>
                    <a href="{{ route('services.res-consultation') }}" class="block text-sm text-gray-500 hover:text-primary transition-colors">Virtual Consultation</a>
                </div>
            </div>

            <!-- Commercial Services -->
            <div>
                <div class="text-base font-medium text-gray-600 mb-2">Commercial</div>
                <div class="pl-4 space-y-2">
                    <a href="{{ route('services.com-design') }}" class="block text-sm text-gray-500 hover:text-primary transition-colors">Landscape Design</a>
                    <a href="{{ route('services.com-maintenance') }}" class="block text-sm text-gray-500 hover:text-primary transition-colors">Landscape Maintenance</a>
                </div>
            </div>

            <a href="{{ route('shop.index') }}" class="block text-base font-medium {{ request()->routeIs('shop.*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Plant Packages</a>
            <a href="{{ route('blog') }}" class="block text-base font-medium {{ request()->routeIs('blog*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Blog</a>

            <!-- Auth Links -->
            @auth
                <div class="border-t border-gray-200 pt-4 space-y-2">
                    <a href="{{ route('dashboard') }}" class="block text-base font-medium text-gray-600 hover:text-primary transition-colors">My Profile & Orders</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left text-base font-medium text-gray-600 hover:text-primary transition-colors">Log Out</button>
                    </form>
                </div>
            @else
                <div class="border-t border-gray-200 pt-4 space-y-2">
                    <a href="{{ route('login') }}" class="block text-base font-medium text-gray-600 hover:text-primary transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="block text-base font-medium text-gray-600 hover:text-primary transition-colors">Register</a>
                </div>
            @endauth

            <!-- Contact -->
            <div class="border-t border-gray-200 pt-4">
                <a href="{{ route('contact.index') }}" class="inline-block bg-secondary hover:bg-secondary-dark text-white font-bold py-3 px-6 rounded-full transition-colors text-sm">
                    CONTACT US
                </a>
            </div>
        </div>
    </div>
</div>