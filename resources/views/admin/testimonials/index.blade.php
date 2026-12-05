@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Testimonials</h1>
        <p>Client feedback for the public site</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/testimonial/create') }}" class="btn btn-primary-admin">
            <i class="ph ph-plus"></i> Add Testimonial
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Testimonials</h2>
                    <p class="admin-card-subtitle">{{ $testimonials->count() }} total</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($testimonials->isEmpty())
                    <x-admin.empty-state
                        icon="ph-chat-circle-text"
                        title="No testimonials yet"
                        description="Add client quotes to build trust."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Rating</th>
                                    <th>Featured</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($testimonials as $t)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $t->client_name }}</div>
                                            <div class="small text-secondary">{{ $t->client_designation }}{{ $t->company ? ' · '.$t->company : '' }}</div>
                                        </td>
                                        <td>{{ $t->rating }}/5</td>
                                        <td>
                                            @if($t->is_featured)
                                                <span class="badge-status published">Yes</span>
                                            @else
                                                <span class="text-secondary small">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($t->is_published)
                                                <span class="badge-status published">Published</span>
                                            @else
                                                <span class="badge-status draft">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ url('/admin/testimonial/' . $t->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/testimonial/' . $t->id) }}" class="d-inline" onsubmit="return confirm('Delete?');">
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
                    @if($testimonials->hasPages())
                        <div class="p-3 border-top">
                            {{ $testimonials->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@endsection