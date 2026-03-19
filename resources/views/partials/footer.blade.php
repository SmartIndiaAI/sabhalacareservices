<footer class="bg-[#0F5B36] text-white pt-16 pb-8 border-t-[8px] border-primary-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Brand & Info -->
            <div>
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex items-center">
                    <img src="{{ asset('logo_scs.jpeg') }}" alt="SCS Logo" class="h-16 w-auto object-contain">
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Curating the best-kept green spaces. Driven by our belief that sustainability and affordability go hand in hand.
                </p>
                <div class="flex space-x-4">
                    <a href="{{ \App\Models\SiteSetting::get('facebook_url', '#') }}" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary transition-colors">F</a>
                    <a href="{{ \App\Models\SiteSetting::get('twitter_url', '#') }}" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary transition-colors">X</a>
                    <a href="{{ \App\Models\SiteSetting::get('instagram_url', '#') }}" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary transition-colors">I</a>
                    <a href="{{ \App\Models\SiteSetting::get('youtube_url', '#') }}" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary transition-colors">Y</a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h3 class="text-lg font-bold mb-6">Company</h3>
                <ul class="space-y-4">
                    <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-primary transition-colors">About Us</a></li>
                    <li><a href="{{ route('about') }}#blog" class="text-gray-400 hover:text-primary transition-colors">Blog</a></li>
                    <li><a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-primary transition-colors">My Profile</a></li>
                    <li><a href="{{ route('contact.index') }}" class="text-gray-400 hover:text-primary transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h3 class="text-lg font-bold mb-6">Services</h3>
                <ul class="space-y-4">
                    <li><a href="{{ route('services.res-setup') }}" class="text-gray-400 hover:text-primary transition-colors">Garden Design</a></li>
                    <li><a href="{{ route('services.res-setup') }}" class="text-gray-400 hover:text-primary transition-colors">Lawn Care</a></li>
                    <li><a href="{{ route('shop.index') }}" class="text-gray-400 hover:text-primary transition-colors">Plant Packages</a></li>
                    <li><a href="{{ route('services.com-design') }}" class="text-gray-400 hover:text-primary transition-colors">Enterprise Landscape</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-lg font-bold mb-6">Contact Us</h3>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <span class="text-primary mr-3">📍</span>
                        <span class="text-gray-400">{{ \App\Models\SiteSetting::get('office_address', '1504, 23rd Cross, 10th Main Road, Sahakar Nagar, Bangalore 560092') }}</span>
                    </li>
                    <li class="flex items-center">
                        <span class="text-primary mr-3">📞</span>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::get('contact_phone', '8880482000')) }}" class="text-gray-400 hover:text-primary transition-colors">{{ \App\Models\SiteSetting::get('contact_phone', '+91 88804 82000') }}</a>
                    </li>
                    <li class="flex items-center">
                        <span class="text-primary mr-3">✉️</span>
                        <a href="mailto:{{ \App\Models\SiteSetting::get('contact_email', 'support@sabhalacareservices.com') }}" class="text-gray-400 hover:text-primary transition-colors">{{ \App\Models\SiteSetting::get('contact_email', 'support@sabhalacareservices.com') }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-500 text-sm mb-4 md:mb-0">
                &copy; {{ date('Y') }} Sabhala Care Services. All rights reserved.
            </p>
            <div class="flex space-x-6 text-sm text-gray-500">
                <a href="#" class="hover:text-primary transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-primary transition-colors">Privacy Policy</a>
            </div>
        </div>
    </div>
</footer>
