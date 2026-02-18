<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pengasuh & Guru - {{ config('app.name', 'Pondok Pesantren Darul Futuh') }}</title>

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

        <!-- HERO SECTION: PENGASUH & GURU -->
        <div class="relative w-full bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('photos/masjid.jpg') }}')">
            <!-- Overlay gelap full width -->
            <div class="absolute inset-0 bg-black/70"></div>

            <!-- Content Container -->
            <div class="relative z-10 w-full">
                <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16 md:py-20 lg:py-24 text-center">
                    <!-- Breadcrumb (simple) -->
                    <div class="text-sm text-white/70 mb-3">
                        <a href="/" class="hover:text-white transition">Beranda</a> <span class="mx-2">/</span> <span class="text-white">Pengasuh & Guru</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Pengasuh <span class="text-yellow-300">& Guru</span></h1>
                    <p class="text-white/90 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
                        Para pendidik yang berdedikasi tinggi dalam membimbing dan membentuk karakter generasi penerus bangsa yang beriman, berilmu, dan berakhlak mulia.
                    </p>
                </div>
            </div>
        </div>

        <!-- SECTION: PENGASUH PONDOK -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-3">DEWAN PENGASUH</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Para <span class="text-blue-600">Pengasuh</span> Pondok</h2>
                <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Mereka yang senantiasa membimbing dengan penuh keikhlasan dan kasih sayang</p>
            </div>

            <!-- Grid Pengasuh -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Pengasuh 1 - Pendiri -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 transform hover:scale-105 transition-all duration-300">
                    <div class="h-48 bg-gradient-to-r from-blue-600 to-blue-800 flex items-center justify-center relative overflow-hidden">
                        <!-- Foto Profil (Placeholder dengan inisial) -->
                        <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center border-4 border-white shadow-xl">
                            <span class="text-4xl font-bold text-blue-600">AF</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-2xl font-bold text-gray-900">Ir. Achmad Muzammi Fahmi, S.Pd., M.Kom</h3>
                        <p class="text-blue-600 font-semibold">Pendiri & Pengasuh Utama</p>
                        <div class="flex justify-center space-x-2 mt-3">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">Tafsir</span>
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full">Hadits</span>
                            <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs rounded-full">IT</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                            "Pendidikan adalah senjata paling ampuh untuk mengubah peradaban. Kami dirikan pondok ini dengan setitik harapan, dan Allah karuniakan keberkahan yang tak terhingga."
                        </p>
                    </div>
                </div>

                <!-- Pengasuh 2 - KH. Ahmad Zaini -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 transform hover:scale-105 transition-all duration-300">
                    <div class="h-48 bg-gradient-to-r from-green-600 to-green-800 flex items-center justify-center relative overflow-hidden">
                        <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center border-4 border-white shadow-xl">
                            <span class="text-4xl font-bold text-green-600">AZ</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-2xl font-bold text-gray-900">Dr. KH. Ahmad Zaini, M.A.</h3>
                        <p class="text-green-600 font-semibold">Dewan Pembina & Pengasuh</p>
                        <div class="flex justify-center space-x-2 mt-3">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">Fiqih</span>
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full">Ushul</span>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full">Tasawuf</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                            "Didiklah anakmu sesuai dengan zamannya, karena mereka hidup bukan di zamanmu. Pesantren harus mampu menjawab tantangan zaman tanpa kehilangan identitas."
                        </p>
                    </div>
                </div>

                <!-- Pengasuh 3 - Dr. Abdurrahman -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 transform hover:scale-105 transition-all duration-300">
                    <div class="h-48 bg-gradient-to-r from-purple-600 to-purple-800 flex items-center justify-center relative overflow-hidden">
                        <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center border-4 border-white shadow-xl">
                            <span class="text-4xl font-bold text-purple-600">AW</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-2xl font-bold text-gray-900">Dr. H. Abdurrahman Wahid, M.Pd.</h3>
                        <p class="text-purple-600 font-semibold">Ketua Umum & Pengasuh</p>
                        <div class="flex justify-center space-x-2 mt-3">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">Manajemen</span>
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full">Pendidikan</span>
                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-full">Leadership</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                            "Kepemimpinan yang baik adalah pelayanan. Kami hadir untuk melayani para santri, guru, dan seluruh keluarga besar Darul Futuh."
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION: DEWAN GURU / USTADZ -->
        <div class="bg-gray-100 py-16">
            <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center mb-12">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium mb-3">DEWAN GURU</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Para <span class="text-blue-600">Ustadz & Tenaga Pengajar</span></h2>
                    <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Berdedikasi tinggi dalam mendidik dan membimbing santri mencapai prestasi terbaik</p>
                </div>

                <!-- Grid Guru - Card View -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Guru 1 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        <div class="h-32 bg-gradient-to-r from-blue-500 to-blue-600 relative">
                            <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2">
                                <div class="w-20 h-20 rounded-full border-4 border-white bg-blue-100 flex items-center justify-center shadow-lg">
                                    <span class="text-2xl font-bold text-blue-600">HB</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-12 p-5 text-center">
                            <h3 class="font-bold text-gray-900 text-lg">Ust. Hasan Basri, S.Pd.I</h3>
                            <p class="text-blue-600 text-sm font-medium">Kepala Bidang Pendidikan</p>
                            <div class="flex justify-center space-x-1 mt-2">
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-xs rounded">Fiqih</span>
                                <span class="px-2 py-0.5 bg-green-50 text-green-600 text-xs rounded">Ushul</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-3">Pengalaman: 15 tahun</p>
                        </div>
                    </div>

                    <!-- Guru 2 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        <div class="h-32 bg-gradient-to-r from-green-500 to-green-600 relative">
                            <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2">
                                <div class="w-20 h-20 rounded-full border-4 border-white bg-green-100 flex items-center justify-center shadow-lg">
                                    <span class="text-2xl font-bold text-green-600">AM</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-12 p-5 text-center">
                            <h3 class="font-bold text-gray-900 text-lg">Ust. Abdul Malik, Lc., M.H.</h3>
                            <p class="text-green-600 text-sm font-medium">Kepala Bidang Tahfidz</p>
                            <div class="flex justify-center space-x-1 mt-2">
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-xs rounded">Tahfidz</span>
                                <span class="px-2 py-0.5 bg-purple-50 text-purple-600 text-xs rounded">Tajwid</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-3">Hafalan 30 Juz</p>
                        </div>
                    </div>

                    <!-- Guru 3 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        <div class="h-32 bg-gradient-to-r from-purple-500 to-purple-600 relative">
                            <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2">
                                <div class="w-20 h-20 rounded-full border-4 border-white bg-purple-100 flex items-center justify-center shadow-lg">
                                    <span class="text-2xl font-bold text-purple-600">MI</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-12 p-5 text-center">
                            <h3 class="font-bold text-gray-900 text-lg">Ust. Muhammad Idris, S.Th.I</h3>
                            <p class="text-purple-600 text-sm font-medium">Kepala Bidang Kesantrian</p>
                            <div class="flex justify-center space-x-1 mt-2">
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-xs rounded">Akhlak</span>
                                <span class="px-2 py-0.5 bg-yellow-50 text-yellow-600 text-xs rounded">Tasawuf</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-3">Pembina Rohani</p>
                        </div>
                    </div>

                    <!-- Guru 4 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        <div class="h-32 bg-gradient-to-r from-yellow-500 to-yellow-600 relative">
                            <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2">
                                <div class="w-20 h-20 rounded-full border-4 border-white bg-yellow-100 flex items-center justify-center shadow-lg">
                                    <span class="text-2xl font-bold text-yellow-600">MS</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-12 p-5 text-center">
                            <h3 class="font-bold text-gray-900 text-lg">Ust. Mahfudz Siddiq, S.Pd.</h3>
                            <p class="text-yellow-600 text-sm font-medium">Kepala Bidang Sarpras</p>
                            <div class="flex justify-center space-x-1 mt-2">
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-xs rounded">Fiqih</span>
                                <span class="px-2 py-0.5 bg-red-50 text-red-600 text-xs rounded">Manajemen</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-3">Pengalaman: 10 tahun</p>
                        </div>
                    </div>
                </div>

                <!-- Grid Guru Baris 2 -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                    <!-- Guru 5 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="h-24 bg-gradient-to-r from-red-500 to-red-600 relative">
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2">
                                <div class="w-16 h-16 rounded-full border-4 border-white bg-red-100 flex items-center justify-center shadow-lg">
                                    <span class="text-xl font-bold text-red-600">AR</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-10 p-4 text-center">
                            <h3 class="font-bold text-gray-900">Ust. Ahmad Rifa'i, S.Pd.</h3>
                            <p class="text-red-600 text-xs font-medium">Guru Matematika</p>
                            <p class="text-xs text-gray-500 mt-2">SMP Darul Futuh</p>
                        </div>
                    </div>

                    <!-- Guru 6 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="h-24 bg-gradient-to-r from-indigo-500 to-indigo-600 relative">
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2">
                                <div class="w-16 h-16 rounded-full border-4 border-white bg-indigo-100 flex items-center justify-center shadow-lg">
                                    <span class="text-xl font-bold text-indigo-600">MF</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-10 p-4 text-center">
                            <h3 class="font-bold text-gray-900">Ust. M. Irfan Hidayat, S.Pd.I</h3>
                            <p class="text-indigo-600 text-xs font-medium">Guru Bahasa Arab</p>
                            <p class="text-xs text-gray-500 mt-2">SMP & SMA</p>
                        </div>
                    </div>

                    <!-- Guru 7 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="h-24 bg-gradient-to-r from-pink-500 to-pink-600 relative">
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2">
                                <div class="w-16 h-16 rounded-full border-4 border-white bg-pink-100 flex items-center justify-center shadow-lg">
                                    <span class="text-xl font-bold text-pink-600">AS</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-10 p-4 text-center">
                            <h3 class="font-bold text-gray-900">Ust. Asep Saepullah, S.Sos.</h3>
                            <p class="text-pink-600 text-xs font-medium">Guru Sosiologi</p>
                            <p class="text-xs text-gray-500 mt-2">SMA Darul Futuh</p>
                        </div>
                    </div>

                    <!-- Guru 8 -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="h-24 bg-gradient-to-r from-teal-500 to-teal-600 relative">
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2">
                                <div class="w-16 h-16 rounded-full border-4 border-white bg-teal-100 flex items-center justify-center shadow-lg">
                                    <span class="text-xl font-bold text-teal-600">MF</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-10 p-4 text-center">
                            <h3 class="font-bold text-gray-900">Ust. Miftah Fauzi, S.Pd.</h3>
                            <p class="text-teal-600 text-xs font-medium">Guru Fisika</p>
                            <p class="text-xs text-gray-500 mt-2">SMA Darul Futuh</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION: GURU TAHFIDZ & AL-QUR'AN -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-16">
            <!-- Section Header -->
            <div class="text-center mb-10">
                <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-xs font-medium mb-3">TIM TAHFIDZ</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Para <span class="text-green-600">Murabbi</span> Al-Qur'an</h2>
                <p class="text-gray-600 mt-2">Pembimbing hafalan Al-Qur'an yang profesional dan berkompeten</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Guru Tahfidz 1 -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-5 flex items-start space-x-4 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 border-2 border-green-300">
                        <span class="text-2xl font-bold text-green-600">AN</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ust. Ahmad Nafi', Lc.</h4>
                        <p class="text-sm text-green-600">Koordinator Tahfidz</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            <span class="px-2 py-0.5 bg-green-50 text-green-700 text-xs rounded-full">Hafidz 30 Juz</span>
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-700 text-xs rounded-full">Sanad</span>
                        </div>
                    </div>
                </div>

                <!-- Guru Tahfidz 2 -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-5 flex items-start space-x-4 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 border-2 border-green-300">
                        <span class="text-2xl font-bold text-green-600">MR</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ust. Muhammad Rizki</h4>
                        <p class="text-sm text-green-600">Guru Tahfidz</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            <span class="px-2 py-0.5 bg-green-50 text-green-700 text-xs rounded-full">Hafidz 30 Juz</span>
                            <span class="px-2 py-0.5 bg-yellow-50 text-yellow-700 text-xs rounded-full">Qira'at</span>
                        </div>
                    </div>
                </div>

                <!-- Guru Tahfidz 3 -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-5 flex items-start space-x-4 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 border-2 border-green-300">
                        <span class="text-2xl font-bold text-green-600">FS</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ust. Fathurrahman Syamsuri</h4>
                        <p class="text-sm text-green-600">Guru Tahfidz</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            <span class="px-2 py-0.5 bg-green-50 text-green-700 text-xs rounded-full">Hafidz 20 Juz</span>
                            <span class="px-2 py-0.5 bg-purple-50 text-purple-700 text-xs rounded-full">Tajwid</span>
                        </div>
                    </div>
                </div>

                <!-- Guru Tahfidz 4 -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-5 flex items-start space-x-4 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 border-2 border-green-300">
                        <span class="text-2xl font-bold text-green-600">AR</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ust. Abdurrahman, S.Q.</h4>
                        <p class="text-sm text-green-600">Guru Tahfidz</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            <span class="px-2 py-0.5 bg-green-50 text-green-700 text-xs rounded-full">Hafidz 30 Juz</span>
                            <span class="px-2 py-0.5 bg-red-50 text-red-700 text-xs rounded-full">Tafsir</span>
                        </div>
                    </div>
                </div>

                <!-- Guru Tahfidz 5 -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-5 flex items-start space-x-4 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 border-2 border-green-300">
                        <span class="text-2xl font-bold text-green-600">ZA</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ust. Zainal Arifin</h4>
                        <p class="text-sm text-green-600">Guru Tahfidz</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            <span class="px-2 py-0.5 bg-green-50 text-green-700 text-xs rounded-full">Hafidz 15 Juz</span>
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-700 text-xs rounded-full">Murottal</span>
                        </div>
                    </div>
                </div>

                <!-- Guru Tahfidz 6 -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-5 flex items-start space-x-4 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 border-2 border-green-300">
                        <span class="text-2xl font-bold text-green-600">HS</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ust. Hidayat Syarif</h4>
                        <p class="text-sm text-green-600">Guru Tahfidz</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            <span class="px-2 py-0.5 bg-green-50 text-green-700 text-xs rounded-full">Hafidz 20 Juz</span>
                            <span class="px-2 py-0.5 bg-orange-50 text-orange-700 text-xs rounded-full">Tahsin</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION: PESAN UNTUK GURU -->
        <div class="bg-blue-600 py-16">
            <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Penghormatan untuk <span class="text-yellow-300">Para Pendidik</span></h2>
                <blockquote class="text-xl md:text-2xl italic text-white/90 max-w-4xl mx-auto leading-relaxed">
                    "Sesungguhnya Allah dan para malaikat-Nya bershalawat untuk Nabi. Wahai orang-orang yang beriman, bershalawatlah kamu untuk Nabi dan ucapkanlah salam dengan penuh penghormatan. Dan para ulama (guru) adalah pewaris para nabi."
                    <footer class="text-base not-italic font-medium text-white/80 mt-4">— QS. Al-Ahzab: 56 & Hadits Riwayat Tirmidzi</footer>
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