<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Artikel Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Main White Container -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-8 text-gray-900">
                    
                    <!-- Form Header -->
                    <div class="mb-8 border-b border-gray-100 pb-4">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Editor Artikel</h3>
                        <p class="text-sm text-gray-500">
                            Tulis artikel Anda dengan lengkap. Pastikan isi artikel informatif dan bermanfaat bagi pembaca.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Title -->
                        <div class="mb-8">
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Artikel</label>
                            <input type="text" name="title" id="title" 
                                class="w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-3 px-4 text-lg font-medium placeholder-gray-400" 
                                placeholder="Contoh: Kegiatan Maulid Nabi 1445 H di Pondok Pesantren"
                                value="{{ old('title') }}" required autofocus>
                            @error('title')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <!-- Category -->
                            <div>
                                <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                                
                                <!-- Hidden input for submission -->
                                <input type="hidden" name="category" id="category-final" value="{{ old('category') }}">

                                <div class="relative group">
                                    <!-- Mode: Select (Default) -->
                                    <div id="category-select-wrapper" class="{{ old('category') && !$categories->contains(old('category')) ? 'hidden' : 'block' }}">
                                        <div class="relative">
                                            <!-- Icon Left -->
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                </svg>
                                            </div>
                                            
                                            <select id="category-select" 
                                                class="w-full rounded-lg @error('category') border-red-500 @else border-gray-300 @enderror bg-white text-gray-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-3 pl-10 pr-12 appearance-none cursor-pointer">
                                                <option value="" disabled {{ !old('category') || (old('category') && !$categories->contains(old('category'))) ? 'selected' : '' }}>Pilih Kategori...</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                @endforeach
                                            </select>

                                            <!-- Chev Down Icon -->
                                            <div class="absolute inset-y-0 right-12 flex items-center pointer-events-none text-gray-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>

                                            <!-- Toggle Button (Add New) -->
                                            <button type="button" id="btn-to-input" class="absolute inset-y-0 right-0 px-3 text-blue-600 hover:text-blue-700 bg-gray-50 hover:bg-blue-50 rounded-r-lg border-l border-gray-300 transition-colors flex items-center justify-center w-12" title="Buat Kategori Baru">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="mt-2 text-xs text-gray-500">Pilih kategori yang sudah ada, atau klik <strong>+</strong> untuk membuat baru.</p>
                                    </div>

                                    <!-- Mode: Input (New) -->
                                    <div id="category-input-wrapper" class="{{ old('category') && !$categories->contains(old('category')) ? 'block' : 'hidden' }}">
                                        <div class="relative">
                                            <!-- Icon Left -->
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-blue-500">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </div>

                                            <input type="text" id="category-input"
                                                class="w-full rounded-lg @error('category') border-red-500 @else border-gray-300 @enderror bg-white text-gray-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-3 pl-10 pr-12"
                                                placeholder="Ketik nama kategori baru..."
                                                value="{{ old('category') && !$categories->contains(old('category')) ? old('category') : '' }}">

                                            <!-- Toggle Button (Cancel/Back to Select) -->
                                            <button type="button" id="btn-to-select" class="absolute inset-y-0 right-0 px-3 text-red-500 hover:text-red-600 bg-gray-50 hover:bg-red-50 rounded-r-lg border-l border-gray-300 transition-colors flex items-center justify-center w-12" title="Batal / Pilih dari Daftar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="mt-2 text-xs text-blue-600">Anda sedang membuat kategori baru. Klik <strong>x</strong> untuk kembali memilih.</p>
                                    </div>
                                </div>

                                @error('category')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div>
                                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Gambar Sampul</label>
                                <div class="flex items-center justify-center w-full">
                                    <label for="image" class="flex flex-col items-center justify-center w-full h-[52px] border border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 hover:border-blue-400 transition-all duration-200 group px-4">
                                        <div class="flex items-center justify-between w-full">
                                            <span class="flex items-center text-gray-500 group-hover:text-blue-600 transition-colors">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span class="text-sm font-medium">Pilih Gambar...</span>
                                            </span>
                                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">Max 2MB</span>
                                        </div>
                                        <input id="image" name="image" type="file" class="hidden" accept="image/*" />
                                    </label>
                                </div>
                                <div id="file-name" class="mt-2 text-sm text-blue-600 font-medium truncate hidden flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span id="file-name-text"></span>
                                </div>
                                @error('image')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="mb-8">
                            <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">Konten Artikel</label>
                            <textarea name="content" id="content" rows="15" 
                                class="w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 font-sans leading-relaxed p-4 placeholder-gray-400" 
                                placeholder="Mulailah menulis cerita Anda di sini..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end pt-6 border-t border-gray-100 gap-4">
                            <a href="{{ route('articles.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-100 transition-all duration-200">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-200 rounded-lg transition-all duration-200 flex items-center shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                Terbitkan Artikel
                            </button>
                        </div>
                    </form>
                    
                    <!-- Script for file input name display & Category Toggle -->
                    <script>
                        // File Input Logic
                        document.getElementById('image').addEventListener('change', function(e) {
                            const fileName = e.target.files[0]?.name;
                            const fileNameContainer = document.getElementById('file-name');
                            const fileNameText = document.getElementById('file-name-text');
                            
                            if (fileName) {
                                fileNameText.textContent = fileName;
                                fileNameContainer.classList.remove('hidden');
                                fileNameContainer.classList.add('flex');
                            } else {
                                fileNameContainer.classList.add('hidden');
                                fileNameContainer.classList.remove('flex');
                            }
                        });

                        // Category Toggle Logic
                        const wrapperSelect = document.getElementById('category-select-wrapper');
                        const wrapperInput = document.getElementById('category-input-wrapper');
                        const select = document.getElementById('category-select');
                        const input = document.getElementById('category-input');
                        const finalInput = document.getElementById('category-final');
                        const btnToInput = document.getElementById('btn-to-input');
                        const btnToSelect = document.getElementById('btn-to-select');

                        function updateFinalValue() {
                            if (!wrapperInput.classList.contains('hidden')) {
                                finalInput.value = input.value;
                            } else {
                                finalInput.value = select.value;
                            }
                        }

                        btnToInput.addEventListener('click', () => {
                            wrapperSelect.classList.add('hidden');
                            wrapperInput.classList.remove('hidden');
                            input.focus();
                            // Optional: Clear input when switching to new mode, or keep old value?
                            // Keeping it allows user to correct typos if they switch back and forth.
                            updateFinalValue();
                        });

                        btnToSelect.addEventListener('click', () => {
                            wrapperInput.classList.add('hidden');
                            wrapperSelect.classList.remove('hidden');
                            select.focus();
                            updateFinalValue();
                        });

                        input.addEventListener('input', updateFinalValue);
                        select.addEventListener('change', updateFinalValue);
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>