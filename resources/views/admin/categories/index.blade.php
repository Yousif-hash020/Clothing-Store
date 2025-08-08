@extends('admin.layouts.app')

@section('title', 'Category Management')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-tags me-3" style="color: #667eea;"></i>Category Management
            </h1>
            <p class="text-muted mb-0">Organize your products into categories and subcategories for better navigation.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-sort me-1"></i>Reorder Categories
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add Category
            </button>
        </div>
    </div>
</div>

<!-- Category Stats -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Total Categories</div>
                        <div class="stats-value">24</div>
                        <div class="stats-change positive">
                            <i class="fas fa-plus"></i> 3 new this month
                        </div>
                    </div>
                    <div class="stats-icon bg-primary">
                        <i class="fas fa-tags"></i>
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
                        <div class="stats-label">Main Categories</div>
                        <div class="stats-value">8</div>
                        <div class="stats-change positive">
                            <i class="fas fa-layer-group"></i> Well organized
                        </div>
                    </div>
                    <div class="stats-icon bg-success">
                        <i class="fas fa-layer-group"></i>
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
                        <div class="stats-label">Subcategories</div>
                        <div class="stats-value">16</div>
                        <div class="stats-change positive">
                            <i class="fas fa-sitemap"></i> Good structure
                        </div>
                    </div>
                    <div class="stats-icon bg-info">
                        <i class="fas fa-sitemap"></i>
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
                        <div class="stats-label">Most Popular</div>
                        <div class="stats-value">Men's</div>
                        <div class="stats-change positive">
                            <i class="fas fa-fire"></i> 450 products
                        </div>
                    </div>
                    <div class="stats-icon bg-warning">
                        <i class="fas fa-fire"></i>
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
                    <i class="fas fa-construction"></i>
                </div>
                <h2 class="coming-soon-title mb-3">Category Management System</h2>
                <p class="coming-soon-text mb-4">
                    A powerful category management system is being developed to help you organize your clothing store efficiently.
                </p>
                
                <div class="row justify-content-center mb-4">
                    <div class="col-md-10">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="feature-preview">
                                    <div class="feature-preview-icon bg-primary">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                    <h6>Create Categories</h6>
                                    <p class="small text-muted">Add main categories and subcategories with descriptions</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="feature-preview">
                                    <div class="feature-preview-icon bg-success">
                                        <i class="fas fa-sort"></i>
                                    </div>
                                    <h6>Drag & Drop</h6>
                                    <p class="small text-muted">Reorder categories with intuitive drag and drop</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="feature-preview">
                                    <div class="feature-preview-icon bg-info">
                                        <i class="fas fa-chart-pie"></i>
                                    </div>
                                    <h6>Analytics</h6>
                                    <p class="small text-muted">Track category performance and popularity</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    This feature will be available in the next update. Stay tuned!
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
        color: #38a169;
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
    
    .feature-preview {
        text-align: center;
        padding: 1.5rem;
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
    
    .feature-preview-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 1.25rem;
    }
    
    .feature-preview h6 {
        color: #2d3748;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
</style>
@endpush