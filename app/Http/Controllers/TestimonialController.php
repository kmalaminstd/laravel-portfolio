<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::ordered()->paginate(10);

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'pageTitle' => 'Testimonials',
            'breadcrumbs' => [['label' => 'Testimonials']],
        ]);
    }

    public function create()
    {
        return view('admin.testimonials.create', [
            'pageTitle' => 'Add Testimonial',
            'breadcrumbs' => [
                ['label' => 'Testimonials', 'url' => url('/admin/testimonial')],
                ['label' => 'Create'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $data['rating'] = max(1, min(5, (int) ($data['rating'] ?? 5)));

        if ($request->hasFile('client_image')) {
            $data['client_image'] = $request->file('client_image')->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return back()->with('success', 'Testimonial created.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', [
            'testimonial' => $testimonial,
            'pageTitle' => 'Edit Testimonial',
            'breadcrumbs' => [
                ['label' => 'Testimonials', 'url' => url('/admin/testimonial')],
                ['label' => $testimonial->client_name],
            ],
        ]);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $this->validated($request);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $data['rating'] = max(1, min(5, (int) ($data['rating'] ?? 5)));

        if ($request->hasFile('client_image')) {
            if ($testimonial->client_image) {
                Storage::disk('public')->delete($testimonial->client_image);
            }
            $data['client_image'] = $request->file('client_image')->store('testimonials', 'public');
        }

        $testimonial->update($data);

        return redirect('/admin/testimonial')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->client_image) {
            Storage::disk('public')->delete($testimonial->client_image);
        }
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_name' => 'required|string|max:255',
            'client_designation' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'client_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'content' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_featured' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);
    }
}
