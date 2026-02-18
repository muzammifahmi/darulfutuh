<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $article->title }} - {{ config('app.name', 'Laravel') }}</title>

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

        <!-- Article Header / Hero -->
        <article class="max-w-screen-xl mx-auto px-4 md:px-6 lg:px-8 py-12">
            
            <div class="max-w-4xl mx-auto">
                <!-- Meta Info -->
                <div class="flex items-center gap-4 text-sm text-gray-500 mb-6">
                    <a href="{{ route('artikel', ['category' => $article->category]) }}" class="inline-block px-3 py-1 bg-blue-100 text-blue-700 font-semibold rounded-full hover:bg-blue-200 transition-colors">
                        {{ $article->category }}
                    </a>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $article->created_at->format('d F Y') }}
                    </span>
                    <span class="flex items-center">
                         <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ $article->user->name ?? 'Admin' }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-8 leading-tight">
                    {{ $article->title }}
                </h1>

                <!-- Featured Image -->
                <div class="rounded-xl overflow-hidden shadow-lg mb-10 aspect-video relative bg-gray-100">
                     <img src="{{ $article->image ? asset('storage/' . $article->image) : 'https://placehold.co/1200x800/2563eb/white?text=' . urlencode($article->category) }}"
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover">
                </div>

                <!-- Content Body -->
                <div class="prose prose-lg prose-blue max-w-none text-gray-700 leading-relaxed bg-white p-8 md:p-12 rounded-xl border border-gray-100 shadow-sm">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <!-- Footer / Share / Tags -->
                <div class="mt-10 py-8 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-medium">Reaksi:</span>
                        <form action="{{ route('articles.like', $article->slug) }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-full transition-colors {{ $article->isLikedBy(auth()->user()) ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                <svg class="w-5 h-5" fill="{{ $article->isLikedBy(auth()->user()) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <span class="font-semibold">{{ $article->likes }}</span>
                            </button>
                        </form>
                    </div>

                    <a href="{{ route('artikel') }}" class="inline-flex items-center text-gray-500 hover:text-blue-600 transition-colors font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Berita
                    </a>
                </div>

                <!-- Comments Section -->
                <section class="max-w-4xl mx-auto mt-12 mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        Komentar
                        <span class="ml-2 bg-gray-100 text-gray-600 text-sm font-semibold px-2.5 py-0.5 rounded-full">{{ $article->comments }}</span>
                    </h3>

                    <!-- Comment Form -->
                    <form action="{{ route('comments.store', $article->slug) }}" method="POST" class="mb-10 bg-gray-50 p-6 rounded-xl border border-gray-100">
                        @csrf
                        @guest
                            <div class="mb-4">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Nama Anda</label>
                                <input type="text" id="name" name="name" class="block p-2.5 w-full text-sm text-gray-900 bg-white rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nama Anda" required>
                            </div>
                        @endguest
                        <label for="content" class="block mb-2 text-sm font-medium text-gray-900">Tulis komentar Anda</label>
                        <textarea id="content" name="content" rows="3" class="block p-2.5 w-full text-sm text-gray-900 bg-white rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Apa pendapat Anda tentang artikel ini?" required></textarea>
                        <div class="flex justify-end mt-4">
                            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all shadow-md">
                                Kirim Komentar
                            </button>
                        </div>
                    </form>

                    <!-- Comments List -->
                    <div class="space-y-8">
                        @forelse($article->discussion as $comment)
                        <div class="bg-white rounded-xl p-0">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg">
                                        {{ substr($comment->name, 0, 1) }}
                                    </div>
                                </div>
                                <div class="flex-grow">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                            {{ $comment->name }}
                                            @if($comment->user_id && $comment->user_id === $article->user_id)
                                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full border border-blue-200">Penulis</span>
                                            @endif
                                        </h4>
                                        <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700 text-sm leading-relaxed mb-3">{{ $comment->content }}</p>
                                    
                                    <div class="flex items-center gap-4">
                                        <button onclick="toggleReply('reply-form-{{ $comment->id }}')" class="text-sm text-blue-600 hover:text-blue-800 font-medium hover:underline flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                            Balas
                                        </button>
                                        <!-- Delete Button (Owner or Article Author) -->
                                        @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->id() === $article->user_id))
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-500 hover:text-red-700 hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </div>

                                    <!-- Reply Form -->
                                    <form id="reply-form-{{ $comment->id }}" action="{{ route('comments.store', $article->slug) }}" method="POST" class="hidden mt-4 pl-4 border-l-2 border-gray-100">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        @guest
                                        <div class="mb-2">
                                            <input type="text" name="name" class="block p-2 w-full text-xs text-gray-900 bg-white rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Nama Anda" required>
                                        </div>
                                        @endguest
                                        <textarea name="content" rows="2" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Tulis balasan..." required></textarea>
                                        <div class="flex justify-end mt-2">
                                            <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Kirim Balasan</button>
                                        </div>
                                    </form>

                                    <!-- Nested Replies -->
                                    @if($comment->replies->count() > 0)
                                    <div class="mt-6 space-y-6">
                                        @foreach($comment->replies as $reply)
                                        <div class="flex items-start gap-4 pl-4 border-l-2 border-gray-100">
                                            <div class="flex-shrink-0">
                                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold text-sm">
                                                    {{ substr($reply->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <div class="flex items-center justify-between mb-1">
                                                    <h4 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                                        {{ $reply->name }}
                                                        @if($reply->user_id && $reply->user_id === $article->user_id)
                                                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full border border-blue-200">Penulis</span>
                                                        @endif
                                                    </h4>
                                                    <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-gray-600 text-sm leading-relaxed mb-2">{{ $reply->content }}</p>
                                                
                                                @if(auth()->check() && (auth()->id() === $reply->user_id || auth()->id() === $article->user_id))
                                                    <form action="{{ route('comments.destroy', $reply->id) }}" method="POST" onsubmit="return confirm('Hapus balasan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 hover:underline">Hapus</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-500">
                            Belum ada komentar. Jadilah yang pertama berkomentar!
                        </div>
                        @endforelse
                    </div>

                    <script>
                        function toggleReply(id) {
                            const form = document.getElementById(id);
                            form.classList.toggle('hidden');
                        }
                    </script>
                </section>

            </div>
        </article>

        @include('utils-landingpage.footer')
    </main>

    <!-- Flowbite & Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.getElementById('mainHeader');
            const mainContent = document.getElementById('mainContent');
            const navbarLogo = document.getElementById('navbarLogo');
            const navbarTitle = document.getElementById('navbarTitle');
            const navbarBrand = document.getElementById('navbarBrand');

            function handleScroll() {
                if (!header) return;
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const scrollThreshold = 50;

                if (scrollTop > scrollThreshold) {
                    header.classList.add('shrink');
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
                    header.classList.remove('shrink');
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

            function setInitialPadding() {
                if (header && mainContent) {
                    const headerHeight = header.offsetHeight;
                    mainContent.style.paddingTop = headerHeight + 'px';
                }
            }

            window.addEventListener('scroll', handleScroll);
            window.addEventListener('resize', function() {
                setInitialPadding();
                handleScroll();
            });

            setTimeout(setInitialPadding, 100);
            handleScroll();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>
