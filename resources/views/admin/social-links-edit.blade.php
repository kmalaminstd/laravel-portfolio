@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Edit Social Link</h1>
        <p>Update your social media profile link</p>
    </div>
    <div>
        <a href="{{ url('/admin/social-links') }}" class="btn btn-secondary">
            <i class="ph ph-arrow-left me-1"></i>
            Back to List
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8 mx-auto">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Edit Social Link</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/social-links/' . $socialLink->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Platform <span class="text-danger">*</span></label>
                        <select name="platform" class="form-select" required>
                            <option value="">Select platform</option>
                            <option value="github" {{ $socialLink->platform === 'github' ? 'selected' : '' }}>GitHub</option>
                            <option value="linkedin" {{ $socialLink->platform === 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                            <option value="twitter" {{ $socialLink->platform === 'twitter' ? 'selected' : '' }}>Twitter / X</option>
                            <option value="youtube" {{ $socialLink->platform === 'youtube' ? 'selected' : '' }}>YouTube</option>
                            <option value="instagram" {{ $socialLink->platform === 'instagram' ? 'selected' : '' }}>Instagram</option>
                            <option value="facebook" {{ $socialLink->platform === 'facebook' ? 'selected' : '' }}>Facebook</option>
                            <option value="devto" {{ $socialLink->platform === 'devto' ? 'selected' : '' }}>Dev.to</option>
                            <option value="medium" {{ $socialLink->platform === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="stackoverflow" {{ $socialLink->platform === 'stackoverflow' ? 'selected' : '' }}>Stack Overflow</option>
                            <option value="dribbble" {{ $socialLink->platform === 'dribbble' ? 'selected' : '' }}>Dribbble</option>
                            <option value="behance" {{ $socialLink->platform === 'behance' ? 'selected' : '' }}>Behance</option>
                            <option value="codepen" {{ $socialLink->platform === 'codepen' ? 'selected' : '' }}>CodePen</option>
                            <option value="other" {{ $socialLink->platform === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control" value="{{ $socialLink->label }}" placeholder="e.g., My GitHub Profile" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL <span class="text-danger">*</span></label>
                        <input type="url" name="url" class="form-control" value="{{ $socialLink->url }}" placeholder="https://github.com/username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phosphor Icon Class</label>
                        <input type="text" name="icon" class="form-control" value="{{ $socialLink->icon }}" placeholder="ph-logo-github (optional)">
                        <div class="form-text">Use Phosphor Icons class name. <a href="https://phosphoricons.com/" target="_blank">Browse icons</a></div>
                        @if($socialLink->icon)
                            <div class="mt-2">
                                <span class="text-muted">Preview: </span>
                                <i class="{{ $socialLink->icon }} fs-4"></i>
                            </div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ $socialLink->sort_order }}" min="0">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActiveEdit" {{ $socialLink->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActiveEdit">Active</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ph ph-floppy-disk me-1"></i>
                            Save Changes
                        </button>
                        <a href="{{ url('/admin/social-links') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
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
    }
});
</script>
@endpush