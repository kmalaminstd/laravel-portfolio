@extends('layouts.home-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Subscribers</h1>
        <p>Manage your newsletter subscribers</p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-8">
            @if($subscribers->isEmpty())
                <x-admin.empty-state
                    icon="ph-users"
                    title="No subscribers yet"
                    description="Visitors haven't subscribed yet. They will appear here when they sign up."
                />
            @else
                <div class="admin-card h-100">
                    <div class="admin-card-header">
                        <h2 class="admin-card-title">All Subscribers</h2>
                    </div>
                    <div class="admin-card-body">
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
                                            <span class="badge bg-success bg-opacity-10">{{ $subscriber->email }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection