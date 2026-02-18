<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Struktur Organisasi - {{ config('app.name', 'Pondok Pesantren Darul Futuh') }}</title>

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

        <!-- HERO SECTION: STRUKTUR ORGANISASI -->
        <div class="relative w-full bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('photos/masjid.jpg') }}')">
            <!-- Overlay gelap full width -->
            <div class="absolute inset-0 bg-black/70"></div>

            <!-- Content Container -->
            <div class="relative z-10 w-full">
                <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16 md:py-20 lg:py-24 text-center">
                    <!-- Breadcrumb (simple) -->
                    <div class="text-sm text-white/70 mb-3">
                        <a href="/" class="hover:text-white transition">Beranda</a> <span class="mx-2">/</span> <span class="text-white">Struktur Organisasi</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Struktur <span class="text-yellow-300">Organisasi</span></h1>
                    <p class="text-white/90 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
                        Sinergi dan kolaborasi seluruh elemen pesantren dalam mewujudkan generasi beriman, berilmu, dan berakhlak mulia.
                    </p>
                </div>
            </div>
        </div>

        <!-- SECTION: PENGURUS PONDOK -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-3">STRUKTUR KEPENGURUSAN</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Badan <span class="text-blue-600">Pengurus</span> Pondok</h2>
                <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Periode 2024-2026</p>
            </div>

            <!-- Dewan Pembina & Pengasuh (Puncak) -->
            <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto mb-10">
                <!-- Pembina -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 text-center">
                    <div class="h-2 bg-gradient-to-r from-blue-600 to-blue-400"></div>
                    <div class="p-6">
                        <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-blue-200">
                            <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Dr. KH. Ahmad Zaini, M.A.</h3>
                        <p class="text-blue-600 font-medium">Dewan Pembina</p>
                        <p class="text-sm text-gray-500 mt-2">Pengasuh Pondok Pesantren</p>
                    </div>
                </div>

                <!-- Pengasuh -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 text-center">
                    <div class="h-2 bg-gradient-to-r from-green-600 to-green-400"></div>
                    <div class="p-6">
                        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-green-200">
                            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Ir. Achmad Muzammi Fahmi, S.Pd., M.Kom</h3>
                        <p class="text-green-600 font-medium">Pengasuh Pondok</p>
                        <p class="text-sm text-gray-500 mt-2">Pendiri & Pengasuh</p>
                    </div>
                </div>
            </div>

            <!-- Pimpinan Tertinggi: Ketua Umum -->
            <div class="max-w-md mx-auto mb-10">
                <div class="bg-gradient-to-r from-yellow-50 to-white rounded-xl shadow-lg overflow-hidden border border-yellow-200 text-center">
                    <div class="h-2 bg-gradient-to-r from-yellow-500 to-yellow-400"></div>
                    <div class="p-6">
                        <div class="w-28 h-28 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-yellow-300">
                            <svg class="w-14 h-14 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Dr. H. Abdurrahman Wahid, M.Pd.</h3>
                        <p class="text-yellow-600 font-semibold text-lg">Ketua Umum</p>
                        <p class="text-sm text-gray-500 mt-2">Badan Pengurus Harian Pondok Pesantren</p>
                    </div>
                </div>
            </div>

            <!-- Diagram Organisasi (Grid 3 Kolom) -->
            <div class="relative">
                <!-- Garis Penghubung (Dekoratif) -->
                <div class="hidden lg:block absolute top-1/2 left-0 w-full h-0.5 bg-blue-200 -translate-y-1/2"></div>
                
                <div class="grid md:grid-cols-3 gap-6 relative z-10">
                    <!-- Sekretaris 1 -->
                    <div class="bg-white rounded-xl shadow-md border border-gray-200 text-center hover:shadow-lg transition-all">
                        <div class="p-6">
                            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3 border-4 border-purple-200">
                                <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-900">H. Ahmad Fauzi, S.Ag.</h4>
                            <p class="text-purple-600 text-sm font-medium">Sekretaris I</p>
                            <p class="text-xs text-gray-500 mt-1">Koordinator Administrasi</p>
                        </div>
                    </div>

                    <!-- Sekretaris 2 -->
                    <div class="bg-white rounded-xl shadow-md border border-gray-200 text-center hover:shadow-lg transition-all">
                        <div class="p-6">
                            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3 border-4 border-purple-200">
                                <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-900">Muhammad Rizqi, S.Pd.</h4>
                            <p class="text-purple-600 text-sm font-medium">Sekretaris II</p>
                            <p class="text-xs text-gray-500 mt-1">Koordinator Kesekretariatan</p>
                        </div>
                    </div>

                    <!-- Bendahara 1 -->
                    <div class="bg-white rounded-xl shadow-md border border-gray-200 text-center hover:shadow-lg transition-all">
                        <div class="p-6">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 border-4 border-green-200">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a4 4 0 00-8 0v2m-4 4h16M5 15h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-900">H. Ahmad Faizin, S.E.</h4>
                            <p class="text-green-600 text-sm font-medium">Bendahara I</p>
                            <p class="text-xs text-gray-500 mt-1">Koordinator Keuangan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Baris Kedua: Kabid & Wakil -->
            <div class="grid md:grid-cols-4 gap-4 mt-8">
                <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-bold text-gray-900">Ust. Hasan Basri</h4>
                    <p class="text-blue-600 text-xs font-medium">Kabid. Pendidikan</p>
                </div>
                <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-bold text-gray-900">Ust. Abdul Malik</h4>
                    <p class="text-blue-600 text-xs font-medium">Kabid. Tahfidz</p>
                </div>
                <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-bold text-gray-900">Ust. Muhammad Idris</h4>
                    <p class="text-blue-600 text-xs font-medium">Kabid. Kesantrian</p>
                </div>
                <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-bold text-gray-900">Ust. Mahfudz Siddiq</h4>
                    <p class="text-blue-600 text-xs font-medium">Kabid. Sarpras</p>
                </div>
            </div>

            <!-- Baris Ketiga: Wakil-wakil Kabid -->
            <div class="grid md:grid-cols-4 gap-4 mt-4">
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-semibold text-gray-800 text-sm">Ust. Syamsul Arifin</h4>
                    <p class="text-gray-500 text-xs">Wakabid. Pendidikan</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-semibold text-gray-800 text-sm">Ust. Rizki Fadilah</h4>
                    <p class="text-gray-500 text-xs">Wakabid. Tahfidz</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-semibold text-gray-800 text-sm">Ust. Ahmad Fauzan</h4>
                    <p class="text-gray-500 text-xs">Wakabid. Kesantrian</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 text-center">
                    <h4 class="font-semibold text-gray-800 text-sm">Ust. Miftah Fauzi</h4>
                    <p class="text-gray-500 text-xs">Wakabid. Sarpras</p>
                </div>
            </div>
        </div>

        <!-- SECTION: STRUKTUR SEKOLAH (SMP & SMA) -->
        <div class="bg-gray-100 py-16">
            <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center mb-10">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-3">LEMBAGA PENDIDIKAN</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Struktur <span class="text-blue-600">SMP & SMA</span></h2>
                    <p class="text-gray-600 mt-2">Darul Futuh Islamic Boarding School</p>
                </div>

                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- SMP -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-blue-600 py-3 px-6">
                            <h3 class="text-xl font-bold text-white">SMP Darul Futuh</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Kepala Sekolah</span>
                                    <span class="text-gray-900 font-semibold">Drs. H. Syamsul Arifin, M.Pd.</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Wakil Kepala Kurikulum</span>
                                    <span class="text-gray-900">Ahmad Rifa'i, S.Pd.</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Wakil Kepala Kesiswaan</span>
                                    <span class="text-gray-900">M. Irfan Hidayat, S.Pd.I</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Wakil Kepala Humas</span>
                                    <span class="text-gray-900">Asep Saepullah, S.Sos.</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-gray-700">Wakil Kepala Sarpras</span>
                                    <span class="text-gray-900">Miftah Fauzi, S.Pd.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SMA -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-green-600 py-3 px-6">
                            <h3 class="text-xl font-bold text-white">SMA Darul Futuh</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Kepala Sekolah</span>
                                    <span class="text-gray-900 font-semibold">Dr. H. Ahmad Fauzi, M.Pd.</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Wakil Kepala Kurikulum</span>
                                    <span class="text-gray-900">Ahmad Fauzi, S.Pd., M.Si.</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Wakil Kepala Kesiswaan</span>
                                    <span class="text-gray-900">Ust. M. Rizki Fadilah</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-700">Wakil Kepala Humas</span>
                                    <span class="text-gray-900">Rudi Haryanto, S.Kom.</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-gray-700">Wakil Kepala Sarpras</span>
                                    <span class="text-gray-900">H. Endang Suherman</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION: BADAN PENDUKUNG (TIM KEAHLIAN) -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16">
            <!-- Section Header -->
            <div class="text-center mb-10">
                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-3">TIM PENDUKUNG</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Dewan <span class="text-blue-600">Pakar & Konsultan</span></h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Pakar 1 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-start space-x-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Prof. Dr. KH. Ali Mustafa Yakub</h4>
                        <p class="text-sm text-blue-600">Dewan Syariah</p>
                        <p class="text-xs text-gray-500 mt-1">Pakar Ilmu Fiqih & Ushul</p>
                    </div>
                </div>

                <!-- Pakar 2 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-start space-x-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Dr. Eng. Ahmad Fauzi, M.T.</h4>
                        <p class="text-sm text-green-600">Konsultan Teknologi Pendidikan</p>
                        <p class="text-xs text-gray-500 mt-1">Digital Learning & IT Infrastructure</p>
                    </div>
                </div>

                <!-- Pakar 3 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-start space-x-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">H. Dedi Mulyadi, S.E., M.M.</h4>
                        <p class="text-sm text-purple-600">Konsultan Kewirausahaan</p>
                        <p class="text-xs text-gray-500 mt-1">Pengembangan Ekonomi Santri</p>
                    </div>
                </div>
            </div>

            <!-- Baris Kedua Tim Pendukung -->
            <div class="grid md:grid-cols-3 gap-6 mt-6">
                <!-- Pakar 4 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-start space-x-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Dr. H. Hasan Basri, M.A.</h4>
                        <p class="text-sm text-red-600">Konsultan Pengembangan Kurikulum</p>
                        <p class="text-xs text-gray-500 mt-1">Integrasi Agama & Sains</p>
                    </div>
                </div>

                <!-- Pakar 5 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-start space-x-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ust. Dr. Muhammad Idris</h4>
                        <p class="text-sm text-indigo-600">Konsultan Pengembangan Santri</p>
                        <p class="text-xs text-gray-500 mt-1">Pembinaan Karakter & Kepemimpinan</p>
                    </div>
                </div>

                <!-- Pakar 6 -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-start space-x-4">
                    <div class="w-12 h-12 bg-teal-100 rounded-full flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ir. Mahfudz Siddiq, M.T.</h4>
                        <p class="text-sm text-teal-600">Konsultan Infrastruktur</p>
                        <p class="text-xs text-gray-500 mt-1">Pengembangan Sarana & Prasarana</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION: PESAN KELUARGA BESAR -->
        <div class="bg-gray-100 py-16">
            <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 text-center">
                <span class="inline-block px-3 py-1 bg-blue-200 text-blue-800 text-xs font-medium mb-3">PESAN KELUARGA BESAR</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Bersatu <span class="text-blue-600">Membangun</span> Peradaban</h2>
                <blockquote class="text-xl md:text-2xl italic text-gray-700 max-w-4xl mx-auto leading-relaxed">
                    "Struktur yang kokoh adalah fondasi utama dalam mengelola amanah. Dengan kebersamaan dan kerja keras, insya Allah Darul Futuh akan terus melahirkan generasi-generasi terbaik yang bermanfaat bagi agama, bangsa, dan negara."
                    <footer class="text-base not-italic font-medium text-gray-600 mt-4">— Seluruh Keluarga Besar Pondok Pesantren Darul Futuh</footer>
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