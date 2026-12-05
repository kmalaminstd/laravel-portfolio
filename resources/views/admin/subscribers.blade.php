@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Subscribers</h1>
        <p>Manage newsletter & updates subscribers</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Subscribers</h2>
                    <p class="admin-card-subtitle">{{ $subscribers->total() }} total subscribers</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($subscribers->isEmpty())
                    <x-admin.empty-state
                        icon="ph-users"
                        title="No subscribers yet"
                        description="When visitors subscribe on your site, they will appear here."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Email Address</th>
                                    <th>Subscribed At</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subscribers as $index => $subscriber)
                                    <tr>
                                        <td>{{ $subscribers->firstItem() + $index }}</td>
                                        <td class="fw-medium">{{ $subscriber->email }}</td>
                                        <td class="text-secondary small">
                                            {{ $subscriber->subscribed_at ? $subscriber->subscribed_at->format('M j, Y h:i A') : $subscriber->created_at->format('M j, Y h:i A') }}
                                        </td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ url('/admin/subscriber/' . $subscriber->id) }}" class="d-inline" onsubmit="return confirm('Remove this subscriber?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-icon danger" title="Delete subscriber">
                                                    <i class="ph ph-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($subscribers->hasPages())
                        <div class="p-3 border-top">
                            {{ $subscribers->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
