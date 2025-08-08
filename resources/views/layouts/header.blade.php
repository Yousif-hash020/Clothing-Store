<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="auth-user" content="{{ json_encode([
            'id' => Auth::user()->id,
            'name' => Auth::user()->name,
            'first_name' => Auth::user()->first_name,
            'last_name' => Auth::user()->last_name,
            'email' => Auth::user()->email
        ]) }}">
    @endauth
    <title>StyleHub - Your Fashion Destination</title>
    <link rel="stylesheet" href="men's.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <!-- Cart CSS -->
    <link rel="stylesheet" href="{{ url('/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('/frontend/css/cart.css') }}">
    <link rel="stylesheet" href="{{ url('/frontend/css/checkout.css') }}">
    <link rel="stylesheet" href="{{ url('/frontend/css/product.css') }}">
    <link rel="stylesheet" href="{{ url('/frontend/css/men.css') }}">
    <link rel="stylesheet" href="{{ url('/frontend/css/login.css') }}">
</head>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/">Style<span>Hub</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="/"><i class="bi bi-house-door nav-icon"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/product"><i class="bi bi-shop nav-icon"></i>Shop</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown"><i class="bi bi-grid nav-icon"></i>Categories</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/mens">Men's Collection</a></li>
                        <li><a class="dropdown-item" href="/womens">Women's Collection</a></li>
                        <li><a class="dropdown-item" href="/child">Kids Collection</a></li>
                        <li><a class="dropdown-item" href="/accessories">Accessories</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-info-circle nav-icon"></i>About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-envelope nav-icon"></i>Contact</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <form class="search-form">
                    <input type="search" placeholder="Search products..." class="form-control">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </form>

                <div class="auth-buttons">
                    @auth
                        {{-- Show user info when logged in --}}
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->first_name ?? Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <h6 class="dropdown-header">
                                        {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                                        <br><small class="text-muted">{{ Auth::user()->email }}</small>
                                    </h6>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-bag me-2"></i>My Orders</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        {{-- Show login/signup buttons when not logged in --}}
                        <a href="/login" class="btn btn-outline-light btn-sm me-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                        <a href="/signup" class="btn btn-light btn-sm">
                            <i class="bi bi-person-plus me-1"></i>Sign Up
                        </a>
                    @endauth
                </div>
                <div class="cart-container">
                    <button class="btn btn-outline-primary btn-cart position-relative" id="cartBtn">
                        <i class="bi bi-cart3 cart-icon"></i>
                        <span class="cart-badge position-absolute">0</span>
                    </button>
                    <div class="cart-dropdown" id="cartDropdown">
                        <div class="cart-header">
                            <h5>Your Cart</h5>
                            <button class="btn-close" id="closeCart"></button>
                        </div>
                        <div class="cart-items" id="cartItems">
                            <!-- Cart items will be added here dynamically -->
                        </div>
                        <div class="cart-footer">
                            <div class="cart-total">
                                <span>Total:</span>
                                <span id="cartTotal">$0.00</span>
                            </div>
                            <button class="btn btn-primary w-100" id="checkoutBtn">Checkout</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
