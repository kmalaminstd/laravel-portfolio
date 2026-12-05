@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>SEO Settings</h1>
        <p>Meta tags and social sharing defaults</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Search & Social Meta</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/seo') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-admin">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control form-control-admin"
                               value="{{ old('meta_title', $seo->meta_title ?? '') }}"
                               placeholder="K.M. AL-AMIN | PHP &amp; Laravel Developer">
                        <small class="text-secondary">Aim for about 50–60 characters.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-control form-control-admin"
                                  placeholder="Short description for search results">{{ old('meta_description', $seo->meta_description ?? '') }}</textarea>
                        <small class="text-secondary">Aim for about 150–160 characters.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">Meta Keywords</label>
                        <input type="text" name="meta_keyword" class="form-control form-control-admin"
                               value="{{ old('meta_keyword', $seo->meta_keyword ?? '') }}"
                               placeholder="Laravel, PHP, Web Developer">
                    </div>
                    <div class="mb-4">
                        <label class="form-label-admin">Open Graph Image</label>
                        @if(!empty($seo?->media?->src))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $seo->media->src) }}"
                                     alt="OG"
                                     class="rounded border"
                                     style="max-width: 240px; max-height: 126px; object-fit: cover;">
                            </div>
                        @endif
                        <input type="file" name="og_image" class="form-control form-control-admin" accept="image/*">
                        <small class="text-secondary">Recommended 1200×630px for social previews.</small>
                    </div>
                    <button type="submit" class="btn btn-primary-admin">
                        <i class="ph ph-floppy-disk"></i> Save SEO Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection