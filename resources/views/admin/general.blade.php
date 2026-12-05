@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>General Settings</h1>
        <p>Profile, resume, and contact links</p>
    </div>
</div>

<form method="POST" action="{{ url('/admin/general') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2 class="admin-card-title">Identity & Files</h2>
                </div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label-admin">Profile / Hero Image</label>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            @if($myinfos?->media?->src)
                                <img src="{{ asset('storage/' . $myinfos->media->src) }}"
                                     alt="Profile"
                                     width="64" height="64"
                                     class="rounded border"
                                     style="object-fit: cover;">
                            @else
                                <div class="rounded border d-flex align-items-center justify-content-center"
                                     style="width:64px;height:64px;background:var(--content-bg);color:var(--text-faint);">
                                    <i class="ph ph-user fs-4"></i>
                                </div>
                            @endif
                            <input name="image" type="file" class="form-control form-control-admin" accept="image/*">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">CV / Resume (PDF)</label>
                        <input name="resume" type="file" class="form-control form-control-admin" accept=".pdf,application/pdf">
                        @if($myinfos?->resume)
                            <small class="text-secondary d-block mt-1">
                                Current:
                                <a href="{{ asset('storage/' . $myinfos->resume) }}" target="_blank" class="text-decoration-none">
                                    View resume
                                </a>
                            </small>
                        @endif
                    </div>
                    <div class="mb-0">
                        <label class="form-label-admin">Location</label>
                        <input name="location" type="text" class="form-control form-control-admin"
                               value="{{ old('location', $myinfos->location ?? '') }}"
                               placeholder="City, Country">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2 class="admin-card-title">Contact & Social</h2>
                </div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label-admin">Primary Email</label>
                        <input name="email" type="email" class="form-control form-control-admin"
                               value="{{ old('email', $myinfos->email ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">WhatsApp</label>
                        <input name="whatsapp" type="text" class="form-control form-control-admin"
                               value="{{ old('whatsapp', $myinfos->whatsapp ?? '') }}"
                               placeholder="+880...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">GitHub URL</label>
                        <input name="github" type="url" class="form-control form-control-admin"
                               value="{{ old('github', $myinfos->github ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">LinkedIn URL</label>
                        <input name="linkedin" type="url" class="form-control form-control-admin"
                               value="{{ old('linkedin', $myinfos->linkedin ?? '') }}">
                    </div>
                    <div class="mb-0">
                        <label class="form-label-admin">Twitter / X URL</label>
                        <input name="twitter" type="url" class="form-control form-control-admin"
                               value="{{ old('twitter', $myinfos->twitter ?? '') }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary-admin">
            <i class="ph ph-floppy-disk"></i> Save Settings
        </button>
    </div>
</form>

@endsection