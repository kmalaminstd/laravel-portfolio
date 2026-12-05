@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Certifications</h1>
        <p>Credentials and certificates</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/certification/create') }}" class="btn btn-primary-admin">
            <i class="ph ph-plus"></i> Add Certification
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Certifications</h2>
                    <p class="admin-card-subtitle">{{ $certifications->count() }} entries</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($certifications->isEmpty())
                    <x-admin.empty-state
                        icon="ph-certificate"
                        title="No certifications yet"
                        description="Add certificates to showcase credentials."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Organization</th>
                                    <th>Issued</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($certifications as $cert)
                                    <tr>
                                        <td class="fw-semibold">{{ $cert->name }}</td>
                                        <td>{{ $cert->issuing_organization }}</td>
                                        <td class="small text-secondary">{{ $cert->issue_date?->format('M Y') ?? '—' }}</td>
                                        <td>
                                            @if($cert->is_published)
                                                <span class="badge-status published">Published</span>
                                            @else
                                                <span class="badge-status draft">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ url('/admin/certification/' . $cert->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/certification/' . $cert->id) }}" class="d-inline" onsubmit="return confirm('Delete?');">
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
                    @if($certifications->hasPages())
                        <div class="p-3 border-top">
                            {{ $certifications->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@endsection