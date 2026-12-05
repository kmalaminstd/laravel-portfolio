<?php

namespace App\Http\Controllers;

use App\Models\TechStack;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TechStackController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:500',
        ]);

        TechStack::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'slug' => Str::slug($request->name),
        ]);

        return back()->with('success', 'Tech stack created.');
    }

    public function edit(TechStack $techstack)
    {
        $pageTitle = 'Edit Tech Stack';
        $breadcrumbs = [
            ['label' => 'Tech Stack', 'url' => url('/admin/tech-stack')],
            ['label' => $techstack->name],
        ];

        return view('admin.tech-stack-edit', compact('techstack', 'pageTitle', 'breadcrumbs'));
    }

    public function update(TechStack $techstack, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:500',
        ]);

        $techstack->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'slug' => Str::slug($request->name),
        ]);

        return redirect('/admin/tech-stack')->with('success', 'Tech stack updated.');
    }

    public function delete(TechStack $techstack)
    {
        $techstack->delete();

        return back()->with('success', 'Tech stack deleted.');
    }
}
