<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex items-center gap-4 mb-6 px-4 sm:px-0">
                <a href="{{ route('dashboard') }}" class="p-2 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-gray-600 dark:text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Upload Video Baru</h1>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
                <div class="p-6 sm:p-8">
                    
                    <form action="{{ route('video.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="uploadForm">
                        @csrf

                        <div id="dropzone" class="border-2 border-dashed rounded-2xl p-8 flex flex-col items-center justify-center text-center transition-colors cursor-pointer border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900/50 hover:bg-gray-100 dark:hover:bg-gray-800" onclick="document.getElementById('video_file').click()">
                            
                            <input type="file" name="video" id="video_file" accept="video/mp4,video/quicktime" class="hidden" required onchange="handleFileChange(event)">
                            
                            <div id="upload-prompt">
                                <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 text-gray-500 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Pilih atau Tarik Video ke Sini</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Mendukung format .MP4 dan .MOV (Maks. 100MB)</p>
                                <span class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium shadow-sm hover:bg-indigo-700 transition-colors pointer-events-none">Pilih File</span>
                            </div>

                            <div id="file-info" class="hidden flex-col items-center w-full">
                                <div class="w-16 h-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center mx-auto mb-4 border border-indigo-200 dark:border-indigo-800">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <h3 id="file-name" class="text-lg font-semibold text-gray-900 dark:text-white break-all max-w-md">nama_file.mp4</h3>
                                <p id="file-size" class="text-sm text-gray-500 dark:text-gray-400 mt-1">0 MB</p>
                                <button type="button" onclick="resetFile(event)" class="mt-4 text-sm text-red-500 hover:underline">Ganti File</button>
                            </div>
                        </div>
                        @error('video') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                        <div>
                            <x-input-label for="title" value="Judul Video *" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required placeholder="Masukkan judul video..." />
                            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <x-input-label for="description" value="Deskripsi (Opsional)" />
                            <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" placeholder="Tambahkan deskripsi tentang video ini...">{{ old('description') }}</textarea>
                            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-lg border border-gray-200 dark:border-gray-700 transition-colors">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900 dark:text-white flex items-center gap-2">
                                    Status Privasi
                                </h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" id="privacy-text">
                                    Hanya Anda yang dapat melihat video ini di dashboard.
                                </p>
                            </div>
                            
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_public" id="is_public" class="sr-only peer" onchange="togglePrivacyText()">
                                <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>

                        <div class="pt-4 flex justify-end gap-3 border-t border-gray-100 dark:border-gray-700">
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-gray-600 dark:text-gray-300 font-medium hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                                Batal
                            </a>
                            <x-primary-button class="gap-2 px-6 py-2.5" id="submit-btn" disabled>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Upload Sekarang
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('video_file');
        const promptDiv = document.getElementById('upload-prompt');
        const infoDiv = document.getElementById('file-info');
        const titleInput = document.getElementById('title');
        const submitBtn = document.getElementById('submit-btn');

        // Drag & Drop Events
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            dropzone.classList.add('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
            dropzone.classList.remove('border-gray-300', 'dark:border-gray-600');
        }

        function unhighlight() {
            dropzone.classList.remove('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
            dropzone.classList.add('border-gray-300', 'dark:border-gray-600');
        }

        dropzone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files; // Assign dropped file to input
                handleFileChange({ target: fileInput });
            }
        }

        function handleFileChange(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi tipe file
                if (file.type === 'video/mp4' || file.type === 'video/quicktime' || file.name.endsWith('.mov')) {
                    // Tampilkan info file
                    document.getElementById('file-name').textContent = file.name;
                    document.getElementById('file-size').textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                    
                    promptDiv.classList.add('hidden');
                    infoDiv.classList.remove('hidden');
                    infoDiv.classList.add('flex');
                    submitBtn.removeAttribute('disabled');

                    // Otomatis isi judul dari nama file jika masih kosong
                    if (!titleInput.value) {
                        let nameWithoutExt = file.name.split('.').slice(0, -1).join('.');
                        titleInput.value = nameWithoutExt;
                    }
                } else {
                    alert('Hanya format MP4 atau MOV yang diperbolehkan!');
                    resetFile(e);
                }
            }
        }

        function resetFile(e) {
            e.stopPropagation(); // Mencegah klik tembus ke div dropzone
            fileInput.value = '';
            titleInput.value = '';
            promptDiv.classList.remove('hidden');
            infoDiv.classList.add('hidden');
            infoDiv.classList.remove('flex');
            submitBtn.setAttribute('disabled', 'true');
        }

        function togglePrivacyText() {
            const isPublic = document.getElementById('is_public').checked;
            const textEl = document.getElementById('privacy-text');
            if(isPublic) {
                textEl.textContent = 'Siapa saja yang memiliki link dapat menonton video ini.';
            } else {
                textEl.textContent = 'Hanya Anda yang dapat melihat video ini di dashboard.';
            }
        }
    </script>
</x-app-layout>