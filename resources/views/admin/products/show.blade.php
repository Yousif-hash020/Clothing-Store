@extends('admin.layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-tshirt me-3" style="color: #667eea;"></i>Product Details
            </h1>
            <p class="text-muted mb-0">Viewing details for {{ $product->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Products
            </a>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i>Edit Product
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Product Details -->
    <div class="col-lg-8">
        <!-- Product Overview -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Product Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="product-image-container">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="product-image" alt="{{ $product->name }}">
                            @else
                                <div class="no-image-placeholder">
                                    <i class="fas fa-tshirt"></i>
                                    <p>No image available</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <div class="product-meta">
                            <div class="product-meta-item">
                                <span class="meta-label">SKU:</span>
                                <span class="meta-value">{{ $product->sku }}</span>
                            </div>
                            <div class="product-meta-item">
                                <span class="meta-label">Category:</span>
                                <span class="meta-value">
                                    <span class="badge bg-primary">{{ $product->category }}</span>
                                </span>
                            </div>
                            <div class="product-meta-item">
                                <span class="meta-label">Status:</span>
                                <span class="meta-value">
                                    @if($product->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                    
                                    @if($product->is_featured)
                                        <span class="badge bg-warning ms-1">Featured</span>
                                    @endif
                                </span>
                            </div>
                            <div class="product-meta-item">
                                <span class="meta-label">Price:</span>
                                <span class="meta-value">
                                    <span class="product-price">{{ $product->formatted_price }}</span>
                                    @if($product->sale_price)
                                        <span class="product-original-price"><s>{{ $product->formatted_sale_price }}</s></span>
                                        <span class="badge bg-danger">-{{ $product->discount_percentage }}% OFF</span>
                                    @endif
                                </span>
                            </div>
                            <div class="product-meta-item">
                                <span class="meta-label">Stock:</span>
                                <span class="meta-value">
                                    <span class="stock-quantity">{{ $product->stock_quantity }}</span>
                                    <span class="stock-status {{ $product->stock_quantity > 0 ? ($product->stock_quantity < 10 ? 'text-warning' : 'text-success') : 'text-danger' }}">
                                        ({{ $product->stock_status }})
                                    </span>
                                </span>
                            </div>
                            <div class="product-meta-item">
                                <span class="meta-label">Created:</span>
                                <span class="meta-value">{{ $product->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                            <div class="product-meta-item">
                                <span class="meta-label">Last Updated:</span>
                                <span class="meta-value">{{ $product->updated_at->format('M d, Y h:i A') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Description -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-align-left me-2"></i>Description
                </h5>
            </div>
            <div class="card-body">
                @if($product->description)
                    <div class="product-description">
                        {{ $product->description }}
                    </div>
                @else
                    <div class="text-muted text-center py-4">
                        <i class="fas fa-file-alt fa-2x mb-3"></i>
                        <p>No description available for this product.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>Edit Product
                    </a>
                    
                    <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-{{ $product->is_active ? 'warning' : 'success' }} w-100">
                            <i class="fas fa-{{ $product->is_active ? 'ban' : 'check-circle' }} me-2"></i>
                            {{ $product->is_active ? 'Deactivate' : 'Activate' }} Product
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-{{ $product->is_featured ? 'secondary' : 'warning' }} w-100">
                            <i class="fas fa-star me-2"></i>
                            {{ $product->is_featured ? 'Remove from Featured' : 'Mark as Featured' }}
                        </button>
                    </form>
                    
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteProductModal">
                        <i class="fas fa-trash me-2"></i>Delete Product
                    </button>
                </div>
            </div>
        </div>

        <!-- Product Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Product Information
                </h5>
            </div>
            <div class="card-body">
                <div class="product-info-item">
                    <div class="product-info-label">Product ID</div>
                    <div class="product-info-value">{{ $product->id }}</div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">SKU</div>
                    <div class="product-info-value">{{ $product->sku }}</div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Category</div>
                    <div class="product-info-value">{{ $product->category }}</div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Regular Price</div>
                    <div class="product-info-value">{{ $product->formatted_price }}</div>
                </div>
                @if($product->sale_price)
                <div class="product-info-item">
                    <div class="product-info-label">Sale Price</div>
                    <div class="product-info-value">{{ $product->formatted_sale_price }}</div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Discount</div>
                    <div class="product-info-value">{{ $product->discount_percentage }}%</div>
                </div>
                @endif
                <div class="product-info-item">
                    <div class="product-info-label">Stock Quantity</div>
                    <div class="product-info-value">{{ $product->stock_quantity }}</div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Stock Status</div>
                    <div class="product-info-value">
                        @if($product->stock_quantity > 10)
                            <span class="badge bg-success">In Stock</span>
                        @elseif($product->stock_quantity > 0)
                            <span class="badge bg-warning">Low Stock</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Status</div>
                    <div class="product-info-value">
                        @if($product->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Featured</div>
                    <div class="product-info-value">
                        @if($product->is_featured)
                            <span class="badge bg-warning">Yes</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Created At</div>
                    <div class="product-info-value">{{ $product->created_at->format('M d, Y h:i A') }}</div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Last Updated</div>
                    <div class="product-info-value">{{ $product->updated_at->format('M d, Y h:i A') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Product Modal -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteProductModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Delete Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the product <strong>{{ $product->name }}</strong>?</p>
                <p class="text-danger"><strong>Warning:</strong> This action cannot be undone. All data associated with this product will be permanently removed.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .product-image-container {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .product-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .no-image-placeholder {
        width: 100%;
        height: 200px;
        background-color: #f8f9fa;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
    }
    
    .no-image-placeholder i {
        font-size: 3rem;
        margin-bottom: 10px;
    }
    
    .product-title {
        font-weight: 600;
        margin-bottom: 20px;
        color: #2d3748;
    }
    
    .product-meta {
        margin-bottom: 20px;
    }
    
    .product-meta-item {
        margin-bottom: 10px;
        display: flex;
    }
    
    .meta-label {
        font-weight: 600;
        width: 100px;
        color: #6c757d;
    }
    
    .meta-value {
        flex: 1;
    }
    
    .product-price {
        font-weight: 600;
        font-size: 1.1rem;
        color: #2d3748;
    }
    
    .product-original-price {
        color: #6c757d;
        margin-left: 10px;
    }
    
    .product-description {
        white-space: pre-line;
        line-height: 1.6;
    }
    
    .product-info-item {
        margin-bottom: 15px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }
    
    .product-info-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .product-info-label {
        font-size: 0.875rem;
        color: #6c757d;
        margin-bottom: 5px;
    }
    
    .product-info-value {
        font-weight: 500;
    }
</style>
@endpush