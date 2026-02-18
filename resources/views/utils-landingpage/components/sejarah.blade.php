<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sejarah - {{ config('app.name', 'Pondok Pesantren Darul Futuh') }}</title>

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
                        <a href="/" class="hover:text-white transition">Beranda</a> <span class="mx-2">/</span> <span class="text-white">Sejarah</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Sejarah Berdirinya</h1>
                    <p class="text-white/90 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
                        Perjalanan Pondok Pesantren Darul Futuh dalam mencetak generasi penerus bangsa yang beriman, berilmu, dan berakhlak mulia.
                    </p>
                </div>
            </div>
        </div>

        <!-- SECTION: KATA PENGANTAR / RINGKASAN -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16">
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <div class="lg:w-1/2">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-4">M U Q A D D I M A H</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Merintis <span class="text-blue-600">Perjalanan Iman</span> dan Ilmu</h2>
                    <div class="prose prose-lg text-gray-600 space-y-4">
                        <p>
                            Pondok Pesantren Darul Futuh didirikan pada tanggal <strong class="font-semibold text-gray-900">5 Oktober 2023</strong> oleh <strong class="font-semibold text-gray-900">Ir. Achmad Muzammi Fahmi, S.Pd., M.Kom</strong>, seorang pendidik dan teknokrat yang memiliki visi untuk menciptakan pusat pendidikan Islam modern yang memadukan ilmu syariat, ilmu pengetahuan, dan teknologi.
                        </p>
                        <p>
                            Berawal dari sebuah musholla kecil dan 7 orang santri, perjuangan beliau bersama para tokoh masyarakat dan akademisi membuahkan hasil. Meskipun masih muda, Darul Futuh telah menunjukkan perkembangan pesat dengan membuka jenjang pendidikan formal serta program unggulan tahfidz.
                        </p>
                        <p>
                            Nama <strong>"Darul Futuh"</strong> (دار الفتوح) diambil dari bahasa Arab yang berarti "Rumah Kemenangan" atau "Rumah Pembuka". Filosofi ini menjadi semangat dasar bahwa pesantren adalah tempat untuk membuka pintu kemenangan dunia dan akhirat melalui pendidikan yang berkualitas dan berwawasan masa depan.
                        </p>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <!-- Foto atau info pendiri -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                        <div class="aspect-w-4 aspect-h-3 mb-4 overflow-hidden rounded-xl bg-gray-200">
                            <img src="{{ asset('photos/fahmi.jpg') }}" alt="Foto Pendiri" class="w-full h-full object-cover object-center">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Ir. Achmad Muzammi Fahmi, S.Pd., M.Kom</h3>
                        <p class="text-blue-600 font-medium">Pendiri Pondok Pesantren Darul Futuh</p>
                        <p class="text-sm text-gray-500 mt-2">"Pendidikan adalah investasi terbaik untuk masa depan. Kami dirikan pondok ini dengan tekad kuat, dan insya Allah akan terus berkembang memberikan manfaat bagi umat."</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION: TIMELINE PERKEMBANGAN -->
        <div class="bg-white py-16 border-y border-gray-200">
            <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-3">TONGGAK SEJARAH</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Perjalanan <span class="text-blue-600">Kami</span></h2>
                    <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Meskipun baru berdiri, Darul Futuh terus bergerak maju dengan fondasi yang kokoh.</p>
                </div>

                <!-- Timeline -->
                <div class="relative">
                    <!-- Garis Vertikal (untuk layar besar) -->
                    <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-0.5 h-full bg-blue-200"></div>

                    <div class="space-y-12 lg:space-y-0">
                        <!-- Item 1 (2023) -->
                        <div class="relative lg:flex lg:items-center lg:justify-between lg:even:flex-row-reverse group">
                            <div class="lg:w-5/12"></div> <!-- Spacer untuk konten di kiri/kanan -->
                            <div class="lg:w-5/12 bg-white p-6 rounded-xl shadow-md border border-gray-100 z-10 lg:group-odd:ml-auto lg:group-even:mr-auto">
                                <span class="inline-block px-4 py-1 bg-blue-600 text-white font-bold rounded-full text-sm mb-3">5 Okt 2023</span>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Peletakan Batu Pertama</h3>
                                <p class="text-gray-600">Pendirian pesantren dengan 3 ruang kelas dan musholla. Santri perdana berjumlah 7 orang. Program utama: Pengajian Kitab Kuning dan Tahfidz Al-Qur'an.</p>
                            </div>
                            <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-blue-600 rounded-full border-4 border-white z-20"></div>
                        </div>

                        <!-- Item 2 (2024) -->
                        <div class="relative lg:flex lg:items-center lg:justify-between lg:even:flex-row-reverse group">
                            <div class="lg:w-5/12 bg-white p-6 rounded-xl shadow-md border border-gray-100 z-10 lg:ml-auto">
                                <span class="inline-block px-4 py-1 bg-green-600 text-white font-bold rounded-full text-sm mb-3">2024</span>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Pendidikan Formal Dimulai</h3>
                                <p class="text-gray-600">Pembukaan SMP (Sekolah Menengah Pertama) dan SMA (Sekolah Menengah Atas) berbasis pesantren sebagai langkah integrasi ilmu umum dan agama. Santri mencapai 50 orang.</p>
                            </div>
                            <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-green-600 rounded-full border-4 border-white z-20"></div>
                        </div>

                        <!-- Item 3 (2025 - Sekarang) -->
                        <div class="relative lg:flex lg:items-center lg:justify-between lg:even:flex-row-reverse group">
                            <div class="lg:w-5/12 bg-white p-6 rounded-xl shadow-md border border-gray-100 z-10">
                                <span class="inline-block px-4 py-1 bg-yellow-600 text-white font-bold rounded-full text-sm mb-3">2025 - Sekarang</span>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Digitalisasi & Pusat Studi Modern</h3>
                                <p class="text-gray-600">Pengembangan infrastruktur digital, laboratorium komputer, bahasa, dan pusat kewirausahaan santri. Program Tahfidz 30 Juz berjalan intensif. Jumlah santri mencapai 100+.</p>
                            </div>
                            <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-yellow-600 rounded-full border-4 border-white z-20"></div>
                        </div>
                    </div>
                </div>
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