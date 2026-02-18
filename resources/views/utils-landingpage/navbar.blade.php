<header id="mainHeader" class="fixed w-full z-30 top-0 start-0 transition-all duration-300">
    <!-- Top Navbar - Akan mengecil saat scroll -->
    <nav id="topNavbar" class="bg-white border-b border-gray-100 transition-all duration-300">
        <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl px-4 transition-all duration-300">
            <a href="#" class="flex items-center space-x-2 md:space-x-4 rtl:space-x-reverse transition-all duration-300" id="navbarBrand">
                <img src="{{ asset('photos/Darul Futuh.svg') }}" class="h-16 md:h-32 transition-all duration-300" id="navbarLogo" alt="Flowbite Logo" />
                <span class="self-center text-sm md:text-2xl text-gray-900 font-semibold whitespace-nowrap tracking-tight transition-all duration-300 line-clamp-1" id="navbarTitle">
                    Pondok Pesantren Darul Futuh
                </span>
            </a>
            
            <!-- Mobile Menu Button (Hamburger) -->
            <button id="mobileMenuButton" type="button" class="md:hidden inline-flex items-center p-2 ml-1 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                <span class="sr-only">Buka menu</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </nav>
    
    <!-- Bottom Navbar - Desktop Version (hidden on mobile) -->
    <nav id="bottomNavbar" class="hidden md:block bg-gray-50 border-y border-gray-200 transition-all duration-300">
        <div class="max-w-screen-xl px-4 mx-auto">
            <div class="flex items-center">
                <ul class="flex flex-row font-medium space-x-1 text-sm">
                    <li>
                        <a href="/" class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-gray-100" aria-current="page">Beranda</a>
                    </li>
                    <li class="relative group">
                        <button class="flex items-center px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-gray-100">
                            Profil
                            <svg class="w-4 h-4 ml-1 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 top-full bg-white border border-gray-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200" style="width: max-content;">
                            <div class="grid grid-cols-2 gap-0 divide-x divide-gray-100">
                                <!-- Column 1 - Tentang Kami -->
                                <div class="p-6 w-[220px]">
                                    <h3 class="font-semibold text-gray-900 text-sm mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Profil Pesantren
                                    </h3>
                                    <ul class="space-y-1.5">
                                        <li>
                                            <a href="{{ route('sejarah') }}" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Sejarah
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('visimisi') }}" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Visi & Misi
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('struktur') }}" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Struktur Organisasi
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('pengasuhguru') }}" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Pengasuh & Guru
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Column 2 - Profil Lengkap -->
                                <div class="p-6 w-[280px]">
                                    <h3 class="font-semibold text-gray-900 text-sm mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Profil Lengkap
                                    </h3>
                                    <div class="mt-3 grid grid-cols-2 gap-2">
                                        <a href="#" class="text-xs text-gray-500 hover:text-blue-600 bg-gray-50 hover:bg-blue-50 px-3 py-1.5 text-center transition-colors">
                                            Kalender Akademik
                                        </a>
                                        <a href="#" class="text-xs text-gray-500 hover:text-blue-600 bg-gray-50 hover:bg-blue-50 px-3 py-1.5 text-center transition-colors">
                                            Brosur PPDB
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="relative group">
                        <button class="flex items-center px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-gray-100">
                            Program Pendidikan
                            <svg class="w-4 h-4 ml-1 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 top-full bg-white border border-gray-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200" style="width: max-content;">
                            <div class="grid grid-cols-2 gap-0 divide-x divide-gray-100">
                                <!-- Column 1 - Formal -->
                                <div class="p-6 w-[220px]">
                                    <h3 class="font-semibold text-gray-900 text-sm mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                        </svg>
                                        Pendidikan Formal
                                    </h3>
                                    <ul class="space-y-1.5">
                                        <li>
                                            <a href="#" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                SMP Darul Futuh
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                SMA Darul Futuh
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Institut Agama Islam Darul Futuh
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Column 2 - Non Formal -->
                                <div class="p-6 w-[220px]">
                                    <h3 class="font-semibold text-gray-900 text-sm mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                        </svg>
                                        Pendidikan Non Formal
                                    </h3>
                                    <ul class="space-y-1.5">
                                        <li>
                                            <a href="#" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Reguler
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Non Reguler
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Ekstrakurikuler
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="relative group">
                        <button class="flex items-center px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-gray-100">
                            Media
                            <svg class="w-4 h-4 ml-1 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 top-full bg-white border border-gray-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200" style="width: max-content;">
                            <div class="grid grid-cols-1 gap-0 divide-x divide-gray-100">
                                <!-- Column 1 -->
                                <div class="p-6 w-[220px]">
                                    <h3 class="font-semibold text-gray-900 text-sm mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                        </svg>
                                        Media Pesantren
                                    </h3>
                                    <ul class="space-y-1.5">
                                        <li>
                                            <a href="{{ route('artikel') }}" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Berita & Artikel
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="text-gray-600 hover:text-blue-600 text-sm block py-1 px-1 -mx-1 hover:bg-blue-50 transition-colors">
                                                Karya Santri
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-gray-100">Informasi Pendaftaran</a>
                    </li>
                    <li>
                        <a href="#" class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-gray-100">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu (Slide-over panel) -->
    <div id="mobileMenu" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 hidden transition-opacity duration-300">
        <div class="fixed right-0 top-0 h-full w-64 md:w-80 bg-white shadow-xl transform translate-x-full transition-transform duration-300 ease-in-out">
            <div class="flex flex-col h-full">
                <!-- Mobile Menu Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                    <span class="font-semibold text-gray-900">Menu</span>
                    <button id="closeMobileMenu" class="p-1 rounded-lg hover:bg-gray-100">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <!-- Mobile Menu Content (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-4">
                    <ul class="space-y-2">
                        <!-- Beranda -->
                        <li>
                            <a href="/" class="block py-2 px-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                Beranda
                            </a>
                        </li>
                        
                        <!-- Profil dengan submenu -->
                        <li x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full py-2 px-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                <span>Profil</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-collapse class="mt-1 ml-4 space-y-1">
                                <a href="{{ route('sejarah') }}" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Sejarah
                                </a>
                                <a href="{{ route('visimisi') }}" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Visi & Misi
                                </a>
                                <a href="{{ route('struktur') }}" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Struktur Organisasi
                                </a>
                                <a href="{{ route('pengasuhguru') }}" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Pengasuh & Guru
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Kalender Akademik
                                </a>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Brosur PPDB
                                </a>
                            </div>
                        </li>
                        
                        <!-- Program Pendidikan dengan submenu -->
                        <li x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full py-2 px-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                <span>Program Pendidikan</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-collapse class="mt-1 ml-4 space-y-1">
                                <div class="py-1 px-2 text-xs font-semibold text-gray-500 uppercase">Formal</div>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    SMP Darul Futuh
                                </a>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    SMA Darul Futuh
                                </a>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Institut Agama Islam
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <div class="py-1 px-2 text-xs font-semibold text-gray-500 uppercase">Non Formal</div>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Reguler
                                </a>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Non Reguler
                                </a>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Ekstrakurikuler
                                </a>
                            </div>
                        </li>
                        
                        <!-- Media dengan submenu -->
                        <li x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center justify-between w-full py-2 px-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                <span>Media</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-collapse class="mt-1 ml-4 space-y-1">
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Berita & Artikel
                                </a>
                                <a href="#" class="block py-1.5 px-3 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    Karya Santri
                                </a>
                            </div>
                        </li>
                        
                        <!-- Single menu items -->
                        <li>
                            <a href="#" class="block py-2 px-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                Informasi Pendaftaran
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block py-2 px-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                Kontak
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Mobile Menu Footer -->
                <div class="p-4 border-t border-gray-200">
                    <p class="text-xs text-gray-500 text-center">© 2024 Pondok Pesantren Darul Futuh</p>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    // Shrink navbar on scroll (tetap sama seperti sebelumnya)
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.getElementById('mainHeader');
        const mainContent = document.getElementById('mainContent');
        const navbarLogo = document.getElementById('navbarLogo');
        const navbarTitle = document.getElementById('navbarTitle');
        const navbarBrand = document.getElementById('navbarBrand');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const closeMobileMenu = document.getElementById('closeMobileMenu');
        const mobileMenuPanel = mobileMenu?.querySelector('.fixed.right-0');

        // Mobile Menu Toggle
        if (mobileMenuButton && mobileMenu && mobileMenuPanel) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.remove('hidden');
                setTimeout(() => {
                    mobileMenu.classList.remove('bg-opacity-0');
                    mobileMenu.classList.add('bg-opacity-50');
                    mobileMenuPanel.classList.remove('translate-x-full');
                    mobileMenuPanel.classList.add('translate-x-0');
                }, 10);
                document.body.style.overflow = 'hidden';
            });

            function closeMenu() {
                mobileMenuPanel.classList.remove('translate-x-0');
                mobileMenuPanel.classList.add('translate-x-full');
                mobileMenu.classList.remove('bg-opacity-50');
                mobileMenu.classList.add('bg-opacity-0');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300);
                document.body.style.overflow = '';
            }

            closeMobileMenu?.addEventListener('click', closeMenu);
            mobileMenu.addEventListener('click', function(e) {
                if (e.target === mobileMenu) {
                    closeMenu();
                }
            });
        }

        function handleScroll() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const scrollThreshold = 50;

            if (scrollTop > scrollThreshold) {
                // State mengecil
                if (header) header.classList.add('shrink');
                if (mainContent) mainContent.classList.add('pt-shrink');

                if (navbarLogo) navbarLogo.style.height = window.innerWidth < 768 ? '32px' : '48px';
                if (navbarTitle) {
                    navbarTitle.style.fontSize = window.innerWidth < 768 ? '0.875rem' : '1.25rem';
                    navbarTitle.style.lineHeight = window.innerWidth < 768 ? '1.25rem' : '1.75rem';
                }
                if (navbarBrand) {
                    navbarBrand.style.paddingTop = '0.25rem';
                    navbarBrand.style.paddingBottom = '0.25rem';
                }

            } else {
                // State normal
                if (header) header.classList.remove('shrink');
                if (mainContent) mainContent.classList.remove('pt-shrink');

                if (navbarLogo) navbarLogo.style.height = window.innerWidth < 768 ? '64px' : '128px';
                if (navbarTitle) {
                    navbarTitle.style.fontSize = window.innerWidth < 768 ? '1rem' : '1.5rem';
                    navbarTitle.style.lineHeight = window.innerWidth < 768 ? '1.5rem' : '2rem';
                }
                if (navbarBrand) {
                    navbarBrand.style.paddingTop = '';
                    navbarBrand.style.paddingBottom = '';
                }
            }
        }

        // Initial padding main content
        function setInitialPadding() {
            if (header && mainContent) {
                const headerHeight = header.offsetHeight;
                mainContent.style.paddingTop = headerHeight + 'px';
            }
        }

        window.addEventListener('scroll', handleScroll);
        window.addEventListener('resize', function() {
            setInitialPadding();
            handleScroll(); // Untuk menyesuaikan ukuran saat resize
        });

        setTimeout(setInitialPadding, 100);
        handleScroll();
    });
</script>

<!-- Alpine.js untuk dropdown mobile (jika belum ada) -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>