@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Edit Category</h1>
        <p>{{ $category->name }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/category') }}" class="btn btn-outline-admin">Back to list</a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Update Category</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/category/' . $category->id . '/update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label-admin">Name</label>
                        <input name="name" type="text" class="form-control form-control-admin"
                               value="{{ old('name', $category->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">Slug</label>
                        <input type="text" class="form-control form-control-admin" value="{{ $category->slug }}" disabled>
                        <small class="text-secondary">Slug updates automatically from the name.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-admin">
                            <i class="ph ph-floppy-disk"></i> Update
                        </button>
                        <a href="{{ url('/admin/category') }}" class="btn btn-outline-admin">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
