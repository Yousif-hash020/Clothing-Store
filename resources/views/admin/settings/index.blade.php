@extends('admin.layouts.app')

@section('title', 'Store Settings')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-cog me-3" style="color: #667eea;"></i>Store Settings
            </h1>
            <p class="text-muted mb-0">Configure your store settings, payment methods, shipping options, and more.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-undo me-1"></i>Reset to Defaults
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>Save All Changes
            </button>
        </div>
    </div>
</div>

<!-- Settings Categories -->
<div class="row">
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card settings-card">
            <div class="card-body text-center">
                <div class="settings-icon bg-primary mb-3">
                    <i class="fas fa-store"></i>
                </div>
                <h5 class="card-title">General Settings</h5>
                <p class="card-text">Store name, description, contact information, and basic configurations.</p>
                <button class="btn btn-outline-primary">
                    <i class="fas fa-cog me-1"></i>Configure
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card settings-card">
            <div class="card-body text-center">
                <div class="settings-icon bg-success mb-3">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h5 class="card-title">Payment Settings</h5>
                <p class="card-text">Configure payment gateways, currencies, and transaction settings.</p>
                <button class="btn btn-outline-success">
                    <i class="fas fa-dollar-sign me-1"></i>Setup
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card settings-card">
            <div class="card-body text-center">
                <div class="settings-icon bg-warning mb-3">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h5 class="card-title">Shipping Settings</h5>
                <p class="card-text">Shipping zones, rates, carriers, and delivery options configuration.</p>
                <button class="btn btn-outline-warning">
                    <i class="fas fa-truck me-1"></i>Configure
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card settings-card">
            <div class="card-body text-center">
                <div class="settings-icon bg-info mb-3">
                    <i class="fas fa-palette"></i>
                </div>
                <h5 class="card-title">Theme & Design</h5>
                <p class="card-text">Customize your store's appearance, colors, and layout settings.</p>
                <button class="btn btn-outline-info">
                    <i class="fas fa-paint-brush me-1"></i>Customize
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card settings-card">
            <div class="card-body text-center">
                <div class="settings-icon bg-danger mb-3">
                    <i class="fas fa-envelope"></i>
                </div>
                <h5 class="card-title">Email Settings</h5>
                <p class="card-text">SMTP configuration, email templates, and notification settings.</p>
                <button class="btn btn-outline-danger">
                    <i class="fas fa-envelope-open me-1"></i>Setup
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card settings-card">
            <div class="card-body text-center">
                <div class="settings-icon bg-secondary mb-3">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5 class="card-title">Security Settings</h5>
                <p class="card-text">Password policies, two-factor authentication, and security configurations.</p>
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-lock me-1"></i>Secure
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Coming Soon Section -->
<div class="card coming-soon-card mt-4">
    <div class="card-body text-center py-4">
        <h4 class="coming-soon-title mb-3">
            <i class="fas fa-wrench me-2 text-primary"></i>Advanced Settings Panel
        </h4>
        <p class="coming-soon-text mb-4">
            A comprehensive settings management system is being developed to give you complete control over your store.
        </p>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Settings management features will be available in the next major update.
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .settings-card {
        border: none;
        border-radius: 1rem;
        background: white;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .settings-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    
    .settings-icon {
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
    
    .coming-soon-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: none;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .coming-soon-title {
        color: #2d3748;
        font-weight: 600;
    }
    
    .coming-soon-text {
        color: #6c757d;
        font-size: 1rem;
        line-height: 1.6;
    }
</style>
@endpush