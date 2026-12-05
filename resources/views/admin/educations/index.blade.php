@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Education</h1>
        <p>Degrees and institutions</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/education/create') }}" class="btn btn-primary-admin">
            <i class="ph ph-plus"></i> Add Education
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Education</h2>
                    <p class="admin-card-subtitle">{{ $educations->count() }} entries</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($educations->isEmpty())
                    <x-admin.empty-state
                        icon="ph-graduation-cap"
                        title="No education yet"
                        description="Add institutions and degrees."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Degree</th>
                                    <th>Institution</th>
                                    <th>Period</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($educations as $edu)
                                    <tr>
                                        <td class="fw-semibold">{{ $edu->degree }}</td>
                                        <td>{{ $edu->institution }}</td>
                                        <td class="small text-secondary">
                                            {{ $edu->start_date?->format('Y') }} — {{ $edu->is_current ? 'Present' : ($edu->end_date?->format('Y') ?? '—') }}
                                        </td>
                                        <td>
                                            @if($edu->is_published)
                                                <span class="badge-status published">Published</span>
                                            @else
                                                <span class="badge-status draft">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ url('/admin/education/' . $edu->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/education/' . $edu->id) }}" class="d-inline" onsubmit="return confirm('Delete?');">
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
                    @if($educations->hasPages())
                        <div class="p-3 border-top">
                            {{ $educations->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@endsection