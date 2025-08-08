@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-tachometer-alt me-3" style="color: #667eea;"></i>Dashboard Overview
            </h1>
            <p class="text-muted mb-0">Welcome back, {{ Auth::guard('admin')->user()->name }}! Here's what's happening at your store.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-download me-1"></i>Export Report
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Quick Add
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Total Customers</div>
                        <div class="stats-value">{{ $totalUsers }}</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> 12% from last month
                        </div>
                    </div>
                    <div class="stats-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Active Customers</div>
                        <div class="stats-value">{{ $activeUsers }}</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> 8% from last month
                        </div>
                    </div>
                    <div class="stats-icon bg-success">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Total Products</div>
                        <div class="stats-value">1,247</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> 15% from last month
                        </div>
                    </div>
                    <div class="stats-icon bg-warning">
                        <i class="fas fa-tshirt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Stats Row -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
        <div class="card mini-stats-card">
            <div class="card-body text-center">
                <div class="mini-stats-icon bg-gradient-primary">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div class="mini-stats-value">1,247</div>
                <div class="mini-stats-label">Products</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
        <div class="card mini-stats-card">
            <div class="card-body text-center">
                <div class="mini-stats-icon bg-gradient-success">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="mini-stats-value">24</div>
                <div class="mini-stats-label">Categories</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
        <div class="card mini-stats-card">
            <div class="card-body text-center">
                <div class="mini-stats-icon bg-gradient-secondary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="mini-stats-value">{{ $totalUsers }}</div>
                <div class="mini-stats-label">Customers</div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Overview -->
<div class="row mb-4">
    <div class="col-xl-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2 text-success"></i>Top Categories
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="category-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="category-color bg-primary me-3"></div>
                                <span>Men's Clothing</span>
                            </div>
                            <span class="fw-bold">45%</span>
                        </div>
                        <div class="category-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="category-color bg-success me-3"></div>
                                <span>Women's Clothing</span>
                            </div>
                            <span class="fw-bold">32%</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="category-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="category-color bg-warning me-3"></div>
                                <span>Accessories</span>
                            </div>
                            <span class="fw-bold">15%</span>
                        </div>
                        <div class="category-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="category-color bg-info me-3"></div>
                                <span>Children's Clothing</span>
                            </div>
                            <span class="fw-bold">8%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Customers -->
<div class="row mb-4">
    <div class="col-xl-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2 text-primary"></i>Recent Customers
                </h5>
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-list me-1"></i>View All
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3">
                                                {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $user->full_name }}</div>
                                                <small class="text-muted">ID: #{{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-gradient-info">{{ $user->role_display }}</span>
                                    </td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge bg-gradient-success">Active</span>
                                        @else
                                            <span class="badge bg-gradient-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $user->created_at->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No customers found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bell me-2 text-warning"></i>Recent Activity
                </h5>
            </div>
            <div class="card-body">
                <div class="activity-feed">
                    <div class="activity-item">
                        <div class="activity-icon bg-success">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-text">New customer registered</div>
                            <div class="activity-time">2 minutes ago</div>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon bg-info">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-text">Product "Summer Dress" updated</div>
                            <div class="activity-time">2 hours ago</div>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon bg-primary">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-text">New category "Summer Collection" added</div>
                            <div class="activity-time">3 hours ago</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions and System Info -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2 text-warning"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.users.create') }}" class="quick-action-btn">
                            <div class="quick-action-icon bg-gradient-primary">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span class="quick-action-text">Add Customer</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.products.create') }}" class="quick-action-btn">
                            <div class="quick-action-icon bg-gradient-success">
                                <i class="fas fa-tshirt"></i>
                            </div>
                            <span class="quick-action-text">Add Product</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.categories.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon bg-gradient-info">
                                <i class="fas fa-tags"></i>
                            </div>
                            <span class="quick-action-text">Categories</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.users.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon bg-gradient-secondary">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="quick-action-text">Customers</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2 text-info"></i>System Information
                </h5>
            </div>
            <div class="card-body">
                <div class="system-info-item">
                    <div class="system-info-icon bg-primary">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="system-info-content">
                        <div class="system-info-label">Current Admin</div>
                        <div class="system-info-value">{{ Auth::guard('admin')->user()->name }}</div>
                    </div>
                </div>
                
                <div class="system-info-item">
                    <div class="system-info-icon bg-success">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="system-info-content">
                        <div class="system-info-label">Role & Permissions</div>
                        <div class="system-info-value">{{ ucfirst(Auth::guard('admin')->user()->role) }}</div>
                    </div>
                </div>
                
                <div class="system-info-item">
                    <div class="system-info-icon bg-warning">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="system-info-content">
                        <div class="system-info-label">Admin Email</div>
                        <div class="system-info-value">{{ Auth::guard('admin')->user()->email }}</div>
                    </div>
                </div>
                
                <div class="system-info-item">
                    <div class="system-info-icon bg-info">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="system-info-content">
                        <div class="system-info-label">Session Time</div>
                        <div class="system-info-value">{{ now()->format('M d, Y g:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .stats-card {
        border: none;
        border-radius: 1rem;
        background: white;
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .stats-label {
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    
    .stats-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    
    .stats-change {
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .stats-change.positive {
        color: #38a169;
    }
    
    .stats-change.negative {
        color: #e53e3e;
    }
    
    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }
    
    .mini-stats-card {
        border: none;
        border-radius: 1rem;
        background: white;
        transition: all 0.3s ease;
    }
    
    .mini-stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    
    .mini-stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.25rem;
        color: white;
    }
    
    .mini-stats-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    
    .mini-stats-label {
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #00d4aa, #00b4d8);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #ff9500, #ff6b35);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
    }
    
    .bg-gradient-danger {
        background: linear-gradient(135deg, #fa709a, #fee140);
    }
    
    .bg-gradient-secondary {
        background: linear-gradient(135deg, #a8edea, #fed6e3);
    }
    
    .chart-placeholder {
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-radius: 0.5rem;
        color: #6c757d;
    }
    
    .category-item {
        padding: 0.75rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .category-item:last-child {
        border-bottom: none;
    }
    
    .category-color {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .activity-feed {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .activity-item {
        display: flex;
        align-items: flex-start;
        padding: 1rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .activity-item:last-child {
        border-bottom: none;
    }
    
    .activity-icon {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: white;
        font-size: 0.875rem;
        flex-shrink: 0;
    }
    
    .activity-content {
        flex-grow: 1;
    }
    
    .activity-text {
        font-weight: 500;
        color: #2d3748;
        margin-bottom: 0.25rem;
    }
    
    .activity-time {
        font-size: 0.75rem;
        color: #6c757d;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
    }
    
    .quick-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        padding: 1.5rem 1rem;
        border-radius: 1rem;
        transition: all 0.3s ease;
        background: white;
        border: 1px solid #eee;
        color: #2d3748;
    }
    
    .quick-action-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        color: #2d3748;
        text-decoration: none;
    }
    
    .quick-action-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
        font-size: 1.25rem;
        color: white;
    }
    
    .quick-action-text {
        font-size: 0.875rem;
        font-weight: 500;
        text-align: center;
    }
    
    .system-info-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .system-info-item:last-child {
        border-bottom: none;
    }
    
    .system-info-icon {
        width: 40px;
        height: 40px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1rem;
        color: white;
        flex-shrink: 0;
    }
    
    .system-info-content {
        flex-grow: 1;
    }
    
    .system-info-label {
        font-size: 0.875rem;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }
    
    .system-info-value {
        font-weight: 600;
        color: #2d3748;
    }
</style>
@endpush

@push('scripts')
<script>
    // Custom scripts can be added here if needed
</script>
@endpush