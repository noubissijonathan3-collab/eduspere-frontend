<nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">E</span>
                    </div>
                    <span class="text-xl font-bold text-gray-900">EduSphere</span>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('home') ? 'text-blue-600' : '' }}">Home</a>
                <a href="{{ route('features') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('features') ? 'text-blue-600' : '' }}">Features</a>
                <a href="{{ route('about') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('about') ? 'text-blue-600' : '' }}">About</a>
                <a href="{{ route('contact') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('contact') ? 'text-blue-600' : '' }}">Contact</a>
                <a href="{{ route('faq') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('faq') ? 'text-blue-600' : '' }}">FAQ</a>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Sign In</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-blue-700 transition">Register School</a>
            </div>

            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-600 hover:text-blue-600 font-medium rounded-lg hover:bg-gray-50">Home</a>
            <a href="{{ route('features') }}" class="block px-3 py-2 text-gray-600 hover:text-blue-600 font-medium rounded-lg hover:bg-gray-50">Features</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-600 hover:text-blue-600 font-medium rounded-lg hover:bg-gray-50">About</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-600 hover:text-blue-600 font-medium rounded-lg hover:bg-gray-50">Contact</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 text-gray-600 hover:text-blue-600 font-medium rounded-lg hover:bg-gray-50">FAQ</a>
            <hr class="my-2">
            <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-600 hover:text-blue-600 font-medium rounded-lg hover:bg-gray-50">Sign In</a>
            <a href="{{ route('register') }}" class="block px-3 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 text-center">Register School</a>
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        var menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
