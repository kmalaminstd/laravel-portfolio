@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Messages</h1>
        <p>
            {{ $totalMessages }} total
            @if(($unreadMessages ?? 0) > 0)
                · <span class="text-primary fw-semibold">{{ $unreadMessages }} unread</span>
            @endif
        </p>
    </div>
    <div class="page-header-actions">
        @if(($unreadMessages ?? 0) > 0)
            <form method="POST" action="{{ url('/admin/contact/mark-all-read') }}">
                @csrf
                <button type="submit" class="btn btn-outline-admin">
                    <i class="ph ph-checks"></i> Mark all read
                </button>
            </form>
        @endif
    </div>
</div>

{{-- Filters --}}
<div class="admin-card mb-4">
    <div class="admin-card-body py-3">
        <form method="GET" action="{{ url('/admin/messages') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label-admin">Search</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-admin" placeholder="Name, email, subject, message...">
            </div>
            <div class="col-md-3">
                <label class="form-label-admin">Status</label>
                <select name="filter" class="form-select form-select-admin">
                    <option value="">All</option>
                    <option value="unread" @selected(request('filter') === 'unread')>Unread</option>
                    <option value="read" @selected(request('filter') === 'read')>Read</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-admin">
                    <i class="ph ph-funnel"></i> Filter
                </button>
                @if(request()->hasAny(['q', 'filter']))
                    <a href="{{ url('/admin/messages') }}" class="btn btn-outline-admin">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Inbox</h2>
            <p class="admin-card-subtitle">Contact form submissions</p>
        </div>
    </div>
    <div class="admin-card-body p-0">
        @if($messages->isEmpty())
            <x-admin.empty-state
                icon="ph-envelope-simple"
                title="No messages found"
                description="Try clearing filters, or wait for new contact form submissions."
            />
        @else
            <div class="table-responsive">
                <table class="table table-admin align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 40px;"></th>
                            <th>From</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Preview</th>
                            <th>Received</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                            <tr class="{{ empty($message->is_read) ? 'table-active' : '' }}" style="{{ empty($message->is_read) ? 'background: var(--primary-soft);' : '' }}">
                                <td>
                                    @if(empty($message->is_read))
                                        <span class="badge-status unread" title="Unread">New</span>
                                    @else
                                        <span class="text-faint small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $message->name ?? 'Anonymous' }}</div>
                                    <div class="small text-secondary">{{ $message->email }}</div>
                                </td>
                                <td>{{ $message->subject ?: '—' }}</td>
                                <td class="text-secondary small" style="max-width: 280px;">
                                    {{ \Illuminate\Support\Str::limit($message->message, 100) }}
                                </td>
                                <td class="text-secondary small text-nowrap">
                                    {{ $message->created_at?->format('M j, Y g:i A') }}
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1 flex-wrap">
                                        <button type="button" class="btn btn-icon" title="View"
                                                data-bs-toggle="modal" data-bs-target="#messageModal{{ $message->id }}">
                                            <i class="ph ph-eye"></i>
                                        </button>
                                        @if(empty($message->is_read))
                                            <form method="POST" action="{{ url('/admin/contact/' . $message->id . '/read') }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-icon" title="Mark read">
                                                    <i class="ph ph-check"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ url('/admin/contact/' . $message->id . '/unread') }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-icon" title="Mark unread">
                                                    <i class="ph ph-envelope-simple"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ url('/admin/contact/' . $message->id . '/delete') }}"
                                              onsubmit="return confirm('Delete this message?');">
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
            @if($messages->hasPages())
                <div class="p-3 border-top">
                    {{ $messages->links('vendor.pagination.bootstrap-4') }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- Message View Modals --}}
@forelse($messages as $message)
    <div class="modal fade" id="messageModal{{ $message->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: var(--radius-lg); border: 1px solid var(--card-border);">
                <div class="modal-header border-0">
                    <h5 class="modal-title font-heading fw-bold">{{ $message->subject ?: 'Message' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="small text-secondary">From</div>
                        <div class="fw-semibold">{{ $message->name ?? 'Anonymous' }} &lt;{{ $message->email }}&gt;</div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-secondary">Received</div>
                        <div>{{ $message->created_at?->format('F j, Y \a\t g:i A') }}</div>
                    </div>
                    <div>
                        <div class="small text-secondary mb-1">Message</div>
                        <div class="p-3 rounded border bg-light" style="white-space: pre-wrap;">{{ $message->message }}</div>
                    </div>
                </div>
                <div class="modal-footer border-0 flex-wrap gap-2">
                    @if(empty($message->is_read))
                        <a href="mailto:{{ $message->email }}" class="btn btn-primary-admin">
                            <i class="ph ph-envelope-simple"></i> Reply
                        </a>
                    @endif
                    <form method="POST" action="{{ url('/admin/contact/' . $message->id . '/read') }}">
                        @csrf
                        @method('PATCH')
                        @if(empty($message->is_read))
                            <button type="submit" class="btn btn-outline-admin">Mark as read</button>
                        @endif
                    </form>
                    <button type="button" class="btn btn-outline-admin" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@empty
    <div>
        <p>There are no messages.</p>
    </div>
@endforelse

@endsection