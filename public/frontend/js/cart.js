// Cart Class to manage cart operations
class Cart {
    constructor() {
        this.items = JSON.parse(localStorage.getItem('cart')) || [];
        this.cartBtn = document.getElementById('cartBtn');
        this.cartDropdown = document.getElementById('cartDropdown');
        this.cartItems = document.getElementById('cartItems');
        this.cartTotal = document.getElementById('cartTotal');
        this.closeCart = document.getElementById('closeCart');
        this.checkoutBtn = document.getElementById('checkoutBtn');
        
        // Pagination variables
        this.currentPage = 1;
        this.productsPerPage = 12;
        this.totalProducts = document.querySelectorAll('.product-card').length;
        this.totalPages = Math.ceil(this.totalProducts / this.productsPerPage);
        
        this.initialize();
    }

    initialize() {
        this.updateCartCount();
        this.renderCartItems();
        this.setupEventListeners();
        this.setupPagination();
        this.showPage(1); // Show first page initially
    }

    setupEventListeners() {
        // Toggle cart dropdown
        this.cartBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            this.cartDropdown.classList.toggle('show');
        });

        // Close cart dropdown
        this.closeCart.addEventListener('click', () => {
            this.cartDropdown.classList.remove('show');
        });

        // Close cart when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.cartBtn.contains(e.target) && !this.cartDropdown.contains(e.target)) {
                this.cartDropdown.classList.remove('show');
            }
        });

        // Add to cart buttons
        document.querySelectorAll('.action-btn .bi-cart-plus').forEach(icon => {
            icon.closest('.action-btn').addEventListener('click', (e) => {
                e.preventDefault();
                const productCard = icon.closest('.product-card');
                this.addToCart({
                    name: productCard.querySelector('.product-title').textContent,
                    price: productCard.querySelector('.current-price').textContent,
                    image: productCard.querySelector('img').src,
                    category: productCard.querySelector('.product-category').textContent
                });
            });
        });

        // Checkout button
        this.checkoutBtn.addEventListener('click', () => {
            if (this.items.length > 0) {
                window.location.href = '/checkout';
            } else {
                this.showToast('Your cart is empty!');
            }
        });
    }

    setupPagination() {
        const pagination = document.querySelector('.pagination');
        const prevBtn = document.getElementById('prev');
        const nextBtn = document.getElementById('next');

        // Update pagination buttons state
        const updatePaginationButtons = () => {
            prevBtn.classList.toggle('disabled', this.currentPage === 1);
            nextBtn.classList.toggle('disabled', this.currentPage === this.totalPages);
        };

        // Handle page number clicks
        document.querySelectorAll('.page-item[data-page]').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const page = parseInt(item.dataset.page);
                if (page !== this.currentPage) {
                    this.showPage(page);
                }
            });
        });

        // Handle previous button
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (this.currentPage > 1) {
                this.showPage(this.currentPage - 1);
            }
        });

        // Handle next button
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (this.currentPage < this.totalPages) {
                this.showPage(this.currentPage + 1);
            }
        });

        // Update pagination buttons state initially
        updatePaginationButtons();
    }

    showPage(page) {
        this.currentPage = page;
        const products = document.querySelectorAll('.product-card');
        const start = (page - 1) * this.productsPerPage;
        const end = start + this.productsPerPage;

        // Hide all products
        products.forEach(product => {
            product.closest('.col-lg-3').style.display = 'none';
        });

        // Show products for current page
        for (let i = start; i < end && i < products.length; i++) {
            products[i].closest('.col-lg-3').style.display = 'block';
        }

        // Update pagination UI
        this.updatePaginationUI();
    }

    updatePaginationUI() {
        const pageItems = document.querySelectorAll('.page-item[data-page]');
        const prevBtn = document.getElementById('prev');
        const nextBtn = document.getElementById('next');

        // Update active state
        pageItems.forEach(item => {
            item.classList.toggle('active', parseInt(item.dataset.page) === this.currentPage);
        });

        // Update prev/next buttons
        prevBtn.classList.toggle('disabled', this.currentPage === 1);
        nextBtn.classList.toggle('disabled', this.currentPage === this.totalPages);
    }

    addToCart(product) {
        this.items.push(product);
        this.saveCart();
        this.updateCartCount();
        this.renderCartItems();
        this.showToast('Product added to cart!');
    }

    removeFromCart(index) {
        this.items.splice(index, 1);
        this.saveCart();
        this.updateCartCount();
        this.renderCartItems();
        this.showToast('Product removed from cart!');
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.items));
    }

    updateCartCount() {
        const cartBadge = document.querySelector('.cart-badge');
        cartBadge.textContent = this.items.length;
    }

    calculateTotal() {
        return this.items.reduce((total, item) => {
            return total + parseFloat(item.price.replace('$', ''));
        }, 0).toFixed(2);
    }

    renderCartItems() {
        if (this.items.length === 0) {
            this.cartItems.innerHTML = `
                <div class="empty-cart">
                    <i class="bi bi-cart-x"></i>
                    <p>Your cart is empty</p>
                </div>
            `;
            this.cartTotal.textContent = '$0.00';
            return;
        }

        this.cartItems.innerHTML = this.items.map((item, index) => `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}">
                <div class="cart-item-details">
                    <div class="cart-item-title">${item.name}</div>
                    <div class="cart-item-price">${item.price}</div>
                </div>
                <i class="bi bi-x-circle cart-item-remove" data-index="${index}"></i>
            </div>
        `).join('');

        // Add remove item functionality
        this.cartItems.querySelectorAll('.cart-item-remove').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation(); // Prevent event from bubbling up
                const index = parseInt(btn.dataset.index);
                this.removeFromCart(index);
            });
        });

        this.cartTotal.textContent = `$${this.calculateTotal()}`;
    }

    showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `
            <div class="toast-body bg-success text-white">
                ${message}
            </div>
        `;
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        setTimeout(() => toast.remove(), 3000);
    }
}

// Initialize cart when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new Cart();
}); 