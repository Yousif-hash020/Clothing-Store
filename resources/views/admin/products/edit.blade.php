@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-edit me-3" style="color: #667eea;"></i>Edit Product
            </h1>
            <p class="text-muted mb-0">Update product information for {{ $product->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Products
            </a>
            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-1"></i>View Product
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Product Form -->
    <div class="col-lg-8">
        <form id="productForm" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Basic Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="productName" class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="productName" name="name" value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sku" class="form-label">SKU <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required>
                            <div class="form-text">Stock Keeping Unit - unique identifier</div>
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ old('category', $product->category) == $category ? 'selected' : '' }}>{{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing and Inventory -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-dollar-sign me-2"></i>Pricing & Inventory
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Regular Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="salePrice" class="form-label">Sale Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control @error('sale_price') is-invalid @enderror" id="salePrice" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" step="0.01" min="0">
                                @error('sale_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Leave empty if not on sale</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stockQuantity" class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" id="stockQuantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required>
                            @error('stock_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Media -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-image me-2"></i>Media
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="productImage" class="form-label">Product Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="productImage" name="image" accept="image/*">
                            <div class="form-text">Recommended size: 800x800 pixels, max 2MB. Leave empty to keep current image.</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="image-preview-container" id="imagePreview">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="preview-image" alt="{{ $product->name }}">
                                @else
                                    <div class="image-preview-placeholder">
                                        <i class="fas fa-image"></i>
                                        <p>No image available</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Submit Buttons -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Cancel
                        </a>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Product
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Product Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-toggle-on me-2"></i>Product Status
                </h5>
            </div>
            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="isActive" name="is_active" form="productForm" {{ $product->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active</label>
                    <div class="form-text">Inactive products won't be displayed in the store</div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="isFeatured" name="is_featured" form="productForm" {{ $product->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label" for="isFeatured">Featured</label>
                    <div class="form-text">Featured products appear in special sections</div>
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
                    <div class="product-info-label">Created</div>
                    <div class="product-info-value">{{ $product->created_at->format('M d, Y h:i A') }}</div>
                </div>
                <div class="product-info-item">
                    <div class="product-info-label">Last Updated</div>
                    <div class="product-info-value">{{ $product->updated_at->format('M d, Y h:i A') }}</div>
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
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="card mb-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Danger Zone
                </h5>
            </div>
            <div class="card-body">
                <p class="text-danger">Be careful, these actions cannot be undone!</p>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-danger w-100" onclick="confirmDelete()">
                        <i class="fas fa-trash me-1"></i>Delete Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .image-preview-container {
        border: 2px dashed #ddd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .image-preview-placeholder {
        color: #adb5bd;
    }
    
    .image-preview-placeholder i {
        font-size: 3rem;
        margin-bottom: 10px;
    }
    
    .preview-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 8px;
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Image preview
        const imageInput = document.getElementById('productImage');
        const imagePreview = document.getElementById('imagePreview');
        
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" class="preview-image" alt="Product Image Preview">`;
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Sale price validation
        const regularPrice = document.getElementById('price');
        const salePrice = document.getElementById('salePrice');
        
        salePrice.addEventListener('input', function() {
            if (parseFloat(this.value) >= parseFloat(regularPrice.value)) {
                this.setCustomValidity('Sale price must be less than regular price');
            } else {
                this.setCustomValidity('');
            }
        });
        
        regularPrice.addEventListener('input', function() {
            if (salePrice.value && parseFloat(salePrice.value) >= parseFloat(this.value)) {
                salePrice.setCustomValidity('Sale price must be less than regular price');
            } else {
                salePrice.setCustomValidity('');
            }
        });
    });
    
    function confirmDelete() {
        if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
            document.getElementById('deleteForm').submit();
        }
    }
</script>
@endpush