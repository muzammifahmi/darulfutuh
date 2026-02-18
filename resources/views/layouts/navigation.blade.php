<header x-data="{ open: false }" id="mainHeader" class="fixed w-full z-40 top-0 start-0 bg-white border-b border-gray-100 transition-all duration-300 shadow-sm">
    <!-- Top Navbar - Logo & Brand -->
    <nav id="topNavbar" class="bg-white border-b border-gray-100 transition-all duration-300">
        <div class="flex flex-wrap justify-between items-center mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-2">
            <!-- Logo Section -->
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 rtl:space-x-reverse transition-all duration-300" id="navbarBrand">
                <img src="{{ asset('photos/Darul Futuh.svg') }}" class="h-20 transition-all duration-300" id="navbarLogo" alt="Logo" />
                <span class="self-center text-xl font-bold text-gray-900 whitespace-nowrap tracking-tight transition-all duration-300 hidden md:block" id="navbarTitle">Pondok Pesantren Darul Futuh</span>
            </a>

            <!-- Mobile Hamburger -->
            <div class="-mr-2 flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Desktop User Dropdown -->
            <div class="hidden md:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition duration-150 ease-in-out">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </nav>

    <!-- Bottom Navbar (Links) - Desktop Only -->
    <nav id="bottomNavbar" class="bg-gray-50 border-y border-gray-200 transition-all duration-300 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center h-12">
                <div class="flex space-x-4">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-700 hover:text-blue-600 transition-colors">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.*')" class="text-gray-700 hover:text-blue-600 transition-colors">
                        {{ __('Artikel') }}
                    </x-nav-link>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu (Overlay) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-white border-t border-gray-100 overflow-y-auto max-h-[80vh]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.*')">
                {{ __('Artikel Saya') }}
            </x-responsive-nav-link>
        </div>
        <div class="pt-4 pb-1 border-t border-gray-200 bg-gray-50">
            <div class="px-4 py-2">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</header>
<!-- Script for Navbar Shrinking Effect -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.getElementById('mainHeader');
        // We look for mainContent by ID; make sure your main layout has this ID on the main wrapper
        const mainContent = document.getElementById('mainContent') || document.querySelector('main'); 
        const navbarLogo = document.getElementById('navbarLogo');
        const navbarTitle = document.getElementById('navbarTitle');
        const topNavbar = document.getElementById('topNavbar');
        const navbarBrand = document.getElementById('navbarBrand');

        let lastScrollTop = 0;
        const scrollThreshold = 50;

        function handleScroll() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > scrollThreshold) {
                // Shrunk State
                if(navbarLogo) navbarLogo.style.height = '48px';
                if(navbarTitle) {
                    navbarTitle.style.fontSize = '1.25rem';
                    navbarTitle.style.lineHeight = '1.75rem';
                }
                if(navbarBrand) {
                    navbarBrand.style.paddingTop = '0.25rem';
                    navbarBrand.style.paddingBottom = '0.25rem';
                }
            } else {
                // Normal State
                if(navbarLogo) navbarLogo.style.height = '80px'; // Revert to h-20 (5rem = 80px)
                if(navbarTitle) {
                    navbarTitle.style.fontSize = '1.25rem'; // Keep consistent or change back to 1.5rem if needed
                    navbarTitle.style.lineHeight = '1.75rem';
                }
                if(navbarBrand) {
                    navbarBrand.style.paddingTop = '';
                    navbarBrand.style.paddingBottom = '';
                }
            }
            lastScrollTop = scrollTop;
        }

        // Set initial padding if mainContent exists
        function setInitialPadding() {
            if(header && mainContent) {
                 const headerHeight = header.offsetHeight;
                 // Avoid double padding if class already adds it
                 // mainContent.style.paddingTop = headerHeight + 'px'; 
            }
        }

        window.addEventListener('scroll', handleScroll);
        // window.addEventListener('resize', setInitialPadding);
        // setTimeout(setInitialPadding, 100);
        handleScroll();
    });
</script>
