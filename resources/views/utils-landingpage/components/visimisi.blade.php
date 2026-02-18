<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Visi Misi - {{ config('app.name', 'Pondok Pesantren Darul Futuh') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    @include('utils-landingpage/navbar')

    <!-- Main Content - Dengan padding top yang dinamis -->
    <main id="mainContent" class="relative z-10 bg-gray-50 min-h-screen transition-all duration-300 pt-[152px]">

        <!-- HERO SECTION: SEJARAH -->
        <div class="relative w-full bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('photos/masjid.jpg') }}')">
            <!-- Overlay gelap full width -->
            <div class="absolute inset-0 bg-black/70"></div>

            <!-- Content Container -->
            <div class="relative z-10 w-full">
                <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16 md:py-20 lg:py-24 text-center">
                    <!-- Breadcrumb (simple) -->
                    <div class="text-sm text-white/70 mb-3">
                        <a href="/" class="hover:text-white transition">Beranda</a> <span class="mx-2">/</span> <span class="text-white">Visi Misi</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Visi Misi<span class="text-yellow-300"> Darul Futuh</span></h1>
                    <p class="text-white/90 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
Mencetak generasi beriman, berilmu, dan berakhlak mulia bukanlah tugas yang mudah. Tapi di Pondok Pesantren Darul Futuh, kami menjadikannya sebagai tujuan hidup. Selamat datang di perjalanan kami.                    </p>
                </div>
            </div>
        </div>
        <!-- SECTION: VISI MISI & PRINSIP -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Visi -->
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-xl border border-blue-100 shadow-sm">
                    <div class="w-14 h-14 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Visi</h3>
                    <p class="text-gray-700 leading-relaxed">
                        "Terwujudnya pusat pendidikan Islam yang unggul, moderat, dan berdaya saing global dalam mencetak generasi yang <span class="font-semibold">muttafaqqih fiddin</span> (memahami agama secara mendalam) dan menguasai ilmu pengetahuan serta teknologi."
                    </p>
                </div>
                <!-- Misi -->
                <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-xl border border-green-100 shadow-sm">
                    <div class="w-14 h-14 bg-green-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Misi</h3>
                    <ul class="space-y-2 text-gray-700 list-disc list-inside">
                        <li>Menyelenggarakan pendidikan diniyah formal dan non-formal yang berkualitas.</li>
                        <li>Mengintegrasikan kurikulum pesantren salaf dengan kurikulum nasional (SMP, SMA) dan teknologi modern.</li>
                        <li>Membentuk karakter santri yang berakhlak karimah, berjiwa pemimpin, dan siap menghadapi era digital.</li>
                        <li>Mengembangkan pusat riset keislaman, kewirausahaan, dan keterampilan hidup (life skills).</li>
                        <li>Membangun jaringan kerjasama dengan berbagai institusi pendidikan dan industri.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- SECTION: PESAN PENGAJAR / PENUTUP -->
        <div class="bg-gray-100 py-16">
            <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 text-center">
                <span class="inline-block px-3 py-1 bg-blue-200 text-blue-800 text-xs font-medium mb-3">PESAN KELUARGA BESAR</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Memulai <span class="text-blue-600">Perjalanan</span> dengan Optimisme</h2>
                <blockquote class="text-xl md:text-2xl italic text-gray-700 max-w-4xl mx-auto leading-relaxed">
                    "Sejarah sedang kita tulis hari ini. Dengan niat ikhlas, kerja keras, dan doa, kami yakin Darul Futuh akan tumbuh menjadi rumah kemenangan bagi para pencari ilmu, melahirkan generasi yang berakhlak mulia dan berwawasan global."
                    <footer class="text-base not-italic font-medium text-gray-600 mt-4">— Keluarga Besar Pondok Pesantren Darul Futuh</footer>
                </blockquote>
            </div>
        </div>

        <!-- Footer Section -->
        @include('utils-landingpage/footer')
    </main>

    <script>
        // Shrink navbar on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.getElementById('mainHeader');
            const mainContent = document.getElementById('mainContent');
            const navbarLogo = document.getElementById('navbarLogo');
            const navbarTitle = document.getElementById('navbarTitle');
            const navbarBrand = document.getElementById('navbarBrand');

            function handleScroll() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const scrollThreshold = 50;

                if (scrollTop > scrollThreshold) {
                    // State mengecil
                    if (header) header.classList.add('shrink');
                    if (mainContent) mainContent.classList.add('pt-shrink');

                    if (navbarLogo) navbarLogo.style.height = '48px';
                    if (navbarTitle) {
                        navbarTitle.style.fontSize = '1.25rem';
                        navbarTitle.style.lineHeight = '1.75rem';
                    }
                    if (navbarBrand) {
                        navbarBrand.style.paddingTop = '0.25rem';
                        navbarBrand.style.paddingBottom = '0.25rem';
                    }

                } else {
                    // State normal
                    if (header) header.classList.remove('shrink');
                    if (mainContent) mainContent.classList.remove('pt-shrink');

                    if (navbarLogo) navbarLogo.style.height = '128px';
                    if (navbarTitle) {
                        navbarTitle.style.fontSize = '1.5rem';
                        navbarTitle.style.lineHeight = '2rem';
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
            window.addEventListener('resize', setInitialPadding);

            setTimeout(setInitialPadding, 100);
            handleScroll();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>