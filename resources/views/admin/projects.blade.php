@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Projects</h1>
        <p>Manage portfolio projects, media, and related details</p>
    </div>
    <div class="page-header-actions">
        <button type="button" class="btn btn-primary-admin" data-bs-toggle="modal" data-bs-target="#projectAddModal">
            <i class="ph ph-plus-circle"></i> Add Project
        </button>
    </div>
</div>

{{-- Filters --}}
<div class="admin-card mb-4">
    <div class="admin-card-body py-3">
        <form method="GET" action="{{ url('/admin/project') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label-admin">Search</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-admin" placeholder="Title, client, summary...">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label-admin">Status</label>
                <select name="status" class="form-select form-select-admin">
                    <option value="">All statuses</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label-admin">Category</label>
                <select name="category_id" class="form-select form-select-admin">
                    <option value="">All categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-admin flex-grow-1">
                    <i class="ph ph-funnel"></i> Filter
                </button>
                @if(request()->hasAny(['q', 'status', 'category_id']))
                    <a href="{{ url('/admin/project') }}" class="btn btn-outline-admin" title="Clear">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Total</p>
                        <h2 class="stat-value fw-bold mb-0">{{ $projects->total() }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-folder-open fs-3 text-primary"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">All portfolio projects</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Published</p>
                        <h2 class="stat-value fw-bold mb-0 text-success">{{ $publishedCount }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-check-circle fs-3 text-success"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">Live on portfolio</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Drafts</p>
                        <h2 class="stat-value fw-bold mb-0 text-warning">{{ $draftCount }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-file-dashed fs-3 text-warning"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">Pending review</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Tech Stacks</p>
                        <h2 class="stat-value fw-bold mb-0">{{ count($techStacks) }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-code fs-3 text-secondary"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">Available tech stacks</p>
            </div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">All Projects</h2>
            <p class="admin-card-subtable">{{ $projects->total() }} project{{ $projects->total() === 1 ? '' : 's' }}</p>
        </div>
    </div>
    <div class="admin-card-body p-0">
        @if($projects->isEmpty())
            <x-admin.empty-state
                icon="ph-folder-open"
                title="No projects yet"
                description="Create your first project to showcase your work on the public portfolio."
            >
                <x-slot:action>
                    <button type="button" class="btn btn-primary-admin" data-bs-toggle="modal" data-bs-target="#projectAddModal">
                        <i class="ph ph-plus-circle"></i> Add Project
                    </button>
                </x-slot:action>
            </x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table table-admin align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Project</th>
                            <th>Category</th>
                            <th>Technologies</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            @php
                                $featured = $project->projectMedia->first(fn ($pm) => $pm->media && $pm->media->featured)
                                    ?? $project->projectMedia->first();
                                $thumbSrc = $featured?->media?->src;
                            @endphp
                            <tr>
                                <td>
                                    @if($thumbSrc)
                                        <img src="{{ asset('storage/' . $thumbSrc) }}"
                                             alt=""
                                             width="56"
                                             height="42"
                                             class="rounded"
                                             style="object-fit: cover;">
                                    @else
                                        <div class="rounded d-flex align-items-center justify-content-center"
                                             style="width:56px;height:42px;background:var(--primary-soft);color:var(--primary);">
                                            <i class="ph ph-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $project->title }}</span>
                                    @if($project->client)
                                        <div class="small text-secondary">{{ $project->client }}</div>
                                    @endif
                                </td>
                                <td class="text-secondary">{{ $project->category->name ?? '—' }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse($project->techStacks as $ts)
                                            <span class="badge-status" style="background:var(--primary-soft);color:var(--primary);">{{ $ts->name }}</span>
                                        @empty
                                            <span class="text-muted small">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td>
                                    @if($project->status)
                                        <span class="badge-status published">Published</span>
                                    @else
                                        <span class="badge-status draft">Draft</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ url('/admin/project/' . $project->id . '/edit') }}"
                                           class="btn btn-icon"
                                           title="Edit">
                                            <i class="ph ph-pencil-simple"></i>
                                        </a>
                                        <form method="POST"
                                              action="{{ url('/admin/project/' . $project->id . '/delete') }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this project? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon danger" title="Delete">
                                                <i class="ph ph-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($projects->hasPages())
                <div class="p-3 border-top">
                    {{ $projects->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- Add Project Modal --}}
<div class="modal fade" id="projectAddModal" tabindex="-1" aria-labelledby="projectAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: var(--radius-lg); border: 1px solid var(--card-border);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-heading fw-bold" id="projectAddModalLabel">Add New Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ url('/admin/project') }}" enctype="multipart/form-data" id="projectCreateForm">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-admin">Project Title</label>
                            <input type="text" name="title" class="form-control form-control-admin" placeholder="e.g. E-Commerce Platform" required value="{{ old('title') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Category</label>
                            <select name="category_id" class="form-select form-select-admin" required>
                                <option value="">Select category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Client</label>
                            <input type="text" name="client" class="form-control form-control-admin" placeholder="Client name" value="{{ old('client') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Role</label>
                            <input type="text" name="role" class="form-control form-control-admin" placeholder="e.g. Full-stack Developer" value="{{ old('role') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Timeline</label>
                            <input type="text" name="timeline" class="form-control form-control-admin" placeholder="e.g. 3 months" value="{{ old('timeline') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Status</label>
                            <select name="status" class="form-select form-select-admin">
                                <option value="published" @selected(old('status', 'published') === 'published')>Published</option>
                                <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Live Link</label>
                            <input type="url" name="live_link" class="form-control form-control-admin" placeholder="https://..." value="{{ old('live_link') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">GitHub Link</label>
                            <input type="url" name="github_link" class="form-control form-control-admin" placeholder="https://github.com/..." value="{{ old('github_link') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Tech Stacks</label>
                            <div class="d-flex flex-wrap gap-3">
                                @forelse($techStacks as $tech)
                                    <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                                        <input type="checkbox" name="tech_id[]" value="{{ $tech->id }}" class="form-check-input"
                                            @checked(is_array(old('tech_id')) && in_array($tech->id, old('tech_id')))>
                                        <span class="small">{{ $tech->name }}</span>
                                    </label>
                                @empty
                                    <span class="text-muted small">No tech stacks yet. Add them under Tech Stack.</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Short Summary</label>
                            <input type="text" name="short_summary" class="form-control form-control-admin" placeholder="Brief summary" value="{{ old('short_summary') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Description</label>
                            <textarea id="jodit_rich_editor" name="description" rows="6" class="form-control form-control-admin">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Feature image</label>
                            <input type="file" name="feature_image" class="form-control form-control-admin" accept="image/jpeg,image/png,image/webp">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                        <button type="button" class="btn btn-outline-admin" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-admin">
                            <i class="ph ph-floppy-disk"></i> Save Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Jodit !== 'undefined' && document.getElementById('jodit_rich_editor')) {
        Jodit.make('#jodit_rich_editor', {
            height: 320,
            toolbarAdaptive: true,
            buttons: [
                'bold', 'italic', 'underline', 'strikethrough',
                'ul', 'ol', '|',
                'h2', 'h3', 'p', '|',
                'link', '|',
                'source', '|',
                'undo', 'redo'
            ]
        });
    }
});
</script>
@endpush