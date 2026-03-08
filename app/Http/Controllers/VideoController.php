<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VideoController extends Controller
{
    public function index(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        
        $videos = $user->videos()->latest()->get();
        $totalSize = $videos->sum('file_size');
        $totalPublic = $videos->where('is_public', true)->count();

        return view('dashboard', compact('videos', 'totalSize', 'totalPublic'));
    }

    public function create(): View
    {
        return view('upload');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|mimes:mp4,mov,qt|max:102400', // Maks 100MB
        ]);

        $file = $request->file('video');
        $path = $file->store('videos', 'public');
        
        // Generate Unique Slug (misal: abc123xy)
        $slug = Str::random(8);
        while(Video::where('slug', $slug)->exists()) {
            $slug = Str::random(8);
        }

        Video::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'slug' => $slug,
            'file_size' => $file->getSize(),
            'is_public' => $request->has('is_public'),
        ]);

        return redirect()->route('dashboard')->with('success', 'Video berhasil diunggah!');
    }

    public function watch($slug): View
    {
        $video = Video::where('slug', $slug)->firstOrFail();

        // Jika video private, pastikan yang melihat adalah pemiliknya
        if (!$video->is_public && Auth::id() !== $video->user_id) {
            abort(403, 'Video ini bersifat privat.');
        }

        // Tambah view (Bisa dioptimasi dengan Session agar tidak terus bertambah saat direfresh)
        $video->increment('views');

        return view('watch', compact('video'));
    }

    public function togglePrivacy(Request $request, $id): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        
        $video = $user->videos()->findOrFail($id);
        $video->update(['is_public' => !$video->is_public]);
        
        return back()->with('success', 'Status privasi diubah!');
    }

    public function destroy(Request $request, $id): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        
        $video = $user->videos()->findOrFail($id);
        
        // Hapus file fisik dari storage
        Storage::disk('public')->delete($video->file_path);
        
        // Hapus data dari database
        $video->delete();

        return back()->with('success', 'Video berhasil dihapus!');
    }

    public function download($id): BinaryFileResponse
    {
        $video = Video::findOrFail($id);
        
        // Cek akses download
        if (!$video->is_public && Auth::id() !== $video->user_id) {
            abort(403);
        }

        // Gunakan response()->download agar VS Code tidak error dan lebih dinamis
        $filePath = storage_path('app/public/' . $video->file_path);
        
        // Ambil ekstensi file asli, jika tidak terbaca set default ke mp4
        $extension = pathinfo($filePath, PATHINFO_EXTENSION) ?: 'mp4';

        return response()->download($filePath, $video->slug . '.' . $extension);
    }
}