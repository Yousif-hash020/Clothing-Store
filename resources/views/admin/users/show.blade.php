@extends('admin.layouts.app')

@section('title', 'View User')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-user me-2"></i>{{ $user->full_name }}
        @if($user->is_active)
            <span class="badge bg-success ms-2">Active</span>
        @else
            <span class="badge bg-danger ms-2">Inactive</span>
        @endif
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-{{ $user->is_active ? 'secondary' : 'success' }} btn-sm"
                        onclick="return confirm('Are you sure?')">
                    <i class="fas fa-{{ $user->is_active ? 'user-times' : 'user-check' }} me-1"></i>
                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to Users
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- User Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>User Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>User ID:</strong></td>
                                <td>#{{ $user->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>First Name:</strong></td>
                                <td>{{ $user->first_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Name:</strong></td>
                                <td>{{ $user->last_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Display Name:</strong></td>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>
                                    <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    @if($user->email_verified_at)
                                        <i class="fas fa-check-circle text-success ms-1" title="Email Verified"></i>
                                    @else
                                        <i class="fas fa-exclamation-circle text-warning ms-1" title="Email Not Verified"></i>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Role:</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $user->role_display }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Registered:</strong></td>
                                <td>{{ $user->created_at->format('M d, Y g:i A') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ $user->updated_at->format('M d, Y g:i A') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Login:</strong></td>
                                <td>
                                    @if($user->last_login_at)
                                        {{ $user->last_login_at->format('M d, Y g:i A') }}
                                    @else
                                        <span class="text-muted">Never</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Timeline -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Recent Activity
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Account Created</h6>
                            <p class="timeline-text">User registered their account</p>
                            <small class="text-muted">{{ $user->created_at->format('M d, Y g:i A') }}</small>
                        </div>
                    </div>
                    
                    @if($user->email_verified_at)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Email Verified</h6>
                            <p class="timeline-text">User verified their email address</p>
                            <small class="text-muted">{{ $user->email_verified_at->format('M d, Y g:i A') }}</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($user->last_login_at)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Last Login</h6>
                            <p class="timeline-text">User last accessed their account</p>
                            <small class="text-muted">{{ $user->last_login_at->format('M d, Y g:i A') }}</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($user->updated_at != $user->created_at)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Profile Updated</h6>
                            <p class="timeline-text">User profile was last modified</p>
                            <small class="text-muted">{{ $user->updated_at->format('M d, Y g:i A') }}</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- User Avatar -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar-lg mx-auto mb-3">
                    <div class="avatar-initial rounded-circle bg-primary text-white">
                        <h2 class="mb-0">{{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}</h2>
                    </div>
                </div>
                <h5 class="card-title">{{ $user->full_name }}</h5>
                <p class="card-text text-muted">{{ $user->email }}</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>Edit Profile
                    </a>
                    <a href="mailto:{{ $user->email }}" class="btn btn-outline-secondary">
                        <i class="fas fa-envelope me-1"></i>Send Email
                    </a>
                </div>
            </div>
        </div>

        <!-- User Stats -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">0</h4>
                            <small class="text-muted">Orders</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">$0.00</h4>
                        <small class="text-muted">Total Spent</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-{{ $user->is_active ? 'warning' : 'success' }} btn-sm w-100"
                                onclick="return confirm('Are you sure?')">
                            <i class="fas fa-{{ $user->is_active ? 'user-times' : 'user-check' }} me-1"></i>
                            {{ $user->is_active ? 'Deactivate User' : 'Activate User' }}
                        </button>
                    </form>
                    
                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                        <i class="fas fa-key me-1"></i>Reset Password
                    </button>
                    
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100"
                                onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                            <i class="fas fa-trash me-1"></i>Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset User Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>This will generate a temporary password for the user. The user will need to change it on their next login.</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Make sure to communicate the new password to the user securely.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">Generate New Password</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-lg {
        width: 80px;
        height: 80px;
    }
    
    .avatar-initial {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-marker {
        position: absolute;
        left: -37px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: -31px;
        top: 10px;
        bottom: 0;
        width: 1px;
        background: #dee2e6;
    }

    .timeline-title {
        margin-bottom: 5px;
        font-size: 14px;
        font-weight: 600;
    }

    .timeline-text {
        margin-bottom: 5px;
        font-size: 13px;
        color: #6c757d;
    }
</style>
@endpush