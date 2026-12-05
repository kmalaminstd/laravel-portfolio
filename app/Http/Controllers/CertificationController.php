<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::ordered()->paginate(10);

        return view('admin.certifications.index', [
            'certifications' => $certifications,
            'pageTitle' => 'Certifications',
            'breadcrumbs' => [['label' => 'Certifications']],
        ]);
    }

    public function create()
    {
        return view('admin.certifications.create', [
            'pageTitle' => 'Add Certification',
            'breadcrumbs' => [
                ['label' => 'Certifications', 'url' => url('/admin/certification')],
                ['label' => 'Create'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->normalize($data, $request);

        if ($request->hasFile('certificate_file')) {
            $data['certificate_file'] = $request->file('certificate_file')->store('certifications', 'public');
        }

        Certification::create($data);

        return back()->with('success', 'Certification created.');
    }

    public function edit(Certification $certification)
    {
        return view('admin.certifications.edit', [
            'certification' => $certification,
            'pageTitle' => 'Edit Certification',
            'breadcrumbs' => [
                ['label' => 'Certifications', 'url' => url('/admin/certification')],
                ['label' => $certification->name],
            ],
        ]);
    }

    public function update(Request $request, Certification $certification)
    {
        $data = $this->validated($request);
        $data = $this->normalize($data, $request);

        if ($request->hasFile('certificate_file')) {
            if ($certification->certificate_file) {
                Storage::disk('public')->delete($certification->certificate_file);
            }
            $data['certificate_file'] = $request->file('certificate_file')->store('certifications', 'public');
        }

        $certification->update($data);

        return redirect('/admin/certification')->with('success', 'Certification updated.');
    }

    public function destroy(Certification $certification)
    {
        if ($certification->certificate_file) {
            Storage::disk('public')->delete($certification->certificate_file);
        }
        $certification->delete();

        return back()->with('success', 'Certification deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'issuing_organization' => 'required|string|max:255',
            'issue_date' => 'nullable|date',
            'expiration_date' => 'nullable|date|after_or_equal:issue_date',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'certificate_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);
    }

    private function normalize(array $data, Request $request): array
    {
        $data['is_published'] = $request->boolean('is_published');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        return $data;
    }
}
