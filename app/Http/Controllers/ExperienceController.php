<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::ordered()->paginate(10);

        return view('admin.experiences.index', [
            'experiences' => $experiences,
            'pageTitle' => 'Experience',
            'breadcrumbs' => [['label' => 'Experience']],
        ]);
    }

    public function create()
    {
        return view('admin.experiences.create', [
            'pageTitle' => 'Add Experience',
            'breadcrumbs' => [
                ['label' => 'Experience', 'url' => url('/admin/experience')],
                ['label' => 'Create'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->normalize($data, $request);

        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')->store('experiences', 'public');
        }

        Experience::create($data);

        return back()->with('success', 'Experience created.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', [
            'experience' => $experience,
            'pageTitle' => 'Edit Experience',
            'breadcrumbs' => [
                ['label' => 'Experience', 'url' => url('/admin/experience')],
                ['label' => $experience->company_name],
            ],
        ]);
    }

    public function update(Request $request, Experience $experience)
    {
        $data = $this->validated($request);
        $data = $this->normalize($data, $request);

        if ($request->hasFile('company_logo')) {
            if ($experience->company_logo) {
                Storage::disk('public')->delete($experience->company_logo);
            }
            $data['company_logo'] = $request->file('company_logo')->store('experiences', 'public');
        }

        $experience->update($data);

        return redirect('/admin/experience')->with('success', 'Experience updated.');
    }

    public function destroy(Experience $experience)
    {
        if ($experience->company_logo) {
            Storage::disk('public')->delete($experience->company_logo);
        }
        $experience->delete();

        return back()->with('success', 'Experience deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'employment_type' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'nullable|boolean',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'responsibilities' => 'nullable|string',
            'technologies' => 'nullable|string',
            'company_website' => 'nullable|url|max:255',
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

        // Store responsibilities as JSON lines
        if (!empty($data['responsibilities'])) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['responsibilities']))));
            $data['responsibilities'] = json_encode($lines);
        }

        if (!empty($data['technologies'])) {
            $techs = array_values(array_filter(array_map('trim', explode(',', $data['technologies']))));
            $data['technologies'] = json_encode($techs);
        }

        return $data;
    }
}
