<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Project;
use App\Models\ProjectMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Store uploaded media files via drag-and-drop.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|image|mimes:jpg,jpeg,png,webp,gif|max:5120', // 5MB max
            'project_id' => 'required|integer|exists:projects,id',
        ]);

        $projectId = $request->input('project_id');
        $project = Project::findOrFail($projectId);
        $uploadedFiles = [];

        foreach ($request->file('files') as $file) {
            // Generate a unique filename to avoid conflicts
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $filename = Str::uuid() . '.' . $extension;

            // Store file in storage/app/public/projects/{project_id}/
            $path = $file->storeAs(
                "projects/{$projectId}",
                $filename,
                'public'
            );

            // Create media record
            $media = Media::create([
                'src' => $path,
                'featured' => false,
            ]);

            // Attach to project
            $projectMedia = ProjectMedia::create([
                'project_id' => $project->id,
                'media_id' => $media->id,
            ]);

            $uploadedFiles[] = [
                'id' => $projectMedia->id,
                'media_id' => $media->id,
                'path' => $path,
                'url' => asset('storage/' . $path),
                'original_name' => $originalName,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        }

        return response()->json([
            'success' => true,
            'message' => count($uploadedFiles) . ' file(s) uploaded successfully',
            'files' => $uploadedFiles,
        ], 200);
    }

    /**
     * Delete a project media file
     */
    public function destroy(ProjectMedia $projectMedia)
    {
        // Delete file from storage
        if ($projectMedia->media && Storage::disk('public')->exists($projectMedia->media->src)) {
            Storage::disk('public')->delete($projectMedia->media->src);
        }

        // Delete media record
        if ($projectMedia->media) {
            $projectMedia->media->delete();
        }

        $projectMedia->delete();

        return response()->json([
            'success' => true,
            'message' => 'File deleted successfully',
        ]);
    }
}