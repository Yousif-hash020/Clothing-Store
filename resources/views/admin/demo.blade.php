@extends('admin.layouts.app')

@section('title', 'Coming Soon Features')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-rocket me-3" style="color: #667eea;"></i>Coming Soon Features
            </h1>
            <p class="text-muted mb-0">Exciting new features are being developed for your clothing store admin panel.</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Product Management -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card feature-card">
            <div class="card-body text-center">
                <div class="feature-icon bg-gradient-primary mb-3">
                    <i class="fas fa-tshirt"></i>
                </div>
                <h5 class="card-title">Product Management</h5>
                <p class="card-text">Add, edit, and organize your clothing inventory with advanced features like image galleries, size variants, and stock tracking.</p>
                <div class="feature-status">
                    <span class="badge bg-warning">In Development</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Management -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card feature-card">
            <div class="card-body text-center">
                <div class="feature-icon bg-gradient-success mb-3">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h5 class="card-title">Order Management</h5>
                <p class="card-text">Track orders, manage fulfillment, handle returns, and communicate with customers throughout the order lifecycle.</p>
                <div class="feature-status">
                    <span class="badge bg-info">Planning</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Management -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card feature-card">
            <div class="card-body text-center">
                <div class="feature-icon bg-gradient-warning mb-3">
                    <i class="fas fa-boxes"></i>
                </div>
                <h5 class="card-title">Inventory Management</h5>
                <p class="card-text">Real-time stock levels, low stock alerts, automatic reordering, and comprehensive inventory analytics.</p>
                <div class="feature-status">
                    <span class="badge bg-warning">In Development</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics & Reports -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card feature-card">
            <div class="card-body text-center">
                <div class="feature-icon bg-gradient-info mb-3">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h5 class="card-title">Analytics & Reports</h5>
                <p class="card-text">Detailed sales reports, customer insights, trend analysis, and business intelligence dashboards.</p>
                <div class="feature-status">
                    <span class="badge bg-info">Planning</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Marketing Tools -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card feature-card">
            <div class="card-body text-center">
                <div class="feature-icon bg-gradient-purple mb-3">
                    <i class="fas fa-percentage"></i>
                </div>
                <h5 class="card-title">Marketing Tools</h5>
                <p class="card-text">Create promotions, manage coupon codes, run email campaigns, and track marketing performance.</p>
                <div class="feature-status">
                    <span class="badge bg-secondary">Coming Soon</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Reviews -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card feature-card">
            <div class="card-body text-center">
                <div class="feature-icon bg-gradient-danger mb-3">
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="card-title">Review Management</h5>
                <p class="card-text">Moderate customer reviews, respond to feedback, and showcase positive testimonials on your store.</p>
                <div class="feature-status">
                    <span class="badge bg-secondary">Coming Soon</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Timeline -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-timeline me-2"></i>Development Timeline
        </h5>
    </div>
    <div class="card-body">
        <div class="timeline-horizontal">
            <div class="timeline-item-h completed">
                <div class="timeline-marker-h bg-success">
                    <i class="fas fa-check"></i>
                </div>
                <div class="timeline-content-h">
                    <h6>User Management</h6>
                    <small>Completed</small>
                </div>
            </div>
            
            <div class="timeline-item-h active">
                <div class="timeline-marker-h bg-warning">
                    <i class="fas fa-cog fa-spin"></i>
                </div>
                <div class="timeline-content-h">
                    <h6>Product Management</h6>
                    <small>In Progress</small>
                </div>
            </div>
            
            <div class="timeline-item-h">
                <div class="timeline-marker-h bg-secondary">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="timeline-content-h">
                    <h6>Order Management</h6>
                    <small>Next Phase</small>
                </div>
            </div>
            
            <div class="timeline-item-h">
                <div class="timeline-marker-h bg-secondary">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="timeline-content-h">
                    <h6>Analytics</h6>
                    <small>Future</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .feature-card {
        transition: all 0.3s ease;
        border: none;
        height: 100%;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 2rem;
        color: white;
    }
    
    .bg-gradient-purple {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }
    
    .feature-status {
        margin-top: 1rem;
    }
    
    .timeline-horizontal {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        padding: 2rem 0;
    }
    
    .timeline-horizontal::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 10%;
        right: 10%;
        height: 2px;
        background: #dee2e6;
        z-index: 1;
    }
    
    .timeline-item-h {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
        z-index: 2;
        flex: 1;
    }
    
    .timeline-marker-h {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-bottom: 1rem;
        font-size: 1.2rem;
        border: 4px solid white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .timeline-content-h h6 {
        margin-bottom: 0.25rem;
        font-weight: 600;
    }
    
    .timeline-content-h small {
        color: #6c757d;
    }
    
    .timeline-item-h.completed .timeline-marker-h {
        background: #28a745;
    }
    
    .timeline-item-h.active .timeline-marker-h {
        background: #ffc107;
    }
    
    @media (max-width: 768px) {
        .timeline-horizontal {
            flex-direction: column;
        }
        
        .timeline-horizontal::before {
            top: 0;
            bottom: 0;
            left: 50%;
            right: auto;
            width: 2px;
            height: auto;
        }
        
        .timeline-item-h {
            margin-bottom: 2rem;
        }
    }
</style>
@endpush