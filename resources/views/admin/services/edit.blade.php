@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Edit Service</h1>
        <p>{{ $service->title }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/service') }}" class="btn btn-outline-admin">
            <i class="ph ph-arrow-left"></i> Back to list
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Update Service</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/service/' . $service->id) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    @include('admin.services._form', ['service' => $service])
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary-admin">
                            <i class="ph ph-floppy-disk"></i> Update
                        </button>
                        <a href="{{ url('/admin/service') }}" class="btn btn-outline-admin">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection