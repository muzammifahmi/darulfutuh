<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Artikel & Berita</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gray-50">
    @include('utils-landingpage.navbar')

    <!-- Main Content -->
    <main id="mainContent" class="relative z-10 min-h-screen transition-all duration-300 pt-[152px]">
        
        <!-- Header Section -->
        <div class="relative bg-blue-900 text-white py-16 overflow-hidden">
            <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 relative z-10 text-center">
                <span class="inline-block px-3 py-1 bg-blue-800 text-blue-200 text-xs font-medium mb-3 rounded-full border border-blue-700">
                    INFORMASI TERKINI
                </span>
                <h1 class="text-3xl md:text-5xl font-bold mb-4">Berita & Artikel</h1>
                <p class="text-blue-200 max-w-2xl mx-auto text-lg">
                    Menyajikan informasi terbaru seputar kegiatan, prestasi, dan kajian di Pondok Pesantren Darul Futuh.
                </p>
            </div>
        </div>

        <!-- Content Section -->
        <div class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-12">
            
            <!-- Filter / Search (Optional placeholder for future) -->
            <div class="flex flex-wrap justify-between items-center mb-8 border-b border-gray-200 pb-4">
                <div class="text-gray-600 font-medium">
                    Menampilkan {{ $articles->count() }} dari {{ $articles->total() }} artikel
                </div>
                <!-- Search could go here -->
            </div>

            @if($articles->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left Column: Berita Terbaru (2/3 width) -->
                    <div class="lg:col-span-2 space-y-8">
                        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 12h8v4H7v-4z"></path>
                                </svg>
                                @if(request('category'))
                                    <span class="mr-2">Kategori:</span> <span class="text-blue-600">{{ request('category') }}</span>
                                    <a href="{{ route('artikel') }}" class="ml-4 text-xs font-normal text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded-full flex items-center transition-colors border border-red-100 hover:bg-red-100">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Hapus Filter
                                    </a>
                                @else
                                    Berita Terbaru
                                @endif
                            </h2>
                        </div>

                        @foreach($articles as $article)
                        <article class="group bg-white border border-gray-200 overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 rounded-lg">
                            <div class="flex flex-col md:flex-row">
                                <!-- Image -->
                                <div class="md:w-1/3 h-48 md:h-auto overflow-hidden relative">
                                    <img src="{{ $article->image ? asset('storage/' . $article->image) : 'https://placehold.co/600x400/2563eb/white?text=' . urlencode($article->category) }}"
                                        alt="{{ $article->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    <a href="{{ route('artikel', ['category' => $article->category]) }}" class="absolute top-2 left-2 bg-blue-600/90 hover:bg-blue-700 text-white text-xs font-bold px-2 py-1 rounded shadow-sm transition-colors z-20">
                                        {{ $article->category }}
                                    </a>
                                </div>

                                <!-- Content -->
                                <div class="md:w-2/3 p-5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 mb-2 text-xs text-gray-500">
                                            <span class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $article->created_at->format('d F Y') }}
                                            </span>
                                            <span>•</span>
                                            <span class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                {{ $article->user->name ?? 'Admin' }}
                                            </span>
                                        </div>

                                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors line-clamp-2">
                                            <a href="{{ route('articles.show', $article->slug) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>

                                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                            {{ Str::limit($article->excerpt ?? strip_tags($article->content), 150) }}
                                        </p>
                                    </div>

                                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 mt-auto">
                                        <div class="flex items-center space-x-3 text-gray-400 text-xs">
                                            <span class="flex items-center" title="Likes">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                </svg>
                                                {{ $article->likes }}
                                            </span>
                                            <span class="flex items-center" title="Comments">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                </svg>
                                                {{ $article->comments }}
                                            </span>
                                        </div>
                                        <a href="{{ route('articles.show', $article->slug) }}" class="text-blue-600 hover:text-blue-700 text-xs font-semibold flex items-center uppercase tracking-wide">
                                            Baca Selengkapnya
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                        @endforeach

                        <!-- Pagination -->
                        <div class="pt-8 flex justify-center">
                            {{ $articles->links() }}
                        </div>
                    </div>

                    <!-- Right Column: Berita Lama (1/3 width) -->
                    <div class="lg:col-span-1 space-y-8">                  
                        <!-- List Berita Lama -->
                        <div class="space-y-5 bg-white p-5 rounded-lg border border-gray-100 shadow-sm">
                            @foreach($old_articles as $old_article)
                            <article class="group flex space-x-4 items-start">
                                <!-- Thumbnail -->
                                <div class="w-20 h-20 flex-shrink-0 overflow-hidden rounded bg-gray-100">
                                    <img src="{{ $old_article->image ? asset('storage/' . $old_article->image) : 'https://placehold.co/120x120/94a3b8/white?text=' . urlencode($old_article->category) }}"
                                        alt="{{ $old_article->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <a href="{{ route('artikel', ['category' => $old_article->category]) }}" class="bg-gray-100 hover:bg-blue-100 text-gray-600 hover:text-blue-600 text-[10px] font-medium px-2 py-0.5 rounded transition-colors">{{ $old_article->category }}</a>
                                    </div>
                                    <h4 class="text-sm font-semibold text-gray-900 mb-1 line-clamp-2 group-hover:text-blue-600 transition-colors leading-snug">
                                        <a href="{{ route('articles.show', $old_article->slug) }}" class="hover:underline">
                                            {{ $old_article->title }}
                                        </a>
                                    </h4>
                                    <span class="text-[10px] text-gray-400 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $old_article->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </article>
                            @endforeach

                            @if($old_articles->isEmpty())
                                <div class="text-sm text-gray-500 text-center py-4">Tidak ada berita lama.</div>
                            @endif
                        </div>

                        <!-- Kategori -->
                        <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                            <h4 class="text-sm font-bold text-blue-900 mb-3">Kategori</h4>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('artikel') }}" class="px-3 py-1.5 {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-white text-blue-600 hover:bg-blue-600 hover:text-white' }} text-xs font-medium rounded transition-colors shadow-sm">
                                    Semua
                                </a>
                                @foreach($categories as $category)
                                <a href="{{ route('artikel', ['category' => $category]) }}" class="px-3 py-1.5 {{ request('category') == $category ? 'bg-blue-600 text-white' : 'bg-white text-blue-600 hover:bg-blue-600 hover:text-white' }} text-xs font-medium rounded transition-colors shadow-sm">
                                    {{ $category }}
                                </a>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-20 bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 12h8v4H7v-4z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum ada artikel</h3>
                    <p class="text-gray-500 text-center max-w-sm">
                        Saat ini belum ada artikel yang dipublikasikan. Silakan kembali lagi nanti.
                    </p>
                </div>
            @endif

        </div>

        @include('utils-landingpage.footer')
    </main>

    <!-- Flowbite Script -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>
