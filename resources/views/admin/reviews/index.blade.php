@extends('admin.layouts.app')

@section('title', 'Reviews & Ratings')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-star me-3" style="color: #667eea;"></i>Reviews & Ratings
            </h1>
            <p class="text-muted mb-0">Manage customer feedback, moderate reviews, and showcase testimonials.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-filter me-1"></i>Filter Reviews
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add Testimonial
            </button>
        </div>
    </div>
</div>

<!-- Review Stats -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Total Reviews</div>
                        <div class="stats-value">1,847</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> +15% this month
                        </div>
                    </div>
                    <div class="stats-icon bg-primary">
                        <i class="fas fa-comments"></i>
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
                        <div class="stats-label">Average Rating</div>
                        <div class="stats-value">4.8</div>
                        <div class="stats-change positive">
                            <i class="fas fa-star"></i> Excellent
                        </div>
                    </div>
                    <div class="stats-icon bg-warning">
                        <i class="fas fa-star"></i>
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
                        <div class="stats-label">Pending Reviews</div>
                        <div class="stats-value">12</div>
                        <div class="stats-change negative">
                            <i class="fas fa-clock"></i> Need moderation
                        </div>
                    </div>
                    <div class="stats-icon bg-info">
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
                        <div class="stats-label">Response Rate</div>
                        <div class="stats-value">92%</div>
                        <div class="stats-change positive">
                            <i class="fas fa-reply"></i> Great engagement
                        </div>
                    </div>
                    <div class="stats-icon bg-success">
                        <i class="fas fa-reply-all"></i>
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
            <i class="fas fa-star-half-alt"></i>
        </div>
        <h2 class="coming-soon-title mb-3">Review Management System</h2>
        <p class="coming-soon-text mb-4">
            A comprehensive review and rating system to help you manage customer feedback effectively.
        </p>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="feature-preview">
                            <i class="fas fa-eye text-primary"></i>
                            <h6>Review Moderation</h6>
                            <p>Approve, reject, or edit customer reviews before publishing</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature-preview">
                            <i class="fas fa-reply text-success"></i>
                            <h6>Response Management</h6>
                            <p>Respond to customer reviews and engage with feedback</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature-preview">
                            <i class="fas fa-chart-bar text-warning"></i>
                            <h6>Rating Analytics</h6>
                            <p>Track rating trends and identify improvement areas</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature-preview">
                            <i class="fas fa-trophy text-info"></i>
                            <h6>Testimonial Showcase</h6>
                            <p>Feature the best reviews on your store homepage</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-warning">
            <i class="fas fa-construction me-2"></i>
            Review management features are being developed. Coming soon!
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
        color: #ffc107;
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
    
    .feature-preview {
        text-align: center;
        padding: 2rem 1rem;
        background: white;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        height: 100%;
        transition: all 0.3s ease;
    }
    
    .feature-preview:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .feature-preview i {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .feature-preview h6 {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
    }
    
    .feature-preview p {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0;
    }
</style>
@endpush