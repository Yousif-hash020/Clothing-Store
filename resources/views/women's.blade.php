@extends('layouts.main')
@section('main-content')

    <section class="feature-products py-5">
      
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Women's Fashion</h2>
                <p class="section-subtitle">Discover our handpicked selection of premium items</p>
            </div>
            
            
            <div class="row g-4">
                <!-- Product Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 1" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Men's Fashion</span>
                            <h3 class="product-title">Classic Denim Jacket</h3>
                            <div class="product-price">
                                <span class="current-price">$89.99</span>
                                <span class="old-price">$129.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>(4.5)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 2" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Women's Fashion</span>
                            <h3 class="product-title">Elegant Summer Dress</h3>
                            <div class="product-price">
                                <span class="current-price">$79.99</span>
                                <span class="old-price">$99.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span>(5.0)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 3" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Footwear</span>
                            <h3 class="product-title">Sport Running Shoes</h3>
                            <div class="product-price">
                                <span class="current-price">$129.99</span>
                                <span class="old-price">$159.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span>(5.0)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e016c65b4e8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 4" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Accessories</span>
                            <h3 class="product-title">Premium Headphones</h3>
                            <div class="product-price">
                                <span class="current-price">$199.99</span>
                                <span class="old-price">$249.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>(4.5)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- Single Row with 4 Cards -->
            <div class="row g-4">
                <!-- Product Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 1" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Men's Fashion</span>
                            <h3 class="product-title">Classic Denim Jacket</h3>
                            <div class="product-price">
                                <span class="current-price">$89.99</span>
                                <span class="old-price">$129.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>(4.5)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 2" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Women's Fashion</span>
                            <h3 class="product-title">Elegant Summer Dress</h3>
                            <div class="product-price">
                                <span class="current-price">$79.99</span>
                                <span class="old-price">$99.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span>(5.0)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 3" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Footwear</span>
                            <h3 class="product-title">Sport Running Shoes</h3>
                            <div class="product-price">
                                <span class="current-price">$129.99</span>
                                <span class="old-price">$159.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span>(5.0)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e016c65b4e8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 4" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Accessories</span>
                            <h3 class="product-title">Premium Headphones</h3>
                            <div class="product-price">
                                <span class="current-price">$199.99</span>
                                <span class="old-price">$249.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>(4.5)</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row g-4">
                <!-- Product Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 1" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Men's Fashion</span>
                            <h3 class="product-title">Classic Denim Jacket</h3>
                            <div class="product-price">
                                <span class="current-price">$89.99</span>
                                <span class="old-price">$129.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>(4.5)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 2" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Women's Fashion</span>
                            <h3 class="product-title">Elegant Summer Dress</h3>
                            <div class="product-price">
                                <span class="current-price">$79.99</span>
                                <span class="old-price">$99.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span>(5.0)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 3" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Footwear</span>
                            <h3 class="product-title">Sport Running Shoes</h3>
                            <div class="product-price">
                                <span class="current-price">$129.99</span>
                                <span class="old-price">$159.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span>(5.0)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e016c65b4e8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Product 4" class="img-fluid">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="action-btn"><i class="bi bi-heart"></i></button>
                                    <button class="action-btn"><i class="bi bi-cart-plus"></i></button>
                                    <button class="action-btn"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">Accessories</span>
                            <h3 class="product-title">Premium Headphones</h3>
                            <div class="product-price">
                                <span class="current-price">$199.99</span>
                                <span class="old-price">$249.99</span>
                            </div>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>(4.5)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="container mt-5">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item" id="prev">
                        <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item" data-page="1"><a class="page-link" href="#">1</a></li>
                    <li class="page-item" data-page="2"><a class="page-link" href="#">2</a></li>
                    <li class="page-item" data-page="3"><a class="page-link" href="#">3</a></li>
                    <li class="page-item" data-page="4"><a class="page-link" href="#">4</a></li>
                    <li class="page-item" data-page="5"><a class="page-link" href="#">5</a></li>
                    <li class="page-item" id="next">
                        <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

    </section>




  @endsection