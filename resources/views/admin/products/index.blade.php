@extends('admin.layouts.app')

@section('title', 'Product Management')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-tshirt me-3" style="color: #667eea;"></i>Product Management
            </h1>
            <p class="text-muted mb-0">Manage your clothing inventory, add new products, and organize your catalog.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">
                <i class="fas fa-upload me-1"></i>Import Products
            </button>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add Product
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label">Total Products</div>
                        <div class="stats-value">{{ $products->total() }}</div>
                        <div class="stats-change positive">
                            <i class="fas fa-list"></i><span>{{ $products->count() }} shown</span>
                        </div>
                    </div>
                    <div class="stats-icon bg-primary">
                        <i class="fas fa-box-open"></i>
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
                        <div class="stats-value">{{ App\Models\Product::where('stock_quantity', '>', 0)->count() }}</div>
                        <div class="stats-change positive">
                            <i class="fas fa-percentage"></i><span>{{ round(App\Models\Product::where('stock_quantity', '>', 0)->count() / max(1, $products->total()) * 100) }}% availability</span>
                        </div>
                    </div>
                    <div class="stats-icon bg-success">
                        <i class="fas fa-boxes"></i>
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
                        <div class="stats-value">{{ App\Models\Product::where('stock_quantity', '<', 10)->where('stock_quantity', '>', 0)->count() }}</div>
                        <div class="stats-change negative">
                            <i class="fas fa-bell"></i><span>Needs attention</span>
                        </div>
                    </div>
                    <div class="stats-icon bg-warning">
                        <i class="fas fa-battery-quarter"></i>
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
                        <div class="stats-value">{{ App\Models\Product::where('stock_quantity', '=', 0)->count() }}</div>
                        <div class="stats-change negative">
                            <i class="fas fa-shopping-cart"></i><span>Needs restocking</span>
                        </div>
                    </div>
                    <div class="stats-icon bg-danger">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters and Search -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.products.index') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search Products</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="search" name="search" placeholder="Search by name, SKU, or category..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">All Categories</option>
                                <option value="Men's Clothing" {{ request('category') == "Men's Clothing" ? 'selected' : '' }}>Men's Clothing</option>
                                <option value="Women's Clothing" {{ request('category') == "Women's Clothing" ? 'selected' : '' }}>Women's Clothing</option>
                                <option value="Children's Clothing" {{ request('category') == "Children's Clothing" ? 'selected' : '' }}>Children's Clothing</option>
                                <option value="Accessories" {{ request('category') == "Accessories" ? 'selected' : '' }}>Accessories</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="out-of-stock" {{ request('status') == 'out-of-stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="sort" class="form-label">Sort by</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                                <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Price</option>
                                <option value="stock" {{ request('sort') == 'stock' ? 'selected' : '' }}>Stock</option>
                                <option value="created_at" {{ request('sort', 'created_at') == 'created_at' ? 'selected' : '' }}>Date Added</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Products Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Product Catalog
                </h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#bulkActionsModal">
                        <i class="fas fa-tasks me-1"></i>Bulk Actions
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-download me-1"></i>Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-csv me-2"></i>CSV</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <form id="bulkActionForm" action="{{ route('admin.products.bulk-action') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-hover products-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">
                                        <input type="checkbox" class="form-check-input" id="selectAll">
                                    </th>
                                    <th style="width: 80px;">Image</th>
                                    <th>Product Details</th>
                                    <th style="width: 120px;">Category</th>
                                    <th style="width: 100px;">Price</th>
                                    <th style="width: 80px;">Stock</th>
                                    <th style="width: 100px;">Status</th>
                                    <th style="width: 120px;">Date Added</th>
                                    <th style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input product-checkbox" name="product_ids[]" value="{{ $product->id }}">
                                    </td>
                                    <td>
                                        <div class="product-image-cell">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-thumbnail">
                                            @else
                                                <div class="no-image-placeholder">
                                                    <i class="fas fa-tshirt"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="product-details">
                                            <h6 class="product-name mb-1">{{ $product->name }}</h6>
                                            <small class="text-muted">SKU: {{ $product->sku }}</small>
                                            @if($product->is_featured)
                                                <span class="badge bg-warning ms-2">Featured</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $product->category }}</span>
                                    </td>
                                    <td>
                                        <div class="price-cell">
                                            <strong class="current-price">{{ $product->formatted_price }}</strong>
                                            @if($product->sale_price)
                                                <small class="text-muted d-block"><s>{{ $product->formatted_sale_price }}</s></small>
                                                <span class="badge bg-danger">-{{ $product->discount_percentage }}%</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="stock-cell">
                                            <span class="stock-quantity">{{ $product->stock_quantity }}</span>
                                            <small class="{{ $product->stock_quantity > 0 ? 'text-success' : 'text-danger' }} d-block">
                                                {{ $product->stock_status }}
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($product->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $product->created_at->format('Y-m-d') }}<br>{{ $product->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit Product">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <div class="dropdown d-inline">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="dropdown-item">
                                                                @if($product->is_active)
                                                                    <i class="fas fa-ban me-2"></i>Deactivate
                                                                @else
                                                                    <i class="fas fa-check me-2"></i>Activate
                                                                @endif
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="dropdown-item">
                                                                @if($product->is_featured)
                                                                    <i class="fas fa-star-half-alt me-2"></i>Unfeature
                                                                @else
                                                                    <i class="fas fa-star me-2"></i>Feature
                                                                @endif
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline delete-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fas fa-trash me-2"></i>Delete
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                            <h5>No Products Found</h5>
                                            <p class="text-muted">No products match your search criteria or there are no products in the system yet.</p>
                                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary mt-3">
                                                <i class="fas fa-plus me-1"></i>Add New Product
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted">Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</span>
                    </div>
                    <div class="pagination-container">
                        {{ $products->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkActionsModal" tabindex="-1" aria-labelledby="bulkActionsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkActionsModalLabel">Bulk Actions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Select an action to perform on the selected products:</p>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="action" id="actionActivate" value="activate" form="bulkActionForm">
                    <label class="form-check-label" for="actionActivate">
                        <i class="fas fa-check-circle text-success me-2"></i>Activate Products
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="action" id="actionDeactivate" value="deactivate" form="bulkActionForm">
                    <label class="form-check-label" for="actionDeactivate">
                        <i class="fas fa-ban text-warning me-2"></i>Deactivate Products
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="action" id="actionDelete" value="delete" form="bulkActionForm">
                    <label class="form-check-label" for="actionDelete">
                        <i class="fas fa-trash text-danger me-2"></i>Delete Products
                    </label>
                </div>
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>This action cannot be undone. Please be careful.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" form="bulkActionForm">Apply</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .product-thumbnail {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
    }
    
    .no-image-placeholder {
        width: 60px;
        height: 60px;
        background-color: #f8f9fa;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 1.5rem;
    }
    
    .product-name {
        font-weight: 600;
        color: #2d3748;
    }
    
    .action-buttons .btn {
        padding: 0.25rem 0.5rem;
    }
    
    .stock-cell .stock-quantity {
        font-weight: 600;
    }
    
    .empty-state {
        padding: 2rem;
        text-align: center;
    }
    
    .category-color {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }
    
    /* Card footer styling for pagination */
    .card-footer {
        background-color: #f8f9fa;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1rem 1.25rem;
    }
    
    /* Stats Cards Styling */
    .stats-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }
    
    .stats-label {
        color: #6c757d;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    
    .stats-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.25rem;
    }
    
    .stats-change {
        font-size: 0.8125rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }
    
    .stats-change i {
        font-size: 0.875rem;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stats-change.positive {
        color: #38a169;
    }
    
    .stats-change.negative {
        color: #e53e3e;
    }
    
    .stats-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin-left: 1rem;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }
    
    .stats-card:hover .stats-icon {
        transform: scale(1.1);
    }
    
    .stats-icon.bg-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .stats-icon.bg-success {
        background: linear-gradient(135deg, #38a169 0%, #2f855a 100%);
    }
    
    .stats-icon.bg-warning {
        background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
    }
    
    .stats-icon.bg-danger {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Select all checkbox functionality
        const selectAllCheckbox = document.getElementById('selectAll');
        const productCheckboxes = document.querySelectorAll('.product-checkbox');
        
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                productCheckboxes.forEach(checkbox => {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });
        }
        
        // Confirm delete
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
        
        // Bulk action form validation
        const bulkActionForm = document.getElementById('bulkActionForm');
        if (bulkActionForm) {
            bulkActionForm.addEventListener('submit', function(e) {
                const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');
                const selectedAction = document.querySelector('input[name="action"]:checked');
                
                if (checkedBoxes.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one product.');
                    return false;
                }
                
                if (!selectedAction) {
                    e.preventDefault();
                    alert('Please select an action to perform.');
                    return false;
                }
                
                if (selectedAction.value === 'delete') {
                    if (!confirm('Are you sure you want to delete the selected products? This action cannot be undone.')) {
                        e.preventDefault();
                        return false;
                    }
                }
            });
        }
        
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush