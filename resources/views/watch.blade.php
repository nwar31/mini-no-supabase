<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $video->title }} - Mini Cloud</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                html.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen p-4 sm:p-8 transition-colors duration-300">
    
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            @auth
                <a href="{{ route('dashboard') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:underline flex items-center gap-2">
                    &larr; Kembali ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="text-indigo-600 dark:text-indigo-400 font-medium hover:underline flex items-center gap-2">
                    &larr; Login Mini Cloud
                </a>
            @endauth

        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700 transition-colors duration-300">
            
            <video controls class="w-full aspect-video bg-black outline-none">
                <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
                Browser Anda tidak mendukung tag video.
            </video>

            <div class="p-6 sm:p-8">
                <h1 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">{{ $video->title }}</h1>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-6 gap-4">
                    <span>{{ $video->views }} x Ditonton • Diunggah pada {{ $video->created_at->format('d M Y') }}</span>
                    
                    <div class="flex gap-4">
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link disalin ke clipboard!')" class="text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 font-semibold">
                            📋 Copy Link
                        </button>
                        <a href="{{ route('video.download', $video->id) }}" class="text-emerald-600 dark:text-emerald-400 hover:underline flex items-center gap-1 font-semibold">
                            ⬇️ Download
                        </a>
                    </div>
                </div>

                @if($video->description)
                    <div class="mt-2 border-t border-gray-100 dark:border-gray-700 pt-6">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Deskripsi</h3>
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap leading-relaxed">{{ $video->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</body>
</html>