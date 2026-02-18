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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Main Content Wrapper -->
            <div class="pt-[160px]"> <!-- Menambahkan padding top untuk fixed header -->
                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    <div class="py-6">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- Optional: Tambahkan script untuk menutup mobile menu saat klik link -->
        @push('scripts')
        <script>
            // Close mobile menu when clicking a link
            document.querySelectorAll('[x-data] a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) { // lg breakpoint
                        // This will trigger Alpine to close the menu
                        // Assuming 'open' is the variable name in x-data
                        if (window.Alpine) {
                            const alpineComponent = document.querySelector('[x-data]').__x;
                            if (alpineComponent) {
                                alpineComponent.$data.open = false;
                            }
                        }
                    }
                });
            });
        </script>
        @endpush
    </body>
</html>
