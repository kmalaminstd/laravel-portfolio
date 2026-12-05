<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::ordered()->paginate(10);

        return view('admin.educations.index', [
            'educations' => $educations,
            'pageTitle' => 'Education',
            'breadcrumbs' => [['label' => 'Education']],
        ]);
    }

    public function create()
    {
        return view('admin.educations.create', [
            'pageTitle' => 'Add Education',
            'breadcrumbs' => [
                ['label' => 'Education', 'url' => url('/admin/education')],
                ['label' => 'Create'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->normalize($data, $request);

        if ($request->hasFile('institution_logo')) {
            $data['institution_logo'] = $request->file('institution_logo')->store('educations', 'public');
        }

        Education::create($data);

        return back()->with('success', 'Education created.');
    }

    public function edit(Education $education)
    {
        return view('admin.educations.edit', [
            'education' => $education,
            'pageTitle' => 'Edit Education',
            'breadcrumbs' => [
                ['label' => 'Education', 'url' => url('/admin/education')],
                ['label' => $education->institution],
            ],
        ]);
    }

    public function update(Request $request, Education $education)
    {
        $data = $this->validated($request);
        $data = $this->normalize($data, $request);

        if ($request->hasFile('institution_logo')) {
            if ($education->institution_logo) {
                Storage::disk('public')->delete($education->institution_logo);
            }
            $data['institution_logo'] = $request->file('institution_logo')->store('educations', 'public');
        }

        $education->update($data);

        return redirect('/admin/education')->with('success', 'Education updated.');
    }

    public function destroy(Education $education)
    {
        if ($education->institution_logo) {
            Storage::disk('public')->delete($education->institution_logo);
        }
        $education->delete();

        return back()->with('success', 'Education deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'nullable|boolean',
            'description' => 'nullable|string',
            'institution_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'display_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);
    }

    private function normalize(array $data, Request $request): array
    {
        $data['is_current'] = $request->boolean('is_current');
        $data['is_published'] = $request->boolean('is_published');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        if ($data['is_current']) {
            $data['end_date'] = null;
        }
        return $data;
    }
}
