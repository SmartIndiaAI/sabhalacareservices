<header class="bg-white sticky top-0 z-40 shadow-sm" x-data="{ mobileMenuOpen: false }">
    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="md:hidden fixed inset-0 z-50 bg-black bg-opacity-50" style="display: none;">
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform -translate-x-full" x-transition:enter-end="transform translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="transform translate-x-0" x-transition:leave-end="transform -translate-x-full" class="fixed inset-y-0 left-0 w-80 max-w-sm bg-white shadow-xl overflow-y-auto">
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <img src="{{ asset('logo_scs.jpeg') }}" alt="SCS Logo" class="h-10 w-auto object-contain">
                <button @click="mobileMenuOpen = false" class="text-gray-500 hover:text-gray-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-4 space-y-4">
                <!-- Navigation Links -->
                <a href="{{ url('/') }}" @click="mobileMenuOpen = false" class="block text-lg font-medium {{ request()->is('/') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Home</a>
                <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="block text-lg font-medium {{ request()->routeIs('about') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">About</a>

                <!-- Residential Services -->
                <div>
                    <div class="text-lg font-medium text-gray-600 mb-2">Residential Packages</div>
                    <div class="pl-4 space-y-2">
                        <a href="{{ route('services.res-setup') }}" @click="mobileMenuOpen = false" class="block text-base text-gray-500 hover:text-primary transition-colors">Garden Setup</a>
                        <a href="{{ route('services.res-maintenance') }}" @click="mobileMenuOpen = false" class="block text-base text-gray-500 hover:text-primary transition-colors">Home Maintenance</a>
                        <a href="{{ route('services.res-consultation') }}" @click="mobileMenuOpen = false" class="block text-base text-gray-500 hover:text-primary transition-colors">Virtual Consultation</a>
                    </div>
                </div>

                <!-- Commercial Services -->
                <div>
                    <div class="text-lg font-medium text-gray-600 mb-2">Commercial Packages</div>
                    <div class="pl-4 space-y-2">
                        <a href="{{ route('services.com-design') }}" @click="mobileMenuOpen = false" class="block text-base text-gray-500 hover:text-primary transition-colors">Landscape Design</a>
                        <a href="{{ route('services.com-maintenance') }}" @click="mobileMenuOpen = false" class="block text-base text-gray-500 hover:text-primary transition-colors">Landscape Maintenance</a>
                    </div>
                </div>

                <a href="{{ route('shop.index') }}" @click="mobileMenuOpen = false" class="block text-lg font-medium {{ request()->routeIs('shop.*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Plant Packages</a>
                <a href="{{ route('blog') }}" @click="mobileMenuOpen = false" class="block text-lg font-medium {{ request()->routeIs('blog*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Blog</a>

                <!-- Auth Links -->
                @auth
                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <a href="{{ route('dashboard') }}" @click="mobileMenuOpen = false" class="block text-lg font-medium text-gray-600 hover:text-primary transition-colors">My Profile & Orders</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" @click="mobileMenuOpen = false" class="block w-full text-left text-lg font-medium text-gray-600 hover:text-primary transition-colors">Log Out</button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="block text-lg font-medium text-gray-600 hover:text-primary transition-colors">Login</a>
                        <a href="{{ route('register') }}" @click="mobileMenuOpen = false" class="block text-lg font-medium text-gray-600 hover:text-primary transition-colors">Register</a>
                    </div>
                @endauth

                <!-- Contact -->
                <div class="border-t border-gray-200 pt-4">
                    <a href="{{ route('contact.index') }}" @click="mobileMenuOpen = false" class="inline-block bg-secondary hover:bg-secondary-dark text-white font-bold py-3 px-6 rounded-full transition-colors text-base">
                        CONTACT US
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="max-w-9xl mx-auto">
        <div class="flex justify-between items-center py-4 px-4 sm:px-6 lg:px-8">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ url('/') }}" class="flex items-center">
                    <img src="{{ asset('logo_scs.jpeg') }}" alt="SCS Logo" class="h-16 w-auto object-contain">
                </a>
            </div>

            <!-- Nav Links -->
            <nav class="hidden md:flex space-x-10">
                <a href="{{ url('/') }}" class="text-sm font-semibold {{ request()->is('/') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} uppercase tracking-wide transition-colors">Home</a>
                <a href="{{ route('about') }}" class="text-sm font-semibold {{ request()->routeIs('about') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} uppercase tracking-wide transition-colors">About</a>
                
                <!-- Residential Dropdown -->
                <div class="relative group">
                    <a href="#" class="text-sm font-semibold text-gray-600 hover:text-primary uppercase tracking-wide transition-colors flex items-center">
                        Residential Packages
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    <div class="absolute left-0 w-64 mt-0 py-3 bg-white rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-100 transform translate-y-2 group-hover:translate-y-4">
                        <a href="{{ route('services.res-setup') }}" class="block px-6 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary font-bold uppercase tracking-tighter">Garden Setup</a>
                        <a href="{{ route('services.res-maintenance') }}" class="block px-6 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary font-bold uppercase tracking-tighter">Home Maintenance</a>
                        <a href="{{ route('services.res-consultation') }}" class="block px-6 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary font-bold uppercase tracking-tighter">Virtual Consultation</a>
                    </div>
                </div>

                <!-- Commercial Dropdown -->
                <div class="relative group">
                    <a href="#" class="text-sm font-semibold text-gray-600 hover:text-primary uppercase tracking-wide transition-colors flex items-center">
                        Commercial Packages
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    <div class="absolute left-0 w-64 mt-0 py-3 bg-white rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-100 transform translate-y-2 group-hover:translate-y-4">
                        <a href="{{ route('services.com-design') }}" class="block px-6 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary font-bold uppercase tracking-tighter">Landscape Design</a>
                        <a href="{{ route('services.com-maintenance') }}" class="block px-6 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary font-bold uppercase tracking-tighter">Landscape Maintenance</a>
                    </div>
                </div>

                <a href="{{ route('shop.index') }}" class="text-sm font-semibold {{ request()->routeIs('shop.*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} uppercase tracking-wide transition-colors">Plant Packages</a>
                <a href="{{ route('blog') }}" class="text-sm font-semibold {{ request()->routeIs('blog*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} uppercase tracking-wide transition-colors">Blog</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center space-x-5">                
                @auth
                    <!-- Logged in User Menu -->
                    <div class="relative group">
                        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </a>
                        <div class="absolute right-0 w-48 mt-2 py-2 bg-white rounded-md shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-100">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Profile & Orders</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Log Out</button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Login / Register -->
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-xs font-bold text-gray-600 hover:text-primary uppercase tracking-wider transition-colors">Login</a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('register') }}" class="text-xs font-bold text-gray-600 hover:text-primary uppercase tracking-wider transition-colors">Register</a>
                    </div>
                @endauth
                <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-primary transition-colors relative" id="cart-link">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    @php $cartCount = session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0; @endphp
                    <span id="cart-badge" class="absolute -top-2 -right-2 bg-secondary text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full {{ $cartCount > 0 ? '' : 'hidden' }}">{{ $cartCount }}</span>
                </a>
                
                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = true" class="md:hidden text-gray-500 hover:text-gray-700 focus:outline-none focus:text-gray-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <a href="{{ route('contact.index') }}" class="hidden lg:inline-block bg-secondary hover:bg-secondary-dark text-white font-bold py-2 px-6 rounded-full transition-colors text-xs tracking-wider">
                    CONTACT US
                </a>
            </div>
        </div>
    </div>
</header>
