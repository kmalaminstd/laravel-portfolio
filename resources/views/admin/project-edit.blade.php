@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Edit Project</h1>
        <p>{{ $project->title }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/project') }}" class="btn btn-outline-admin">
            <i class="ph ph-arrow-left"></i> Back to list
        </a>
        @if($project->status && $project->live_link)
            <a href="{{ $project->live_link }}" target="_blank" class="btn btn-outline-admin">
                <i class="ph ph-arrow-square-out"></i> Live site
            </a>
        @endif
    </div>
</div>

{{-- Main project form --}}
<form method="POST" action="{{ url('/admin/project/' . $project->id . '/update') }}" enctype="multipart/form-data" id="projectForm">
    @csrf
    @method('PATCH')

    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Basic information</h2>
        </div>
        <div class="admin-card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label-admin">Project title</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}" class="form-control form-control-admin" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-admin">Category</label>
                    <select name="category_id" class="form-select form-select-admin" required>
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $project->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Client</label>
                    <input type="text" name="client" value="{{ old('client', $project->client) }}" class="form-control form-control-admin">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Role</label>
                    <input type="text" name="role" value="{{ old('role', $project->role) }}" class="form-control form-control-admin" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Timeline</label>
                    <input type="text" name="timeline" value="{{ old('timeline', $project->timeline) }}" class="form-control form-control-admin">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Status</label>
                    <select name="status" class="form-select form-select-admin">
                        <option value="published" @selected(old('status', $project->status ? 'published' : 'draft') === 'published')>Published</option>
                        <option value="draft" @selected(old('status', $project->status ? 'published' : 'draft') === 'draft')>Draft</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Live link</label>
                    <input type="url" name="live_link" value="{{ old('live_link', $project->live_link) }}" class="form-control form-control-admin" placeholder="https://">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">GitHub link</label>
                    <input type="url" name="github_link" value="{{ old('github_link', $project->github_link) }}" class="form-control form-control-admin" placeholder="https://github.com/">
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Tech stacks</label>
                    <div class="d-flex flex-wrap gap-3">
                        @forelse($techStacks as $tech)
                            <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input type="checkbox" name="tech_id[]" value="{{ $tech->id }}" class="form-check-input"
                                    @checked($project->techStacks->contains('id', $tech->id) || (is_array(old('tech_id')) && in_array($tech->id, old('tech_id'))))>
                                <span class="small">{{ $tech->name }}</span>
                            </label>
                        @empty
                            <span class="text-secondary small">No tech stacks defined yet.</span>
                        @endforelse
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Short summary</label>
                    <input type="text" name="short_summary" value="{{ old('short_summary', $project->short_summary) }}" class="form-control form-control-admin" required>
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Description</label>
                    <textarea id="jodit_rich_editor" name="description" rows="6" class="form-control form-control-admin">{{ old('description', $project->description) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Featured thumbnail</label>
                    @php
                        $featuredPm = $project->projectMedia->first(fn ($pm) => $pm->media && $pm->media->featured);
                    @endphp
                    @if($featuredPm?->media?->src)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $featuredPm->media->src) }}"
                                 alt="Featured"
                                 class="rounded border"
                                 style="max-width: 280px; max-height: 160px; object-fit: cover;">
                        </div>
                    @endif
                    <input type="file" name="feature_image" class="form-control form-control-admin" accept="image/jpeg,image/png,image/webp">
                    <small class="text-secondary">Optional. Replaces the current featured image.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="sticky-actions d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{ url('/admin/project') }}" class="btn btn-outline-admin">Cancel</a>
        <button type="submit" class="btn btn-primary-admin">
            <i class="ph ph-floppy-disk"></i> Save project
        </button>
    </div>
</form>

{{-- Gallery media (separate form) --}}
<div class="admin-card mb-4 mt-4">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Gallery images</h2>
            <p class="admin-card-subtitle">{{ $project->projectMedia->count() }} file{{ $project->projectMedia->count() === 1 ? '' : 's' }}</p>
        </div>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ url('/admin/project/images/' . $project->id . '/add-multiple') }}" enctype="multipart/form-data" class="mb-4">
            @csrf
            <label class="form-label-admin">Upload images</label>
            <div class="d-flex flex-column flex-sm-row gap-2 align-items-stretch align-items-sm-center">
                <input type="file" name="images[]" class="form-control form-control-admin" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
                <button type="submit" class="btn btn-primary-admin text-nowrap">
                    <i class="ph ph-upload-simple"></i> Upload
                </button>
            </div>
            <small class="text-secondary">JPEG, PNG, WebP, GIF — max 2MB each.</small>
        </form>

        @if($project->projectMedia->isEmpty())
            <x-admin.empty-state
                icon="ph-images"
                title="No gallery images"
                description="Upload screenshots or extra project images above."
            />
        @else
            <div class="row g-3">
                @foreach($project->projectMedia as $pm)
                    @continue(!$pm->media)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="media-thumb">
                            <img src="{{ asset('storage/' . $pm->media->src) }}" alt="">
                            @if($pm->media->featured)
                                <span class="media-badge">Featured</span>
                            @endif
                            <div class="media-actions">
                                <form method="POST" action="{{ url('/admin/project/image/' . $pm->id . '/delete') }}"
                                      onsubmit="return confirm('Delete this image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icon danger" title="Delete">
                                        <i class="ph ph-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Features --}}
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Features</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/feature/' . $project->id) }}" class="mb-3">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="name" class="form-control form-control-admin" placeholder="Feature name" required>
                        <button type="submit" class="btn btn-primary-admin">Add</button>
                    </div>
                </form>
                @forelse($project->feature as $feature)
                    <div class="sub-resource-item">
                        <div class="sr-title">{{ $feature->name }}</div>
                        <form method="POST" action="{{ url('/admin/feature/' . $feature->id . '/delete') }}"
                              onsubmit="return confirm('Remove this feature?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-icon danger" title="Remove">
                                <i class="ph ph-trash"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No features yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Process --}}
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Process steps</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/process/' . $project->id) }}" class="mb-3">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="name" class="form-control form-control-admin" placeholder="Step title" required>
                    </div>
                    <div class="mb-2">
                        <textarea name="description" rows="2" class="form-control form-control-admin" placeholder="Step description" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-admin btn-sm">
                        <i class="ph ph-plus"></i> Add step
                    </button>
                </form>
                @forelse($project->process as $step)
                    <div class="sub-resource-item">
                        <div>
                            <div class="sr-title">{{ $step->name }}</div>
                            <div class="sr-desc">{{ $step->description }}</div>
                        </div>
                        <form method="POST" action="{{ url('/admin/process/' . $step->id . '/delete') }}"
                              onsubmit="return confirm('Remove this step?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-icon danger" title="Remove">
                                <i class="ph ph-trash"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No process steps yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Challenges --}}
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Challenges</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/challenge/' . $project->id) }}" class="mb-3">
                    @csrf
                    <div class="mb-2">
                        <textarea name="description" rows="2" class="form-control form-control-admin" placeholder="Describe a challenge" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-admin btn-sm">
                        <i class="ph ph-plus"></i> Add challenge
                    </button>
                </form>
                @forelse($project->challenge ? collect([$project->challenge]) : collect() as $challenge)
                    <div class="sub-resource-item">
                        <div class="sr-desc">{{ $challenge->description }}</div>
                        <form method="POST" action="{{ url('/admin/challenge/' . $challenge->id . '/delete') }}"
                              onsubmit="return confirm('Remove this challenge?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-icon danger" title="Remove">
                                <i class="ph ph-trash"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No challenges yet.</p>
                @endforelse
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
