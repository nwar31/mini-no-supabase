<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 px-4 sm:px-0 gap-4">
                
                <div class="flex items-center gap-3">
                    <button onclick="toggleTheme()" class="p-2.5 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" title="Toggle Tema">
                        🌓
                    </button>
                    <a href="{{ route('video.upload') }}" class="flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium shadow-md transition-all">
                        + Upload Video
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 px-4 py-3 rounded-lg mx-4 sm:mx-0">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 px-4 sm:px-0">
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/50 transition-colors">
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Video</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $videos->count() }}</h3>
                </div>
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/50 transition-colors">
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Kapasitas Terpakai</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($totalSize / 1048576, 2) }} MB</h3>
                </div>
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/50 transition-colors">
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Link Publik</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalPublic }}</h3>
                </div>
            </div>

            <div class="px-4 sm:px-0">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Video Tersimpan</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse ($videos as $video)
                        <div class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700/50 flex flex-col group transition-colors">
                            <div class="relative aspect-video bg-gray-900 flex items-center justify-center">
                                <a href="{{ route('video.watch', $video->slug) }}" class="text-white/70 group-hover:text-white group-hover:scale-110 transition-all z-10">
                                    ▶️ Tonton
                                </a>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute top-2 left-2 px-2 py-1 bg-black/60 rounded text-xs text-white">
                                    {{ $video->is_public ? '🌎 Publik' : '🔒 Privat' }}
                                </div>
                            </div>
                            <div class="p-4 flex-grow flex flex-col">
                                <h3 class="font-semibold text-gray-900 dark:text-white truncate mb-1" title="{{ $video->title }}">{{ $video->title }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">{{ $video->views }} Views</p>
                                
                                <div class="flex justify-between items-center mt-auto pt-3 border-t border-gray-100 dark:border-gray-700">
                                    <form action="{{ route('video.toggle', $video->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                            Ubah Privasi
                                        </button>
                                        <button onclick="navigator.clipboard.writeText('{{ route('video.watch', $video->slug) }}'); alert('Link berhasil disalin!')" class="text-sm text-emerald-600 dark:text-emerald-400 hover:underline font-medium">
                                             Copy Link
                                        </button>
                                    </form>
                                    <form action="{{ route('video.destroy', $video->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-sm text-red-500 hover:underline" onclick="return confirm('Yakin ingin menghapus video ini beserta filenya?')">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center bg-white dark:bg-slate-800 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
                            <p class="text-gray-500 dark:text-gray-400 mb-2">Belum ada video.</p>
                            <a href="{{ route('video.upload') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:underline">Mulai unggah sekarang</a>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>