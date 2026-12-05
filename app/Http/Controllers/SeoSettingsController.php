<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\SeoSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeoSettingsController extends Controller
{
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keyword' => 'nullable|string|max:500',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $seo = SeoSettings::first();

        $data = [
            'meta_title' => $attributes['meta_title'] ?? '',
            'meta_description' => $attributes['meta_description'] ?? '',
            'meta_keyword' => $attributes['meta_keyword'] ?? '',
        ];

        if ($request->hasFile('og_image')) {
            $path = $request->file('og_image')->store('media', 'public');
            $media = Media::create([
                'src' => $path,
                'featured' => false,
            ]);
            $data['media_id'] = $media->id;

            if ($seo && $seo->media_id) {
                // leave old media; avoid cascade issues
            }
        }

        if ($seo) {
            $seo->update($data);
        } else {
            if (!isset($data['media_id'])) {
                // media_id is required by schema without nullable — create placeholder only if needed
                $media = Media::create(['src' => '', 'featured' => false]);
                $data['media_id'] = $media->id;
            }
            SeoSettings::create($data);
        }

        return back()->with('success', 'SEO settings saved.');
    }
}
