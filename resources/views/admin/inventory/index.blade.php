@extends('admin.layouts.app')

@section('title', 'Inventory Management')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-boxes me-3" style="color: #667eea;"></i>Inventory Management
            </h1>
            <p class="text-muted mb-0">Track stock levels, manage inventory, and monitor product availability.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-warning">
                <i class="fas fa-exclamation-triangle me-1"></i>Low Stock Alert
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Stock Update
            </button>
        </div>
    </div>
</div>

<!-- Inventory Overview -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Total Items</div>
                        <div class="stats-value">15,847</div>
                        <div class="stats-change positive">
                            <i class="fas fa-boxes"></i> All products
                        </div>
                    </div>
                    <div class="stats-icon bg-primary">
                        <i class="fas fa-cubes"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">In Stock</div>
                        <div class="stats-value">13,245</div>
                        <div class="stats-change positive">
                            <i class="fas fa-check"></i> 83.6% available
                        </div>
                    </div>
                    <div class="stats-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Low Stock</div>
                        <div class="stats-value">127</div>
                        <div class="stats-change negative">
                            <i class="fas fa-exclamation-triangle"></i> Need restock
                        </div>
                    </div>
                    <div class="stats-icon bg-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Out of Stock</div>
                        <div class="stats-value">2,475</div>
                        <div class="stats-change negative">
                            <i class="fas fa-times"></i> 15.6% unavailable
                        </div>
                    </div>
                    <div class="stats-icon bg-danger">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inventory Alerts -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card alert-card">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bell me-2"></i>Inventory Alerts
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="alert-item">
                            <div class="alert-icon bg-danger">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="alert-content">
                                <h6>Critical Stock</h6>
                                <p class="mb-0">23 items completely out of stock</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert-item">
                            <div class="alert-icon bg-warning">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <div class="alert-content">
                                <h6>Low Stock Warning</h6>
                                <p class="mb-0">127 items below minimum threshold</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert-item">
                            <div class="alert-icon bg-info">
                                <i class="fas fa-info"></i>
                            </div>
                            <div class="alert-content">
                                <h6>Restock Scheduled</h6>
                                <p class="mb-0">45 items scheduled for restock</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Coming Soon Section -->
<div class="row">
    <div class="col-12">
        <div class="card coming-soon-card">
            <div class="card-body text-center py-5">
                <div class="coming-soon-icon mb-4">
                    <i class="fas fa-tools"></i>
                </div>
                <h2 class="coming-soon-title mb-3">Advanced Inventory System</h2>
                <p class="coming-soon-text mb-4">
                    We're developing a comprehensive inventory management system with real-time tracking and automated alerts.
                </p>
                
                <div class="row justify-content-center mb-4">
                    <div class="col-md-10">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="feature-box">
                                    <i class="fas fa-chart-line text-primary"></i>
                                    <h6>Real-time Tracking</h6>
                                    <small>Live inventory updates</small>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="feature-box">
                                    <i class="fas fa-bell text-warning"></i>
                                    <h6>Smart Alerts</h6>
                                    <small>Automated low stock notifications</small>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="feature-box">
                                    <i class="fas fa-sync text-success"></i>
                                    <h6>Auto Reorder</h6>
                                    <small>Automatic purchase orders</small>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="feature-box">
                                    <i class="fas fa-mobile-alt text-info"></i>
                                    <h6>Barcode Scanner</h6>
                                    <small>Quick stock updates</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 60%"></div>
                </div>
                <p class="text-muted mb-4">Development Progress: 60% Complete</p>
                
                <button class="btn btn-primary" onclick="showComingSoon('Inventory Management')">
                    <i class="fas fa-rocket me-1"></i>Coming Soon!
                </button>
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
    
    .alert-card {
        border: none;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
    }
    
    .alert-item {
        display: flex;
        align-items: center;
        padding: 1rem;
        background: white;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
    }
    
    .alert-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: white;
        font-size: 1rem;
    }
    
    .alert-content h6 {
        margin-bottom: 0.25rem;
        font-weight: 600;
        color: #2d3748;
    }
    
    .alert-content p {
        color: #6c757d;
        font-size: 0.875rem;
    }
    
    .coming-soon-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: none;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .coming-soon-icon {
        font-size: 4rem;
        color: #667eea;
    }
    
    .coming-soon-title {
        color: #2d3748;
        font-weight: 700;
    }
    
    .coming-soon-text {
        color: #6c757d;
        font-size: 1.125rem;
        line-height: 1.6;
    }
    
    .feature-box {
        text-align: center;
        padding: 1.5rem 1rem;
    }
    
    .feature-box i {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .feature-box h6 {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    
    .feature-box small {
        color: #6c757d;
    }
</style>
@endpush