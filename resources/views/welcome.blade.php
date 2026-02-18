<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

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
        <!-- FULL WIDTH - BACKGROUND FOTO SAMPAI TEPI -->
        <div class="relative w-full bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('photos/masjid.jpg') }}')">

            <!-- Overlay gelap full width -->
            <div class="absolute inset-0 bg-black/60"></div>

            <!-- Content Container - Tetap di tengah dengan max-width -->
            <div class="relative z-10 w-full">
                <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-12 md:py-14 lg:py-18">
                    <!-- Hero Content -->
                    <div class="max-w-4xl">
                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4 leading-tight">
                            Selamat Datang di <span class="text-yellow-300">Pondok Pesantren</span><br>Darul Futuh
                        </h1>
                        <p class="text-white/90 text-base md:text-lg leading-relaxed max-w-3xl mb-8">
                            Pondok Pesantren Darul Futuh adalah lembaga pendidikan Islam yang berkomitmen untuk mencetak
                            generasi yang unggul dalam ilmu agama, ilmu pengetahuan, dan akhlak mulia. Berdiri sejak
                            tahun 1990,
                            kami telah melahirkan ribuan alumni yang tersebar di berbagai penjuru negeri.
                        </p>
                    </div>

                    <!-- Cards Grid -->
                    <div class="grid md:grid-cols-3 gap-6 mt-10">
                        <div
                            class="bg-white/10 backdrop-blur-md p-6 border border-white/20 hover:bg-white/20 transition-all">
                            <div class="w-12 h-12 bg-blue-500/20 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-white text-lg mb-2">Pendidikan Formal</h3>
                            <p class="text-white/80 text-sm">MTs, MA, dan Institut Agama Islam terakreditasi A</p>
                        </div>

                        <div
                            class="bg-white/10 backdrop-blur-md p-6 border border-white/20 hover:bg-white/20 transition-all">
                            <div class="w-12 h-12 bg-green-500/20 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-green-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-white text-lg mb-2">Tahfidz Quran</h3>
                            <p class="text-white/80 text-sm">Program hafalan 30 juz dengan sanad bersambung</p>
                        </div>

                        <div
                            class="bg-white/10 backdrop-blur-md p-6 border border-white/20 hover:bg-white/20 transition-all">
                            <div class="w-12 h-12 bg-purple-500/20 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-purple-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-white text-lg mb-2">Life Skills</h3>
                            <p class="text-white/80 text-sm">Keterampilan hidup, kewirausahaan, dan bahasa asing</p>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div class="mt-6">
                        <a href="#"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium transition-colors shadow-lg">
                            Informasi Pendaftaran
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Berita & Artikel -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16">
            <!-- Section Header -->
            <div class="flex flex-wrap justify-between items-end mb-10">
                <div>
                    <span
                        class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-3">
                        BERITA & ARTIKEL
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">
                        Informasi <span class="text-blue-600">Terkini</span>
                    </h2>
                    <p class="text-gray-600 mt-2 max-w-2xl">
                        Update berita, kegiatan, dan pengumuman terbaru dari Pondok Pesantren Darul Futuh
                    </p>
                </div>
                <a href="#"
                    class="hidden md:flex items-center text-blue-600 hover:text-blue-700 font-medium group">
                    <span>Lihat Semua Berita</span>
                    <svg class="w-5 h-5 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

            <!-- Grid Layout: Berita Utama + Berita Lainnya -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Kiri: Berita Utama (2/3 lebar) -->
                <div class="lg:col-span-2 space-y-8">
                    @foreach($featured as $article)
                    <article class="group bg-white border border-gray-200 overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                        <div class="flex flex-col md:flex-row">
                            <!-- Image -->
                            <div class="md:w-2/5 h-56 md:h-auto overflow-hidden">
                                <img src="{{ $article->image ? asset('storage/' . $article->image) : 'https://placehold.co/600x400/16a34a/white?text=' . urlencode($article->category) }}"
                                    alt="{{ $article->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                            
                            <!-- Content -->

                            <div class="md:w-3/5 p-6">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="bg-green-100 text-green-700 text-xs font-medium px-2.5 py-1">{{ $article->category }}</span>
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $article->created_at->format('d F Y') }}
                                    </span>
                                </div>

                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h3>

                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                    {{ Str::limit($article->content, 150) }}
                                </p>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <span class="flex items-center text-xs text-gray-500">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                            {{ $article->likes }}
                                        </span>
                                        <span class="flex items-center text-xs text-gray-500">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            </svg>
                                            {{ $article->comments }}
                                        </span>
                                    </div>
                                    <a href="{{ route('articles.show', $article->slug) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center">
                                        Baca selengkapnya
                                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach

                    <!-- Fallback placeholder if no featured -->
                    @if($featured->isEmpty())
                        <div class="p-6 text-center text-gray-500 bg-gray-100 rounded-lg">Belum ada artikel utama.</div>
                    @endif


                </div>

                <!-- Kanan: Berita Lainnya & Sidebar (1/3 lebar) -->
                <div class="lg:col-span-1 space-y-8">

                    <!-- Header untuk section berita lainnya -->
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 12h8v4H7v-4z" />
                            </svg>
                            Berita Lainnya
                        </h3>
                        <span class="text-xs text-gray-500">Total 12 berita</span>
                    </div>

                    <!-- Berita Lainnya - List Vertikal -->
                    <div class="space-y-5">
                        @foreach($others as $article)
                        <article class="group flex space-x-4">
                            <!-- Thumbnail -->
                            <div class="w-24 h-24 flex-shrink-0 overflow-hidden bg-gray-100">
                                <img src="{{ $article->image ? asset('storage/' . $article->image) : 'https://placehold.co/120x120/2563eb/white?text=' . urlencode($article->category) }}"
                                    alt="{{ $article->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="bg-blue-100 text-blue-700 text-[10px] font-medium px-2 py-0.5">{{ $article->category }}</span>
                                    <span class="text-[10px] text-gray-500">{{ $article->created_at->diffForHumans() }}</span>
                                </div>
                                <h4 class="text-sm font-semibold text-gray-900 mb-1 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    <a href="#" class="hover:underline">
                                        {{ $article->title }}
                                    </a>
                                </h4>
                                <p class="text-xs text-gray-500 line-clamp-1">
                                    {{ Str::limit($article->content, 60) }}
                                </p>
                                <div class="flex items-center mt-1">
                                    <span class="flex items-center text-[10px] text-gray-400">
                                        <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        {{ $article->views }}
                                    </span>
                                </div>
                            </div>
                        </article>
                        @endforeach

                        @if($others->isEmpty())
                            <div class="text-sm text-gray-500">Belum ada berita lainnya.</div>
                        @endif
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 pt-6">
                        <!-- Kategori Populer -->
                        <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            Kategori Populer
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            <a href="#"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs transition-colors">Prestasi</a>
                            <a href="#"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs transition-colors">Tahfidz</a>
                            <a href="#"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs transition-colors">PPDB</a>
                            <a href="#"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs transition-colors">Kajian</a>
                            <a href="#"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs transition-colors">Wisuda</a>
                            <a href="#"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs transition-colors">Kerjasama</a>
                            <a href="#"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 text-xs transition-colors">Ekstrakurikuler</a>
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div class="bg-gradient-to-br from-gray-50 to-white border border-gray-200 p-6">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 bg-blue-100 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="text-base font-semibold text-gray-900">Newsletter</h4>
                        </div>
                        <p class="text-xs text-gray-600 mb-4">
                            Dapatkan update berita terbaru dari Pondok Pesantren Darul Futuh langsung di email Anda.
                        </p>
                        <form class="space-y-2">
                            <input type="email" placeholder="Alamat email Anda"
                                class="w-full px-4 py-2.5 text-sm border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent">
                            <button type="submit"
                                class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition-colors">
                                Berlangganan
                            </button>
                        </form>
                        <p class="text-[10px] text-gray-400 mt-3">
                            *Dapat dikeluarkan kapan saja. No spam, hanya info penting.
                        </p>
                    </div>

                    <!-- View All Button Mobile -->
                    <div class="lg:hidden text-center pt-4">
                        <a href="#"
                            class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 hover:border-blue-600 text-gray-700 hover:text-blue-600 font-medium transition-colors">
                            <span>Lihat Semua Berita</span>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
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
            const topNavbar = document.getElementById('topNavbar');
            const navbarBrand = document.getElementById('navbarBrand');

            let lastScrollTop = 0;
            const scrollThreshold = 50; // Jarak scroll sebelum navbar mengecil

            function handleScroll() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                if (scrollTop > scrollThreshold) {
                    // State mengecil (scrolled)
                    header.classList.add('shrink');
                    mainContent.classList.add('pt-shrink');

                    // Update inline styles untuk transisi yang lebih halus
                    navbarLogo.style.height = '48px';
                    navbarTitle.style.fontSize = '1.25rem';
                    navbarTitle.style.lineHeight = '1.75rem';
                    navbarBrand.style.paddingTop = '0.25rem';
                    navbarBrand.style.paddingBottom = '0.25rem';

                } else {
                    // State normal (top)
                    header.classList.remove('shrink');
                    mainContent.classList.remove('pt-shrink');

                    // Kembalikan ke ukuran semula
                    navbarLogo.style.height = '128px'; // h-32
                    navbarTitle.style.fontSize = '1.5rem'; // text-2xl
                    navbarTitle.style.lineHeight = '2rem';
                    navbarBrand.style.paddingTop = '';
                    navbarBrand.style.paddingBottom = '';
                }

                lastScrollTop = scrollTop;
            }

            // Initial padding main content
            function setInitialPadding() {
                const headerHeight = header.offsetHeight;
                mainContent.style.paddingTop = headerHeight + 'px';
            }

            // Panggil fungsi
            window.addEventListener('scroll', handleScroll);
            window.addEventListener('resize', setInitialPadding);

            // Set initial padding
            setTimeout(setInitialPadding, 100);

            // Trigger sekali untuk initial state
            handleScroll();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
