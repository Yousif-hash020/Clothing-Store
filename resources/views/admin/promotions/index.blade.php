@extends('admin.layouts.app')

@section('title', 'Promotions & Coupons')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-percentage me-3" style="color: #667eea;"></i>Promotions & Coupons
            </h1>
            <p class="text-muted mb-0">Create and manage promotional campaigns, discount codes, and special offers.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-tags me-1"></i>Bulk Create
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>New Promotion
            </button>
        </div>
    </div>
</div>

<div class="card coming-soon-card">
    <div class="card-body text-center py-5">
        <div class="coming-soon-icon mb-4">
            <i class="fas fa-rocket"></i>
        </div>
        <h2 class="coming-soon-title mb-3">Marketing & Promotions Hub</h2>
        <p class="coming-soon-text mb-4">
            Launch powerful marketing campaigns and boost your sales with our upcoming promotion management system.
        </p>
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="promo-feature">
                            <i class="fas fa-percentage text-danger"></i>
                            <h6>Discount Codes</h6>
                            <p>Create percentage or fixed amount discounts</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="promo-feature">
                            <i class="fas fa-gift text-success"></i>
                            <h6>BOGO Offers</h6>
                            <p>Buy one get one free promotions</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="promo-feature">
                            <i class="fas fa-shipping-fast text-primary"></i>
                            <h6>Free Shipping</h6>
                            <p>Conditional free shipping offers</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="promo-feature">
                            <i class="fas fa-calendar text-warning"></i>
                            <h6>Flash Sales</h6>
                            <p>Time-limited special promotions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-success">
            <i class="fas fa-magic me-2"></i>
            Get ready to supercharge your sales with advanced promotion tools!
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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
    
    .promo-feature {
        text-align: center;
        padding: 2rem 1rem;
        background: white;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        height: 100%;
        transition: all 0.3s ease;
    }
    
    .promo-feature:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .promo-feature i {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    
    .promo-feature h6 {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
    }
    
    .promo-feature p {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0;
    }
</style>
@endpush