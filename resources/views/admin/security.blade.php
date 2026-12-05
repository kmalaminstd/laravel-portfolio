@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Security Settings</h1>
        <p>Manage your account security and active sessions</p>
    </div>
</div>

<div class="row g-4">
    {{-- Change Password --}}
    <div class="col-xl-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Change Password</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/security/password') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password" minlength="8">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Min 8 chars, upper & lower case, number, symbol.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="revoke_sessions" class="form-check-input" id="revokeSessions">
                        <label class="form-check-label" for="revokeSessions">Log out of all other devices after password change</label>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-key me-1"></i>
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Active Sessions --}}
    <div class="col-xl-6">
        <div class="admin-card h-100">
            <div class="admin-card-header d-flex justify-content-between align-items-center">
                <h2 class="admin-card-title mb-0">Active Sessions</h2>
                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#revokeAllModal">
                    <i class="ph ph-sign-out me-1"></i>
                    Revoke All Other Sessions
                </button>
            </div>
            <div class="admin-card-body p-0">
                @if($loginHistory->isEmpty())
                    <x-admin.empty-state
                        icon="ph-clock"
                        title="No session history"
                        description="Your login sessions will appear here."
                    />
                @else
                    <div class="session-list">
                        @foreach($loginHistory as $session)
                            <div class="session-item {{ $session->is_current ? 'current' : '' }}">
                                <div class="session-info">
                                    <div class="session-meta">
                                        @if($session->is_current)
                                            <span class="badge bg-primary bg-opacity-10 text-primary"><i class="ph ph-circle me-1"></i> Current Session</span>
                                        @endif
                                        <span class="text-secondary small ms-2">
                                            {{ $session->logged_in_at->format('M j, Y h:i A') }}
                                        </span>
                                    </div>
                                    <div class="session-details">
                                        @if($session->device)
                                            <span class="me-3"><i class="ph ph-{{ $session->device === 'mobile' ? 'phone' : ($session->device === 'tablet' ? 'tablet' : 'monitor') }} me-1"></i>{{ ucfirst($session->device) }}</span>
                                        @endif
                                        @if($session->browser)
                                            <span class="me-3"><i class="ph ph-browser me-1"></i>{{ $session->browser }}</span>
                                        @endif
                                        @if($session->os)
                                            <span class="me-3"><i class="ph ph-device-mobile me-1"></i>{{ $session->os }}</span>
                                        @endif
                                        @if($session->location)
                                            <span class="me-3"><i class="ph ph-map-pin me-1"></i>{{ $session->location }}</span>
                                        @endif
                                        @if($session->ip_address)
                                            <span class="text-muted small">{{ $session->ip_address }}</span>
                                        @endif
                                    </div>
                                </div>
                                @if(!$session->is_current)
                                    <form method="POST" action="{{ url('/admin/security/session/' . $session->id . '/revoke') }}" class="d-inline" onsubmit="return confirm('Revoke this session?');">
                                        @csrf
                                        <button class="btn btn-icon-sm danger" title="Revoke session">
                                            <i class="ph ph-x-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Security Recommendations --}}
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Security Recommendations</h2>
            </div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="recommendation-card">
                            <div class="recommendation-icon success"><i class="ph ph-shield-check"></i></div>
                            <h6>Strong Password</h6>
                            <p class="text-secondary small mb-0">Your password meets complexity requirements. Consider using a password manager.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="recommendation-card">
                            <div class="recommendation-icon warning"><i class="ph ph-devices"></i></div>
                            <h6>Session Management</h6>
                            <p class="text-secondary small mb-0">{{ $loginHistory->where('is_current', false)->count() }} other active session(s). Review and revoke unused sessions.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="recommendation-card">
                            <div class="recommendation-icon info"><i class="ph ph-key"></i></div>
                            <h6>Two-Factor Authentication</h6>
                            <p class="text-secondary small mb-0">2FA is not yet implemented. Consider enabling when available for added security.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Revoke All Sessions Modal --}}
<div class="modal fade" id="revokeAllModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ url('/admin/security/sessions/revoke') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Revoke All Other Sessions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>This will log you out of all devices except the current one. You'll need to log in again on other devices.</p>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required autocomplete="current-password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Revoke All Sessions</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
.session-list { max-height: 400px; overflow-y: auto; }
.session-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1rem;
    border-bottom: 1px solid #f1f3f5;
    gap: 1rem;
}
.session-item:last-child { border-bottom: none; }
.session-item.current { background: #f0f7ff; }
.session-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem; }
.session-details { display: flex; flex-wrap: wrap; gap: 0.5rem; font-size: 0.8rem; color: #6c757d; }
.btn-icon-sm { width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; background: #fff; border: 1px solid #dee2e6; }
.btn-icon-sm.danger { color: #dc3545; border-color: #f5c2c7; }
.btn-icon-sm.danger:hover { background: #fff1f2; border-color: #dc3545; }

.recommendation-card {
    padding: 1.25rem;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid #e9ecef;
    height: 100%;
}
.recommendation-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: #fff;
    margin-bottom: 0.75rem;
}
.recommendation-icon.success { background: #198754; }
.recommendation-icon.warning { background: #ffc107; color: #000; }
.recommendation-icon.info { background: #0dcaf0; }
.recommendation-card h6 { font-size: 0.9rem; font-weight: 600; margin-bottom: 0.375rem; }
</style>
@endpush