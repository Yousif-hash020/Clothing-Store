@extends('admin.layouts.app')

@section('title', 'User Management')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-users me-3" style="color: #667eea;"></i>Customer Management
            </h1>
            <p class="text-muted mb-0">Manage your store customers, view their details, and control their access.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-download me-1"></i>Export
            </button>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add Customer
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card filter-card mb-4 shadow-sm">
    <div class="card-header bg-light">
        <h5 class="card-title mb-0">
            <i class="fas fa-filter me-2"></i>Search & Filter Customers
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Search Customers</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Search by name, email...">
                </div>
            </div>
            <div class="col-md-2">
                <label for="role" class="form-label">Customer Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="">All Roles</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Regular</option>
                    <option value="premium" {{ request('role') == 'premium' ? 'selected' : '' }}>Premium</option>
                    <option value="vip" {{ request('role') == 'vip' ? 'selected' : '' }}>VIP</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Account Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-search me-1"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-refresh me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card users-table-card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-users me-2"></i>Customer Database
        </h5>
        <div class="table-stats">
            <span class="badge bg-primary rounded-pill">{{ $users->total() ?? 0 }} Total</span>
        </div>
    </div>
    <div class="card-body">
        <!-- Bulk Actions -->
        <form id="bulk-action-form" method="POST" action="{{ route('admin.users.bulk-action') }}">
            @csrf
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2 align-items-center">
                    <select class="form-select" name="action" required style="width: 200px;">
                        <option value="">Select Action</option>
                        <option value="activate">Activate Selected</option>
                        <option value="deactivate">Deactivate Selected</option>
                        <option value="delete">Delete Selected</option>
                    </select>
                    <button type="submit" class="btn btn-primary" id="applyBulkAction">
                        <i class="fas fa-bolt me-1"></i>Apply
                    </button>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-secondary" id="clearSelection">
                        <i class="fas fa-times me-1"></i>Clear Selection
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="select-all">
                                </div>
                            </th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="text-center">
                                    <div class="form-check">
                                        <input class="form-check-input user-checkbox" type="checkbox" name="user_ids[]" value="{{ $user->id }}">
                                    </div>
                                </td>
                                <td>{{ $user->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-2">
                                            <div class="avatar-initial rounded-circle bg-primary text-white">
                                                {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div>
                                            <strong>{{ $user->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $user->name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-info rounded-pill px-3 py-2">{{ $user->role_display }}</span>
                                </td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success rounded-pill px-3 py-2">Active</span>
                                    @else
                                        <span class="badge bg-danger rounded-pill px-3 py-2">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->last_login_at)
                                        <small>{{ $user->last_login_at->format('M d, Y g:i A') }}</small>
                                    @else
                                        <small class="text-muted">Never</small>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $user->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li>
                                                    <a href="{{ route('admin.users.show', $user) }}" class="dropdown-item">
                                                        <i class="fas fa-eye me-2"></i>View Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('admin.users.edit', $user) }}" class="dropdown-item">
                                                        <i class="fas fa-edit me-2"></i>Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure?')">
                                                            <i class="fas fa-{{ $user->is_active ? 'user-times' : 'user-check' }} me-2"></i>
                                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                        </button>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No users found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>
    
    <!-- Pagination -->
    <div class="card-footer bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="text-muted">Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users</span>
            </div>
            <div class="pagination-container">
                {{ $users->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-initial {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 600;
    }
    
    .filter-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: none;
    }
    
    .users-table-card {
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    
    .users-table-card .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1rem 1.25rem;
    }
    
    .users-table-card .card-title {
        color: #2d3748;
    }
    
    .table-stats .badge {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    
    .table thead th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #495057;
    }
    
    .table tbody tr {
        transition: all 0.3s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
        transform: scale(1.01);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .avatar {
        width: 45px;
        height: 45px;
    }
    
    .avatar-initial {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .btn-group .btn {
        margin: 0 2px;
        border-radius: 0.375rem !important;
        transition: all 0.3s ease;
    }
    
    .btn-group .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .bulk-actions-card {
        background: linear-gradient(135deg, #fff3cd 0%, #ffffff 100%);
        border: 1px solid #ffeaa7;
        border-radius: 0.75rem;
    }
    
    /* We're removing these pagination styles as they're now included globally */
    /* The styles are now in resources/views/admin/layouts/pagination-styles.blade.php */
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Select all checkbox functionality
        const selectAllCheckbox = document.getElementById('select-all');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        
        selectAllCheckbox.addEventListener('change', function() {
            userCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Clear selection button
        const clearSelectionBtn = document.getElementById('clearSelection');
        clearSelectionBtn.addEventListener('click', function() {
            selectAllCheckbox.checked = false;
            userCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
        });
        
        // Apply bulk action with confirmation
        const bulkActionForm = document.getElementById('bulk-action-form');
        const applyBulkActionBtn = document.getElementById('applyBulkAction');
        
        applyBulkActionBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const selectedUsers = document.querySelectorAll('.user-checkbox:checked');
            const actionSelect = bulkActionForm.querySelector('select[name="action"]');
            
            if (selectedUsers.length === 0) {
                alert('Please select at least one user.');
                return;
            }
            
            if (!actionSelect.value) {
                alert('Please select an action to perform.');
                return;
            }
            
            if (actionSelect.value === 'delete') {
                if (!confirm('Are you sure you want to delete all selected users? This action cannot be undone.')) {
                    return;
                }
            } else {
                if (!confirm('Are you sure you want to ' + actionSelect.value + ' all selected users?')) {
                    return;
                }
            }
            
            bulkActionForm.submit();
        });

        // Update select all based on individual checkboxes
        $('.user-checkbox').change(function() {
            if ($('.user-checkbox:checked').length === $('.user-checkbox').length) {
                $('#select-all').prop('checked', true);
            } else {
                $('#select-all').prop('checked', false);
            }
        });

        // Bulk action form validation
        $('#bulk-action-form').submit(function(e) {
            if ($('.user-checkbox:checked').length === 0) {
                e.preventDefault();
                alert('Please select at least one user.');
                return false;
            }
        });
    });
</script>
@endpush