@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Edit Article</h1>
        <p>Update blog post: {{ $article->title }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/article') }}" class="btn btn-outline-admin">
            <i class="ph ph-arrow-left"></i> Back to Articles
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Article Content</h2>
            </div>
            <div class="admin-card-body">
                <form id="articleForm" method="POST" action="{{ url('/admin/article/' . $article->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-3">
                        <label for="title" class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $article->title) }}" required placeholder="Enter article title">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div class="mb-3">
                        <label for="slug" class="form-label fw-medium">Slug</label>
                        <div class="input-group">
                            <span class="input-group-text">{{ url('/article') }}/</span>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $article->slug) }}" placeholder="Auto-generated from title">
                        </div>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave empty to auto-generate from title.</div>
                    </div>

                    {{-- Category --}}
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-medium">Category</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Excerpt --}}
                    <div class="mb-3">
                        <label for="excerpt" class="form-label fw-medium">Excerpt</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3" placeholder="Short summary for listings (max 500 chars)">{{ old('excerpt', $article->excerpt) }}</textarea>
                        <div class="form-text">Optional short summary shown in article listings.</div>
                    </div>

                    {{-- Content --}}
                    <div class="mb-3">
                        <label for="content" class="form-label fw-medium">Content <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="20" required>{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SEO Fields --}}
                    <hr class="my-4">
                    <h5 class="mb-3">SEO Settings</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="meta_title" class="form-label fw-medium">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $article->meta_title) }}" placeholder="Defaults to article title">
                            <div class="form-text">Max 60 characters recommended.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="meta_keywords" class="form-label fw-medium">Meta Keywords</label>
                            <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $article->meta_keywords) }}" placeholder="Comma separated keywords">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="meta_description" class="form-label fw-medium">Meta Description</label>
                        <textarea class="form-control" id="meta_description" name="meta_description" rows="2" placeholder="Description for search engines (max 160 chars)">{{ old('meta_description', $article->meta_description) }}</textarea>
                        <div class="form-text">Max 160 characters recommended.</div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card h-100 sticky-top" style="top: 80px;">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Publish</h2>
            </div>
            <div class="admin-card-body">
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" role="switch" {{ old('is_published', $article->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label fw-medium" for="is_published">Publish immediately</label>
                    </div>
                    <div class="form-text">Uncheck to save as draft.</div>
                </div>

                <div class="mb-3" id="publishedAtField" style="display: {{ old('is_published', $article->is_published) ? 'block' : 'none' }};">
                    <label for="published_at" class="form-label fw-medium">Published At</label>
                    <input type="datetime-local" class="form-control" id="published_at" name="published_at" value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\\TH:i') : '') }}">
                    <div class="form-text">Leave empty to use current time when published.</div>
                </div>

                <hr class="my-3">

                <div class="mb-3">
                    <label for="thumbnail" class="form-label fw-medium">Thumbnail</label>
                    <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                    <div class="form-text">Recommended: 1200x630px. Max 2MB. JPG, PNG, WebP.</div>
                    @if($article->thumbnail)
                        <div class="mt-2">
                            <small class="text-secondary">Current:</small>
                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="Current thumbnail" class="img-thumbnail mt-1" style="max-width: 200px;">
                        </div>
                    @endif
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" form="{{ $formId ?? 'articleForm' }}" class="btn btn-primary-admin" id="submitBtn">
                        <i class="ph ph-check"></i> Save Changes
                    </button>
                    <a href="{{ url('/admin/article') }}" class="btn btn-outline-admin">
                        <i class="ph ph-x"></i> Cancel
                    </a>
                </div>

                <hr class="my-3">

                <form method="POST" action="{{ url('/admin/article/' . $article->id) }}" class="d-inline" onsubmit="return confirm('Delete this article? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="ph ph-trash"></i> Delete Article
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    // Auto-generate slug from title
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    titleInput.addEventListener('input', function() {
        if (!slugInput.dataset.manuallyEdited) {
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/(^-|-$)/g, '');
            slugInput.value = slug;
        }
    });

    slugInput.addEventListener('input', function() {
        this.dataset.manuallyEdited = this.value.length > 0;
    });

    // Toggle published_at field
    const isPublished = document.getElementById('is_published');
    const publishedAtField = document.getElementById('publishedAtField');

    isPublished.addEventListener('change', function() {
        publishedAtField.style.display = this.checked ? 'block' : 'none';
    });

    // Initialize Jodit editor
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Jodit !== 'undefined') {
            new Jodit('#content', {
                height: 400,
                toolbar: true,
                buttons: 'bold,italic,underline,strikethrough,|,ul,ol,|,link,image,table,|,source',
                buttonsMD: 'bold,italic,underline,|,ul,ol,|,link,image,|,source',
                buttonsSM: 'bold,italic,|,ul,ol,|,source',
                upload: {
                    url: '/admin/media/upload',
                    format: 'json',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }
            });
        }
    });
</script>
@endpush