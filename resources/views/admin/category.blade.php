@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Categories</h1>
        <p>Organize projects by category</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Add Category</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/category') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-admin">Name</label>
                        <input name="name" type="text" class="form-control form-control-admin" placeholder="e.g. Web Application" value="{{ old('name') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary-admin w-100">
                        <i class="ph ph-plus"></i> Save
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Categories</h2>
                    <p class="admin-card-subtitle">{{ $categories->count() }} total</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($categories->isEmpty())
                    <x-admin.empty-state
                        icon="ph-tag"
                        title="No categories yet"
                        description="Add a category to group your portfolio projects."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                    <tr>
                                        <td class="fw-semibold">{{ $cat->name }}</td>
                                        <td class="text-secondary small">{{ $cat->slug }}</td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-1">
                                                <a href="{{ url('/admin/category/' . $cat->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                    <i class="ph ph-pencil-simple"></i>
                                                </a>
                                                <form method="POST" action="{{ url('/admin/category/' . $cat->id . '/delete') }}" class="d-inline"
                                                      onsubmit="return confirm('Delete this category?');">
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
                @endif
            </div>
        </div>
    </div>
</div>

@endsection