@extends('admin.layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-chart-line me-3" style="color: #667eea;"></i>Reports & Analytics
            </h1>
            <p class="text-muted mb-0">Comprehensive business insights and performance analytics for your clothing store.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-calendar me-1"></i>Custom Date Range
            </button>
            <button type="button" class="btn btn-primary">
                <i class="fas fa-download me-1"></i>Export Report
            </button>
        </div>
    </div>
</div>

<!-- Analytics Preview -->
<div class="row mb-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-area me-2 text-primary"></i>Sales Analytics Preview
                </h5>
            </div>
            <div class="card-body">
                <div class="analytics-preview">
                    <canvas id="previewChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy me-2 text-warning"></i>Top Performers
                </h5>
            </div>
            <div class="card-body">
                <div class="top-performer">
                    <div class="performer-icon bg-primary">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="performer-info">
                        <h6>Best Selling Product</h6>
                        <p>Summer Collection T-Shirt</p>
                    </div>
                </div>
                
                <div class="top-performer">
                    <div class="performer-icon bg-success">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="performer-info">
                        <h6>Top Category</h6>
                        <p>Men's Casual Wear</p>
                    </div>
                </div>
                
                <div class="top-performer">
                    <div class="performer-icon bg-info">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="performer-info">
                        <h6>Top Customer</h6>
                        <p>Premium Customer (15 orders)</p>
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
            <i class="fas fa-chart-pie"></i>
        </div>
        <h2 class="coming-soon-title mb-3">Advanced Analytics Dashboard</h2>
        <p class="coming-soon-text mb-4">
            We're building a powerful analytics platform to give you deep insights into your business performance.
        </p>
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="analytics-feature">
                            <i class="fas fa-chart-bar text-primary"></i>
                            <h6>Sales Reports</h6>
                            <p>Daily, weekly, monthly sales analytics</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="analytics-feature">
                            <i class="fas fa-users text-success"></i>
                            <h6>Customer Insights</h6>
                            <p>Customer behavior and preferences</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="analytics-feature">
                            <i class="fas fa-boxes text-warning"></i>
                            <h6>Inventory Analytics</h6>
                            <p>Stock movement and demand forecasting</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="analytics-feature">
                            <i class="fas fa-dollar-sign text-info"></i>
                            <h6>Financial Reports</h6>
                            <p>Revenue, profit margins, and ROI</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-info mb-4">
            <i class="fas fa-lightbulb me-2"></i>
            Get ready for AI-powered insights and predictive analytics!
        </div>
        
        <button class="btn btn-primary btn-lg" onclick="showComingSoon('Advanced Analytics')">
            <i class="fas fa-rocket me-2"></i>Launch Analytics Dashboard
        </button>
    </div>
</div>
@endsection

@push('styles')
<style>
    .analytics-preview {
        height: 250px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .analytics-preview::before {
        content: 'Chart Preview';
        color: #6c757d;
        font-size: 1.125rem;
        font-weight: 500;
    }
    
    .top-performer {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .top-performer:last-child {
        border-bottom: none;
    }
    
    .performer-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: white;
        font-size: 1.25rem;
    }
    
    .performer-info h6 {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.25rem;
    }
    
    .performer-info p {
        color: #6c757d;
        margin-bottom: 0;
        font-size: 0.9rem;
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
    
    .analytics-feature {
        text-align: center;
        padding: 2rem 1rem;
        background: white;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        height: 100%;
        transition: all 0.3s ease;
    }
    
    .analytics-feature:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .analytics-feature i {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    
    .analytics-feature h6 {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
    }
    
    .analytics-feature p {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Preview Chart
    const ctx = document.getElementById('previewChart').getContext('2d');
    const previewChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Sales',
                data: [12000, 19000, 8000, 15000, 20000, 24000],
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush