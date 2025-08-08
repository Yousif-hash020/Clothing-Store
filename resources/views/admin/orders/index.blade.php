@extends('admin.layouts.app')

@section('title', 'Order Management')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-shopping-cart me-3" style="color: #667eea;"></i>Order Management
            </h1>
            <p class="text-muted mb-0">Track and manage customer orders, process payments, and handle fulfillment.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-download me-1"></i>Export Orders
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Manual Order
            </button>
        </div>
    </div>
</div>

<!-- Order Stats -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Total Orders</div>
                        <div class="stats-value">2,847</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> +12% this month
                        </div>
                    </div>
                    <div class="stats-icon bg-primary">
                        <i class="fas fa-shopping-bag"></i>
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
                        <div class="stats-label">Pending Orders</div>
                        <div class="stats-value">23</div>
                        <div class="stats-change negative">
                            <i class="fas fa-clock"></i> Need processing
                        </div>
                    </div>
                    <div class="stats-icon bg-warning">
                        <i class="fas fa-hourglass-half"></i>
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
                        <div class="stats-label">Total Revenue</div>
                        <div class="stats-value">$45,892</div>
                        <div class="stats-change positive">
                            <i class="fas fa-dollar-sign"></i> +8% this month
                        </div>
                    </div>
                    <div class="stats-icon bg-success">
                        <i class="fas fa-chart-line"></i>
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
                        <div class="stats-label">Avg Order Value</div>
                        <div class="stats-value">$161</div>
                        <div class="stats-change positive">
                            <i class="fas fa-chart-bar"></i> +5% increase
                        </div>
                    </div>
                    <div class="stats-icon bg-info">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Coming Soon Section -->
<div class="card coming-soon-card">
    <div class="card-body text-center py-5">
        <div class="coming-soon-icon mb-4">
            <i class="fas fa-shipping-fast"></i>
        </div>
        <h2 class="coming-soon-title mb-3">Order Management System</h2>
        <p class="coming-soon-text mb-4">
            A comprehensive order management system is in development to streamline your order processing workflow.
        </p>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="feature-item">
                            <i class="fas fa-list-alt text-primary"></i>
                            <h6>Order Tracking</h6>
                            <p>Real-time order status updates from placement to delivery</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature-item">
                            <i class="fas fa-credit-card text-success"></i>
                            <h6>Payment Processing</h6>
                            <p>Integrated payment gateway with refund management</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature-item">
                            <i class="fas fa-truck text-warning"></i>
                            <h6>Shipping Integration</h6>
                            <p>Connect with major shipping providers for automated labels</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature-item">
                            <i class="fas fa-envelope text-info"></i>
                            <h6>Customer Communication</h6>
                            <p>Automated emails for order confirmations and updates</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-primary">
            <i class="fas fa-info-circle me-2"></i>
            Coming Soon! This powerful order management system will revolutionize how you handle orders.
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
    
    .feature-item {
        text-align: center;
        padding: 1.5rem;
        background: white;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        height: 100%;
    }
    
    .feature-item i {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .feature-item h6 {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
    }
    
    .feature-item p {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0;
    }
</style>
@endpush