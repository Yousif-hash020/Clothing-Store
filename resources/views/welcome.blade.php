@extends('layouts.main')
@section('main-content')

    {{-- Display Success Messages --}}
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Hero Section with Carousel -->
    <section class="hero-section">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Carousel Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>

            <!-- Carousel Items -->
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80" 
                         class="d-block w-100" alt="Summer Fashion">
                   ]
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80" 
                         class="d-block w-100" alt="New Arrivals">
                  
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80" 
                         class="d-block w-100" alt="Special Offers">
                   
                </div>
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>

    <!-- Feature Products Section -->
    <section class="feature-products py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Discover our handpicked selection of premium items</p>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
                                    <a href="/product" class="action-btn"><i class="bi bi-eye"></i></a>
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
    </section>

    <!-- Shop by Category Section -->
    <section class="shop-category py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle">Explore our wide range of product categories</p>
            </div>

            <div class="row g-4">
                <!-- Category Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-image">
                            <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Men's Fashion" class="img-fluid">
                            <div class="category-overlay">
                                <h3>Men's Fashion</h3>
                                <p>Shop Now</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-image">
                            <img src="https://images.unsplash.com/photo-1525845859779-54d477ff291f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Women's Fashion" class="img-fluid">
                            <div class="category-overlay">
                                <h3>Women's Fashion</h3>
                                <p>Shop Now</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-image">
                            <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Accessories" class="img-fluid">
                            <div class="category-overlay">
                                <h3>Accessories</h3>
                                <p>Shop Now</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-image">
                            <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Footwear" class="img-fluid">
                            <div class="category-overlay">
                                <h3>Footwear</h3>
                                <p>Shop Now</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Special Offers Section -->
<section class="special-offers-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Special Offers</h2>
            <p class="section-subtitle">Limited time deals you can't miss</p>
        </div>

        <div class="row">
            <!-- Special Offer Card 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="special-offer-card">
                    <span class="discount-badge">-30%</span>
                    <div class="special-offer-image-container">
                        <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Summer Collection" class="special-offer-image">
                        <div class="cursor-text">
                            <h4>Summer Collection</h4>
                            <p>Limited time offer - Get ready for summer!</p>
                        </div>
                    </div>
                    <h3 class="special-offer-title">Summer Collection</h3>
                    <p class="special-offer-description">Get ready for summer with our latest collection of trendy outfits.</p>
                    <div class="special-offer-price">
                        <span class="original-price">$99.99</span>
                        <span class="discounted-price">$69.99</span>
                    </div>
                    <div class="offer-timer">
                        <div class="timer-item">
                            <div class="timer-number">02</div>
                            <div class="timer-label">Days</div>
                        </div>
                        <div class="timer-item">
                            <div class="timer-number">18</div>
                            <div class="timer-label">Hours</div>
                        </div>
                        <div class="timer-item">
                            <div class="timer-number">45</div>
                            <div class="timer-label">Mins</div>
                        </div>
                    </div>
                    <a href="#" class="shop-now-btn">Shop Now</a>
                </div>
            </div>

            <!-- Special Offer Card 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="special-offer-card">
                    <span class="discount-badge">-40%</span>
                    <div class="special-offer-image-container">
                        <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Winter Essentials" class="special-offer-image">
                        <div class="cursor-text">
                            <h4>Winter Essentials</h4>
                            <p>Stay warm and stylish this winter!</p>
                        </div>
                    </div>
                    <h3 class="special-offer-title">Winter Essentials</h3>
                    <p class="special-offer-description">Stay warm and stylish with our winter collection.</p>
                    <div class="special-offer-price">
                        <span class="original-price">$129.99</span>
                        <span class="discounted-price">$77.99</span>
                    </div>
                    <div class="offer-timer">
                        <div class="timer-item">
                            <div class="timer-number">01</div>
                            <div class="timer-label">Day</div>
                        </div>
                        <div class="timer-item">
                            <div class="timer-number">12</div>
                            <div class="timer-label">Hours</div>
                        </div>
                        <div class="timer-item">
                            <div class="timer-number">30</div>
                            <div class="timer-label">Mins</div>
                        </div>
                    </div>
                    <a href="#" class="shop-now-btn">Shop Now</a>
                </div>
            </div>

            <!-- Special Offer Card 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="special-offer-card">
                    <span class="discount-badge">-25%</span>
                    <div class="special-offer-image-container">
                        <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Accessories Sale" class="special-offer-image">
                        <div class="cursor-text">
                            <h4>Accessories Sale</h4>
                            <p>Complete your look with our stylish accessories!</p>
                        </div>
                    </div>
                    <h3 class="special-offer-title">Accessories Sale</h3>
                    <p class="special-offer-description">Complete your look with our stylish accessories.</p>
                    <div class="special-offer-price">
                        <span class="original-price">$79.99</span>
                        <span class="discounted-price">$59.99</span>
                    </div>
                    <div class="offer-timer">
                        <div class="timer-item">
                            <div class="timer-number">03</div>
                            <div class="timer-label">Days</div>
                        </div>
                        <div class="timer-item">
                            <div class="timer-number">06</div>
                            <div class="timer-label">Hours</div>
                        </div>
                        <div class="timer-item">
                            <div class="timer-number">15</div>
                            <div class="timer-label">Mins</div>
                        </div>
                    </div>
                    <a href="#" class="shop-now-btn">Shop Now</a>
                </div>
            </div>
        </div>
    </div>

</section>



    <!-- Testimonials Section -->
    <section class="testimonials-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">What Our Customers Say</h2>
                <p class="section-subtitle">Real experiences from our valued customers</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Testimonial Card 1 -->
                    <div class="testimonial-card mb-4">
                        <div class="testimonial-content">
                            <div class="quote-icon">
                                <i class="bi bi-quote"></i>
                            </div>
                            <p class="testimonial-text">"The quality of products is exceptional! I've been shopping here for months and have never been disappointed. Their customer service is top-notch."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" 
                                 alt="Sarah Johnson" class="author-image">
                            <div class="author-info">
                                <h4 class="author-name">Sarah Johnson</h4>
                                <p class="author-title">Fashion Enthusiast</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial Card 2 -->
                    <div class="testimonial-card mb-4">
                        <div class="testimonial-content">
                            <div class="quote-icon">
                                <i class="bi bi-quote"></i>
                            </div>
                            <p class="testimonial-text">"Fast delivery and beautiful packaging! Every order feels like opening a gift. The attention to detail is remarkable."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" 
                                 alt="Michael Chen" class="author-image">
                            <div class="author-info">
                                <h4 class="author-name">Michael Chen</h4>
                                <p class="author-title">Style Blogger</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial Card 3 -->
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="quote-icon">
                                <i class="bi bi-quote"></i>
                            </div>
                            <p class="testimonial-text">"The variety of styles and sizes is amazing. Finally found a store that caters to all body types with trendy fashion!"</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" 
                                 alt="Emma Davis" class="author-image">
                            <div class="author-info">
                                <h4 class="author-name">Emma Davis</h4>
                                <p class="author-title">Fashion Designer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-content">
                        <h2 class="about-title">About Style<span class="hub-text">Hub</span></h2>
                        <p class="about-subtitle">Your Fashion Destination Since 2020</p>
                        <p class="about-description">
                            At StyleHub, we believe fashion is more than just clothing – it's a way to express your unique personality and confidence. Since 2020, we've been curating the finest collection of trendy, high-quality fashion pieces for men, women, and children.
                        </p>
                        <div class="about-features">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Quality Guaranteed</h4>
                                    <p>Premium materials and craftsmanship in every piece</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Fast Delivery</h4>
                                    <p>Free shipping on orders over $50 worldwide</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Easy Returns</h4>
                                    <p>30-day hassle-free return policy</p>
                                </div>
                            </div>
                        </div>
                        <div class="about-stats">
                            <div class="stat-item">
                                <h3>50K+</h3>
                                <p>Happy Customers</p>
                            </div>
                            <div class="stat-item">
                                <h3>1000+</h3>
                                <p>Products Available</p>
                            </div>
                            <div class="stat-item">
                                <h3>4.8</h3>
                                <p>Average Rating</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="About StyleHub" class="img-fluid">
                        <div class="about-overlay">
                            <div class="overlay-content">
                                <h4>Fashion Forward</h4>
                                <p>Setting trends since 2020</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section class="contact-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Get In Touch</h2>
                <p class="section-subtitle">We'd love to hear from you. Send us a message!</p>
            </div>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="contact-form-container">
                        <form class="contact-form">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="firstName">First Name</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="lastName">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="subject">Subject</label>
                                    <select class="form-control" id="subject" required>
                                        <option value="">Select a subject</option>
                                        <option value="general">General Inquiry</option>
                                        <option value="order">Order Support</option>
                                        <option value="returns">Returns & Exchanges</option>
                                        <option value="wholesale">Wholesale Inquiry</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="form-group">
                                    <label for="message">Message</label>
                                    <textarea class="form-control" id="message" rows="5" placeholder="Tell us how we can help you..." required></textarea>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary contact-submit-btn">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h4>Visit Our Store</h4>
                        <p>123 Fashion Street<br>New York, NY 10001<br>United States</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <h4>Call Us</h4>
                        <p>+1 (555) 123-4567<br>Mon - Fri: 9AM - 6PM<br>Sat - Sun: 10AM - 4PM</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <h4>Email Us</h4>
                        <p>info@stylehub.com<br>support@stylehub.com<br>wholesale@stylehub.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-content">
                <h2 class="newsletter-title">Subscribe to Our Newsletter</h2>
                <p class="newsletter-subtitle">Stay updated with our latest collections and exclusive offers</p>
                
                <form class="newsletter-form">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
                    <button type="submit" class="newsletter-btn">Subscribe Now</button>
                </form>
            </div>
        </div>
    </section>

@endsection
