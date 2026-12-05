@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Experience</h1>
        <p>Work history shown on your portfolio</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/experience/create') }}" class="btn btn-primary-admin">
            <i class="ph ph-plus"></i> Add Experience
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Experience</h2>
                    <p class="admin-card-subtitle">{{ $experiences->count() }} entries</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($experiences->isEmpty())
                    <x-admin.empty-state
                        icon="ph-briefcase"
                        title="No experience yet"
                        description="Add your roles to show them on the public site."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Role</th>
                                    <th>Company</th>
                                    <th>Period</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($experiences as $exp)
                                    <tr>
                                        <td class="fw-semibold">{{ $exp->position }}</td>
                                        <td>{{ $exp->company_name }}</td>
                                        <td class="small text-secondary">
                                            {{ $exp->start_date?->format('M Y') }}
                                            —
                                            {{ $exp->is_current ? 'Present' : $exp->end_date?->format('M Y') }}
                                        </td>
                                        <td>{{ $exp->display_order }}</td>
                                        <td>
                                            @if($exp->is_published)
                                                <span class="badge-status published">Published</span>
                                            @else
                                                <span class="badge-status draft">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ url('/admin/experience/' . $exp->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/experience/' . $exp->id) }}" class="d-inline" onsubmit="return confirm('Delete this experience?');">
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
                    @if($experiences->hasPages())
                        <div class="p-3 border-top">
                            {{ $experiences->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@endsection