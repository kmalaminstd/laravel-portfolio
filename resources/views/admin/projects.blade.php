@extends('layouts.admin-layout')

@section('content')

<!-- Projects Header / Add Button -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-semibold tracking-tight text-white">Project Management</h2>
        <button type="button" class="bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-medium rounded-xl px-4 py-2 shadow-lg shadow-indigo-600/25 transition-all duration-200 flex items-center gap-2"
                data-bs-toggle="modal" data-bs-target="#projectAddModal">
            <i class="bi bi-plus-lg me-2"></i> Add New Project
        </button>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="bg-zinc-900/80 backdrop-blur-xl border border-zinc-800/80 rounded-2xl p-4 shadow-2xl shadow-black/60">
            <p class="text-zinc-400 text-sm mb-1">Total Projects</p>
            <p class="text-3xl font-bold text-white">{{ $projects->total() }}</p>
        </div>
        <div class="bg-zinc-900/80 backdrop-blur-xl border border-zinc-800/80 rounded-2xl p-4 shadow-2xl shadow-black/60">
            <p class="text-zinc-400 text-sm mb-1">Published</p>
            <p class="text-3xl font-bold text-green-400">{{ $projects->where('status', 'published')->count() }}</p>
        </div>
        <div class="bg-zinc-900/80 backdrop-blur-xl border border-zinc-800/80 rounded-2xl p-4 shadow-2xl shadow-black/60">
            <p class="text-zinc-400 text-sm mb-1">Drafts</p>
            <p class="text-3xl font-bold text-yellow-400">{{ $projects->where('status', 'draft')->count() }}</p>
        </div>
        <div class="bg-zinc-900/80 backdrop-blur-xl border border-zinc-800/80 rounded-2xl p-4 shadow-2xl shadow-black/60">
            <p class="text-zinc-400 text-sm mb-1">Tech Stacks</p>
            <p class="text-3xl font-bold text-indigo-400">{{ count($techStacks) }}</p>
        </div>
    </div>
</div>

<!-- Projects Table -->
<div class="bg-zinc-900/80 backdrop-blur-xl border border-zinc-800/80 rounded-2xl p-6 shadow-2xl shadow-black/60">
    <div class="table-responsive">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-zinc-400 text-xs uppercase">
                    <th class="text-left">Project</th>
                    <th class="text-left">Category</th>
                    <th class="text-left">Tech Stack</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($projects as $project)
                    <tr class="border-y border-zinc-800/30 last:border-0 group">

                        <!-- Project Card Preview Column -->
                        <td class="align-middle">
                            <div class="w-12 h-12 rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0 bg-zinc-950/60">
                                @foreach($project->projectMedia as $med)
                                    @if ($med->media->featured)
                                        <img src="{{ asset('/storage/' . $med->media->src) }}" class="w-full h-full object-cover">
                                    @endif
                                @endforeach
                                @if(!count($project->projectMedia))
                                    <div class="text-zinc-500">No Image</div>
                                @endif
                            </div>
                            <p class="mt-2 text-zinc-200 line-clamp-1">{{ $project->title }}</p>
                        </td>

                        <td class="align-middle text-zinc-400">
                            {{ $project->category ? $project->category->name : 'Uncategorized' }}
                        </td>

                        <td class="align-middle">
                            <div class="flex flex-wrap gap-1">
                                @foreach($project->techStacks as $ts)
                                    <span class="px-2 py-0.5 rounded text-indigo-400 text-xs font-medium bg-indigo-500/10 border border-indigo-500/20">{{ $ts->name }}</span>
                                @endforeach
                            </div>
                        </td>

                        <td class="align-middle">
                            <span class="badge rounded-full bg-{{ $project->status === 'published' ? 'green-600' : 'yellow-600' }}-500/20 text-{{ $project->status === 'published' ? 'green-400' : 'yellow-400' }} border border-{{ $project->status === 'published' ? 'green-600' : 'yellow-600' }}-500/30 text-{{ $project->status === 'published' ? 'green-400' : 'yellow-400' }} capitalize">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>

                        <td class="align-middle text-end">
                            <div class="flex gap-2">
                                <a href="/admin/project/{{ $project->id }}/edit"
                                   class="text-indigo-400 hover:text-indigo-300 transition-colors flex items-center gap-1">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>

                                <form method="POST" action="/admin/project/{{$project->id}}/delete" class="inline">
                                    @csrf
                                    @method("DELETE")
                                    <button type="submit"
                                            class="text-danger hover:text-red-300 transition-colors flex items-center gap-1"
                                            onclick="return confirm('Are you sure you want to delete this project?')">
                                        <i class="bi bi-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <tr class="text-center">
                        <td colspan="5" class="py-3 text-zinc-500 text-xs">
                            <a href="#" type="button" class="btn btn-sm btn-outline-indigo" data-bs-toggle="modal" data-bs-target="#featureModal{{ $project->id }}">Features</a>
                            <a href="#" type="button" class="btn btn-sm btn-outline-indigo" data-bs-toggle="modal" data-bs-target="#processModal{{ $project->id }}">Process</a>
                            <a href="#" type="button" class="btn btn-sm btn-outline-indigo" data-bs-toggle="modal" data-bs-target="#challengeModal{{ $project->id }}">Challenge</a>
                            <a href="#" type="button" class="btn btn-sm btn-outline-indigo" data-bs-toggle="modal" data-bs-target="#imageModal{{ $project->id }}">Image</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-zinc-500">
                            <i class="bi bi-folder text-4xl mb-3 display-block"></i>
                            <p>No projects added yet.</p>
                            <button type="button" class="mt-3 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-medium rounded-xl px-4 py-2 shadow-lg shadow-indigo-600/25 transition-all duration-200"
                                    data-bs-toggle="modal" data-bs-target="#projectAddModal">
                                Add First Project
                            </button>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

<!-- Project Add Modal -->
@push('js')
<script>
    document.addEventListener('DOMContentLoaded', ()=> {
        Jodit.make('#jodit_rich_editor',{
            height: 600,
            colorPickerDefaultTab: "#000"
        })
    });
</script>
@endpush

<!-- Project Add Modal HTML -->
<div class="modal fade" id="projectAddModal" tabindex="-1" aria-labelledby="projectAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="projectAddModalLabel">Add New Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form method="POST" action="/admin/project" enctype="multipart/form-data" class="p-6">
                    @csrf
                    @if ($errors->any())
                        <div class="mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm mb-3">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Project Title</label>
                            <input type="text" name="title" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="e.g., E-Commerce Platform" required>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Category</label>
                            <select name="category_id" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Client</label>
                            <input type="text" name="client" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="Client Name">
                        </div>

                        <div class="col-12">
                            <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Role/Position</label>
                            <input type="text" name="role" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="e.g., Backend Developer">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Timeline</label>
                            <input type="text" name="timeline" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="e.g., 4 Months">
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Status</label>
                            <select name="status" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Live Link (Optional)</label>
                            <input type="url" name="live_link" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="https://...">
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-znc-400 mb-2">GitHub Link (Optional)</label>
                            <input type="url" name="github_link" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="https://github.com/...">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Short Summary</label>
                        <input type="text" name="short_summary" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl pl-3 py-2 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="A brief summary of the project...">
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Detailed Overview</label>
                        <textarea id="jodit_rich_editor" name="description" rows="5" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl p-3 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" placeholder="Full project description, problem & solution..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">Upload Images (Main Thumbnail + Screenshots)</label>
                        <input name="feature_image" class="w-full bg-zinc-950/60 border border-zinc-800 rounded-xl p-2 text-zinc-100 cursor-pointer" type="file" id="formFileMultiple" multiple accept="image/*">
                    </div>

                    <div class="text-end mt-6">
                        <button type="button" class="btn btn-outline-secondary me-2 px-4 py-2 rounded-xl text-zinc-300 border-zinc-600 hover:border-zinc-400 transition-colors" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-6 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-medium shadow-lg shadow-indigo-600/25 transition-all duration-200">
                            Save Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    // Initialize Jodit editor after DOMContentLoaded is already handled in main layout
    // Jodit.make('#jodit_rich_editor',{
    //     height: 600,
    //     colorPickerDefaultTab: "#000"
    // });
</script>
@endpush
