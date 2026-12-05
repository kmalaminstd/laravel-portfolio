<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    /**
     * Display social links.
     */
    public function index()
    {
        $socialLinks = SocialLink::paginate(15);

        return view('admin.social-links', [
            'socialLinks' => $socialLinks,
            'pageTitle' => 'Social Links',
            'breadcrumbs' => [['label' => 'Settings'], ['label' => 'Social Links']],
        ]);
    }

    /**
     * Store a new social link.
     */
    public function store(Request $request)
    {
        $request->validate([
            'platform' => 'required|string|max:50',
            'label' => 'required|string|max:100',
            'url' => 'required|url|max:500',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        SocialLink::create($request->all());

        return back()->with('success', 'Social link added successfully.');
    }

    /**
     * Show the edit form.
     */
    public function edit(SocialLink $socialLink)
    {
        return view('admin.social-links-edit', [
            'socialLink' => $socialLink,
            'pageTitle' => 'Edit Social Link',
            'breadcrumbs' => [['label' => 'Settings', 'url' => url('/admin/social-links')], ['label' => 'Social Links'], ['label' => 'Edit']],
        ]);
    }

    /**
     * Update a social link.
     */
    public function update(Request $request, SocialLink $socialLink)
    {
    
        if($request->is_active === "on"){
            $request['is_active'] = true;
        }else{
            $request['is_active'] = false;
        }

        $request->validate([
            'platform' => 'required|string|max:50',
            'label' => 'required|string|max:100',
            'url' => 'required|url|max:500',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        

        $socialLink->update($request->all());

        return back()->with('success', 'Social link updated successfully.');
    }

    /**
     * Delete a social link.
     */
    public function destroy(SocialLink $socialLink)
    {
        $socialLink->delete();

        return back()->with('success', 'Social link deleted successfully.');
    }
}