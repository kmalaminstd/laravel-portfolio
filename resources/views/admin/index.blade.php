@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, Administrator</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/project') }}" class="btn btn-primary-admin">
            <i class="ph ph-plus-circle"></i> Add Project
        </a>
        <a href="{{ url('/admin/messages') }}" class="btn btn-outline-admin">
            <i class="ph ph-envelope-simple"></i> Messages
        </a>
    </div>
</div>

{{-- Statistics Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Total Projects</p>
                        <h2 class="stat-value fw-bold mb-0">{{ $totalProjects }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-folder-open fs-3 text-primary"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">{{ $publishedProjects }} published · {{ $draftProjects }} draft</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Published</p>
                        <h2 class="stat-value fw-bold mb-0 text-success">{{ $publishedProjects }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-check-circle fs-3 text-success"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">Live on portfolio</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Draft Projects</p>
                        <h2 class="stat-value fw-bold mb-0 text-warning">{{ $draftProjects }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-file-dashed fs-3 text-warning"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">Pending review</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="admin-card stat-card h-100">
            <div class="admin-card-body py-4 px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label small text-muted">Total Messages</p>
                        <h2 class="stat-value fw-bold mb-0">{{ $totalMessages }}</h2>
                    </div>
                    <div class="stat-icon ms-auto">
                        <i class="ph ph-envelope-simple fs-3 text-info"></i>
                    </div>
                </div>
                <p class="mt-2 small text-secondary">Contact form submissions</p>
            </div>
        </div>
    </div>
</div>

{{-- Recent Messages --}}
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Recent Messages</h2>
                    <p class="admin-card-subtitle">Latest contact form submissions</p>
                </div>
                <a href="{{ url('/admin/messages') }}" class="btn btn-sm btn-outline-secondary">View all</a>
            </div>
            <div class="admin-card-body py-0">
                @if($recentMessages->isEmpty())
                    <div class="empty-state py-4">
                        <i class="ph ph-envelope-simple fs-4 mb-3 text-muted"></i>
                        <h3 class="text-muted small">No messages yet</h3>
                        <p class="text-muted small">Contact form submissions will show up here.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($recentMessages as $message)
                            <a href="{{ url('/admin/messages') }}" class="list-item-admin">
                                <div class="item-avatar">{{ strtoupper(substr($message->name ?? $message->email ?? '?', 0, 1)) }}</div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between gap-2">
                                        <span class="item-title text-truncate">{{ $message->name ?? 'Anonymous' }}</span>
                                        <span class="item-meta flex-shrink-0">{{ $message->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <div class="item-meta">{{ $message->email }}</div>
                                    <div class="item-preview text-truncate">{{ $message->subject ?: \Illuminate\Support\Str::limit($message->message, 80) }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Quick Actions</h2>
                    <p class="admin-card-subtitle">Common tasks</p>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <a href="{{ url('/admin/project') }}" class="quick-action">
                            <div class="qa-icon"><i class="ph ph-plus"></i></div>
                            <div>
                                <div class="qa-title">Manage Projects</div>
                                <div class="qa-desc">Add or edit portfolio work</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ url('/admin/messages') }}" class="quick-action">
                            <div class="qa-icon"><i class="ph ph-envelope-simple"></i></div>
                            <div>
                                <div class="qa-title">Inbox</div>
                                <div class="qa-desc">{{ $totalMessages }} total message{{ $totalMessages === 1 ? '' : 's' }}</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ url('/admin/tech-stack') }}" class="quick-action">
                            <div class="qa-icon"><i class="ph ph-code"></i></div>
                            <div>
                                <div class="qa-title">Tech Stack</div>
                                <div class="qa-desc">Skills & tools you use</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ url('/admin/general') }}" class="quick-action">
                            <div class="qa-icon"><i class="ph ph-gear"></i></div>
                            <div>
                                <div class="qa-title">General Settings</div>
                                <div class="qa-desc">Profile, links & contact info</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ url('/admin/seo') }}" class="quick-action">
                            <div class="qa-icon"><i class="ph ph-globe"></i></div>
                            <div>
                                <div class="qa-title">SEO Settings</div>
                                <div class="qa-desc">Meta titles & descriptions</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ url('/') }}" target="_blank" class="quick-action">
                            <div class="qa-icon"><i class="ph ph-arrow-square-out"></i></div>
                            <div>
                                <div class="qa-title">View Website</div>
                                <div class="qa-desc">Open the public portfolio</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Projects --}}
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Recent Projects</h2>
            <p class="admin-card-subtitle">Latest portfolio entries</p>
        </div>
        <a href="{{ url('/admin/project') }}" class="btn btn-sm btn-outline-admin">View all</a>
    </div>
    <div class="admin-card-body p-0">
        @if($recentProjects->isEmpty())
            <x-admin.empty-state
                icon="ph-folder-open"
                title="No projects yet"
                description="Create your first project to showcase your work."
            >
                <x-slot:action>
                    <a href="{{ url('/admin/project') }}" class="btn btn-primary-admin">
                        <i class="ph ph-plus-circle"></i> Add Project
                    </a>
                </x-slot:action>
            </x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table table-admin align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Added</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProjects as $project)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @php
                                            $featured = $project->projectMedia->first(fn ($pm) => $pm->media && $pm->media->featured)
                                                ?? $project->projectMedia->first();
                                            $thumbSrc = $featured?->media?->src;
                                        @endphp
                                        @if($thumbSrc)
                                            <img
                                                src="{{ asset('storage/' . $thumbSrc) }}"
                                                alt=""
                                                width="40"
                                                height="40"
                                                class="rounded"
                                                style="object-fit: cover;">
                                        @else
                                            <div class="rounded d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;background:var(--primary-soft);color:var(--primary);">
                                                <i class="ph ph-folder"></i>
                                            </div>
                                        @endif
                                        <span class="fw-semibold">{{ $project->title }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-secondary">{{ $project->category->name ?? '—' }}</span>
                                </td>
                                <td>
                                    @if($project->status)
                                        <span class="badge-status published">Published</span>
                                    @else
                                        <span class="badge-status draft">Draft</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">
                                    {{ $project->created_at?->format('M j, Y') }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ url('/admin/project/' . $project->id . '/edit') }}"
                                       class="btn btn-icon"
                                       title="Edit">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection