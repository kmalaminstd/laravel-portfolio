@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Services</h1>
        <p>Offerings shown on the public site</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/service/create') }}" class="btn btn-primary-admin">
            <i class="ph ph-plus"></i> Add Service
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Services</h2>
                    <p class="admin-card-subtitle">{{ $services->count() }} total</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($services->isEmpty())
                    <x-admin.empty-state
                        icon="ph-puzzle-piece"
                        title="No services yet"
                        description="Add services to list them publicly."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $service->title }}</div>
                                            <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($service->short_description, 60) }}</div>
                                        </td>
                                        <td>{{ $service->display_order }}</td>
                                        <td>
                                            @if($service->is_published)
                                                <span class="badge-status published">Published</span>
                                            @else
                                                <span class="badge-status draft">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ url('/admin/service/' . $service->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/service/' . $service->id) }}" class="d-inline" onsubmit="return confirm('Delete this service?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-icon danger" title="Delete">
                                                    <i class="ph ph-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($services->hasPages())
                        <div class="p-3 border-top">
                            {{ $services->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@endsection