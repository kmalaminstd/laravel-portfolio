@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Edit Tech Stack</h1>
        <p>{{ $techstack->name }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/tech-stack') }}" class="btn btn-outline-admin">Back to list</a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Update Tech Stack</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/tech-stack/' . $techstack->id . '/update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label-admin">Name</label>
                        <input name="name" type="text" class="form-control form-control-admin"
                               value="{{ old('name', $techstack->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">Icon (HTML or class)</label>
                        <input name="icon" type="text" class="form-control form-control-admin"
                               value="{{ old('icon', $techstack->icon) }}" required>
                        <small class="text-secondary">Example: &lt;i class="ph-fill ph-file-js"&gt;&lt;/i&gt;</small>
                    </div>
                    @if($techstack->icon)
                        <div class="mb-3">
                            <label class="form-label-admin">Preview</label>
                            <div class="p-3 border rounded bg-light fs-2 text-primary">
                                {!! $techstack->icon !!}
                            </div>
                        </div>
                    @endif
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-admin">
                            <i class="ph ph-floppy-disk"></i> Update
                        </button>
                        <a href="{{ url('/admin/tech-stack') }}" class="btn btn-outline-admin">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
