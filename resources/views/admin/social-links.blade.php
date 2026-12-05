@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Social Links</h1>
        <p>Manage your social media profile links</p>
    </div>
    <div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="ph ph-plus me-1"></i>
            Add Social Link
        </button>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">All Social Links</h2>
            </div>
            <div class="admin-card-body p-0">
                @if($socialLinks->isEmpty())
                    <x-admin.empty-state
                        icon="ph-share-network"
                        title="No social links yet"
                        description="Add your social media profiles to display them on your portfolio."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Platform</th>
                                    <th>Label</th>
                                    <th>URL</th>
                                    <th>Icon</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th class="text-end" style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($socialLinks as $index => $link)
                                    <tr>
                                        <td>{{ $socialLinks->firstItem() + $index }}</td>
                                        <td>
                                            <span class="badge bg-{{ $link->is_active ? 'success' : 'secondary' }} bg-opacity-10 text-{{ $link->is_active ? 'success' : 'secondary' }}">
                                                {{ ucfirst($link->platform) }}
                                            </span>
                                        </td>
                                        <td class="fw-medium">{{ $link->label }}</td>
                                        <td class="text-truncate" style="max-width: 200px;">{{ $link->url }}</td>
                                        <td>
                                            @if($link->icon)
                                                <i class="{{ $link->icon }} fs-4"></i>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $link->sort_order }}</td>
                                        <td>
                                            <span class="badge bg-{{ $link->is_active ? 'success' : 'secondary' }}">
                                                {{ $link->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ url('/admin/social-links/' . $link->id . '/edit') }}" class="btn btn-icon btn-sm" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/social-links/' . $link->id) }}" class="d-inline" onsubmit="return confirm('Delete this social link?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-icon btn-sm danger" title="Delete">
                                                    <i class="ph ph-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($socialLinks->hasPages())
                        <div class="p-3 border-top">
                            {{ $socialLinks->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Create Modal --}}
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="createForm" method="POST" action="{{ url('/admin/social-links') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Social Link</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Platform <span class="text-danger">*</span></label>
                        <select name="platform" class="form-select" required>
                            <option value="">Select platform</option>
                            <option value="github">GitHub</option>
                            <option value="linkedin">LinkedIn</option>
                            <option value="twitter">Twitter / X</option>
                            <option value="youtube">YouTube</option>
                            <option value="instagram">Instagram</option>
                            <option value="facebook">Facebook</option>
                            <option value="devto">Dev.to</option>
                            <option value="medium">Medium</option>
                            <option value="stackoverflow">Stack Overflow</option>
                            <option value="dribbble">Dribbble</option>
                            <option value="behance">Behance</option>
                            <option value="codepen">CodePen</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control" placeholder="e.g., My GitHub Profile" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL <span class="text-danger">*</span></label>
                        <input type="url" name="url" class="form-control" placeholder="https://github.com/username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phosphor Icon Class</label>
                        <input type="text" name="icon" class="form-control" placeholder="ph-logo-github (optional)">
                        <div class="form-text">Use Phosphor Icons class name. <a href="https://phosphoricons.com/" target="_blank">Browse icons</a></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0" min="0">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActiveCreate" checked>
                        <label class="form-check-label" for="isActiveCreate">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Social Link</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Auto-suggest icon based on platform
document.querySelector('[name="platform"]').addEventListener('change', function() {
    const iconMap = {
        'github': 'ph-logo-github',
        'linkedin': 'ph-logo-linkedin',
        'twitter': 'ph-logo-x',
        'youtube': 'ph-logo-youtube',
        'instagram': 'ph-logo-instagram',
        'facebook': 'ph-logo-facebook',
        'devto': 'ph-logo-dev-to',
        'medium': 'ph-logo-medium',
        'stackoverflow': 'ph-logo-stackoverflow',
        'dribbble': 'ph-logo-dribbble',
        'behance': 'ph-logo-behance',
        'codepen': 'ph-logo-codepen',
    };
    const iconInput = document.querySelector('[name="icon"]');
    if (iconMap[this.value]) {
        iconInput.value = iconMap[this.value];
    } else {
        iconInput.value = '';
    }
});
</script>
@endpush