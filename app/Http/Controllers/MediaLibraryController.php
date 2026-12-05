<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaLibraryController extends Controller
{
    /**
     * Display the media library.
     */
    public function index(Request $request)
    {
        $query = Media::query();

        // Search by filename
        if ($request->filled('search')) {
            $query->where('src', 'like', '%' . $request->search . '%');
        }

        // Filter by type (image/video/document)
        if ($request->filled('type')) {
            $query->whereHasMorph('mediable', ['*'], function ($q) use ($request) {
                // We'll filter by mime type on the file itself
            });
        }

        $media = $query->latest()->paginate(20)->withQueryString();

        return view('admin.media-library', [
            'media' => $media,
            'pageTitle' => 'Media Library',
            'breadcrumbs' => [['label' => 'Resources'], ['label' => 'Media Library']],
        ]);
    }

    /**
     * Upload files to the media library.
     */
    public function store(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|max:10240', // 10MB max
        ]);

        $uploadedFiles = [];

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $filename = Str::uuid() . '.' . $extension;

            // Store in media library folder
            $path = $file->storeAs(
                'media-library',
                $filename,
                'public'
            );

            $media = Media::create([
                'src' => $path,
                'featured' => false,
            ]);

            $uploadedFiles[] = [
                'id' => $media->id,
                'path' => $path,
                'url' => asset('storage/' . $path),
                'original_name' => $originalName,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => count($uploadedFiles) . ' file(s) uploaded successfully',
                'files' => $uploadedFiles,
            ], 200);
        }

        return back()->with('success', count($uploadedFiles) . ' file(s) uploaded successfully');
    }

    /**
     * Delete a media file from the library.
     */
    public function destroy(Media $media)
    {
        // Delete file from storage
        if (Storage::disk('public')->exists($media->src)) {
            Storage::disk('public')->delete($media->src);
        }

        // Check if media is used by any project before deleting
        $projectMediaCount = \App\Models\ProjectMedia::where('media_id', $media->id)->count();
        $myInfoCount = \App\Models\MyInfo::where('media_id', $media->id)->count();

        if ($projectMediaCount > 0 || $myInfoCount > 0) {
            return back()->with('error', 'Cannot delete: this file is currently in use by projects or profile.');
        }

        $media->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'File deleted successfully',
            ]);
        }

        return back()->with('success', 'File deleted successfully');
    }
}