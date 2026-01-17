// Vedashi Wellness - Shop Page Functionality

document.addEventListener('DOMContentLoaded', function() {
    
    // Cart functionality
    let cart = [];
    let wishlist = [];
    
    // Initialize cart from localStorage
    if (localStorage.getItem('vedashiCart')) {
        cart = JSON.parse(localStorage.getItem('vedashiCart'));
        updateCartCount();
    }
    
    // Initialize wishlist from localStorage
    if (localStorage.getItem('vedashiWishlist')) {
        wishlist = JSON.parse(localStorage.getItem('vedashiWishlist'));
        updateWishlistCount();
    }
    
    // Add to Cart functionality
    const addToCartButtons = document.querySelectorAll('.btn-add-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const productName = this.getAttribute('data-product');
            const productPrice = parseFloat(this.getAttribute('data-price'));
            
            // Add to cart
            const existingItem = cart.find(item => item.name === productName);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    name: productName,
                    price: productPrice,
                    quantity: 1
                });
            }
            
            // Save to localStorage
            localStorage.setItem('vedashiCart', JSON.stringify(cart));
            
            // Update cart count
            updateCartCount();
            
            // Show feedback
            showNotification(`${productName} added to cart!`, 'success');
            
            // Button animation
            this.innerHTML = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" style="display:inline-block;margin-right:4px"><path d="M13.5 4.5L6 12L2.5 8.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Added';
            this.style.background = '#22c55e';
            
            setTimeout(() => {
                this.innerHTML = 'Add to Cart';
                this.style.background = '';
            }, 2000);
        });
    });
    
    // Wishlist functionality
    const wishlistButtons = document.querySelectorAll('.wishlist-heart');
    wishlistButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productCard = this.closest('.product-card');
            const productName = productCard.querySelector('.product-name').textContent;
            const productPrice = productCard.querySelector('.current-price').textContent;
            
            const existingIndex = wishlist.findIndex(item => item.name === productName);
            
            if (existingIndex > -1) {
                // Remove from wishlist
                wishlist.splice(existingIndex, 1);
                this.classList.remove('active');
                showNotification(`${productName} removed from wishlist`, 'info');
            } else {
                // Add to wishlist
                wishlist.push({
                    name: productName,
                    price: productPrice
                });
                this.classList.add('active');
                showNotification(`${productName} added to wishlist!`, 'success');
            }
            
            // Save to localStorage
            localStorage.setItem('vedashiWishlist', JSON.stringify(wishlist));
            
            // Update wishlist count
            updateWishlistCount();
        });
        
        // Check if item is in wishlist
        const productCard = button.closest('.product-card');
        const productName = productCard.querySelector('.product-name').textContent;
        if (wishlist.find(item => item.name === productName)) {
            button.classList.add('active');
        }
    });
    
    // Category filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Update active state
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter products
            productCards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    
    // Search functionality
    const searchInput = document.getElementById('productSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            productCards.forEach(card => {
                const productName = card.querySelector('.product-name').textContent.toLowerCase();
                const productDesc = card.querySelector('.product-desc').textContent.toLowerCase();
                const productCategory = card.querySelector('.product-category').textContent.toLowerCase();
                
                if (productName.includes(searchTerm) || 
                    productDesc.includes(searchTerm) || 
                    productCategory.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
    // Sort functionality
    const sortSelect = document.getElementById('sortProducts');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortValue = this.value;
            const productsGrid = document.getElementById('productsGrid');
            const productsArray = Array.from(productCards);
            
            productsArray.sort((a, b) => {
                switch(sortValue) {
                    case 'price-low':
                        return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
                    case 'price-high':
                        return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
                    case 'bestselling':
                        return (b.getAttribute('data-bestseller') ? 1 : 0) - (a.getAttribute('data-bestseller') ? 1 : 0);
                    case 'newest':
                        return (b.getAttribute('data-new') ? 1 : 0) - (a.getAttribute('data-new') ? 1 : 0);
                    default:
                        return 0;
                }
            });
            
            // Re-append in sorted order
            productsArray.forEach(card => {
                productsGrid.appendChild(card);
            });
        });
    }
    
    // Update cart count
    function updateCartCount() {
        const cartCount = cart.reduce((total, item) => total + item.quantity, 0);
        const cartCountElement = document.querySelector('.cart-count');
        if (cartCountElement) {
            cartCountElement.textContent = cartCount;
            if (cartCount > 0) {
                cartCountElement.style.display = 'block';
            }
        }
    }
    
    // Update wishlist count
    function updateWishlistCount() {
        const wishlistCountElement = document.querySelector('.wishlist-count');
        if (wishlistCountElement) {
            wishlistCountElement.textContent = wishlist.length;
            if (wishlist.length > 0) {
                wishlistCountElement.style.display = 'block';
            }
        }
    }
    
    // Show notification
    function showNotification(message, type = 'success') {
        // Remove existing notification
        const existingNotification = document.querySelector('.shop-notification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
        // Create notification
        const notification = document.createElement('div');
        notification.className = `shop-notification ${type}`;
        notification.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" style="flex-shrink:0">
                <circle cx="10" cy="10" r="9" fill="currentColor" opacity="0.2"/>
                <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        // Trigger animation
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    // Load More functionality
    const loadMoreBtn = document.querySelector('.btn-load-more');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            this.textContent = 'Loading...';
            this.disabled = true;
            
            // Simulate loading
            setTimeout(() => {
                showNotification('No more products to load', 'info');
                this.textContent = 'Load More Products';
                this.disabled = false;
            }, 1000);
        });
    }
    
    // Mobile menu toggle
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
});