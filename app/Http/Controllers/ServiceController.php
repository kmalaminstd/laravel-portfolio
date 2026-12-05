<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::ordered()->paginate(10);

        return view('admin.services.index', [
            'services' => $services,
            'pageTitle' => 'Services',
            'breadcrumbs' => [['label' => 'Services']],
        ]);
    }

    public function create()
    {
        return view('admin.services.create', [
            'pageTitle' => 'Add Service',
            'breadcrumbs' => [
                ['label' => 'Services', 'url' => url('/admin/service')],
                ['label' => 'Create'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Service::makeSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        Service::create($data);

        return back()->with('success', 'Service created.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', [
            'service' => $service,
            'pageTitle' => 'Edit Service',
            'breadcrumbs' => [
                ['label' => 'Services', 'url' => url('/admin/service')],
                ['label' => $service->title],
            ],
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request);
        $data['slug'] = Service::makeSlug($data['title'], $service->id);
        $data['is_published'] = $request->boolean('is_published');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return redirect('/admin/service')->with('success', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();

        return back()->with('success', 'Service deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'full_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'display_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);
    }
}
