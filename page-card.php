<?php
/**
 * Template Name: Shopping Cart
 * Vedashi Wellness - Cart Page
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - <?php bloginfo( 'name' ); ?></title>
    <?php wp_head(); ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-green: #4F6F52;
            --accent-brown: #6B4F3F;
            --accent-gold: #D99A4A;
            --bg-cream: #e6f0e2;
            --white: #FFFFFF;
            --dark-green: #3a5139;
            --font-heading: 'Playfair Display', serif;
            --font-body: 'Inter', sans-serif;
            --transition: all 0.3s ease;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg-cream);
            color: var(--primary-green);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Top Banner */
        .top-banner {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            color: var(--white);
            padding: 0.625rem 0;
            text-align: center;
            font-size: 0.75rem;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.875rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(79, 111, 82, 0.1);
            border-bottom: 1px solid rgba(79, 111, 82, 0.1);
        }

        .nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            text-decoration: none;
        }

        .logo-icon svg {
            display: block;
            width: 32px;
            height: 32px;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .logo-title {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-green);
            letter-spacing: 0.5px;
        }

        .logo-subtitle {
            font-size: 0.6rem;
            color: var(--accent-brown);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 500;
        }

        .nav-menu {
            display: none;
            list-style: none;
            gap: var(--spacing-md);
            margin: 0;
        }

        .nav-link {
            text-decoration: none;
            color: var(--primary-green);
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            transition: var(--transition);
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--accent-gold);
        }

        .nav-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .icon-btn {
            background: transparent;
            border: none;
            color: var(--primary-green);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: var(--transition);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-btn:hover {
            background: var(--bg-cream);
            color: var(--accent-gold);
        }

        .cart-count {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--accent-gold);
            color: var(--white);
            font-size: 0.65rem;
            padding: 2px 5px;
            border-radius: 10px;
            font-weight: 600;
        }

        /* Cart Page Hero */
        .cart-hero {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            padding: 3rem 1rem;
            text-align: center;
            color: var(--white);
        }

        .cart-hero h1 {
            font-family: var(--font-heading);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .cart-hero p {
            opacity: 0.9;
            font-size: 1.05rem;
        }

        /* Cart Section */
        .cart-section {
            padding: 3rem 0;
        }

        .cart-wrapper {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        /* Cart Items */
        .cart-items-container {
            background: var(--white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 30px rgba(79, 111, 82, 0.1);
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--bg-cream);
        }

        .cart-header h2 {
            font-family: var(--font-heading);
            font-size: 1.75rem;
            color: var(--primary-green);
        }

        .clear-cart-btn {
            background: transparent;
            color: var(--accent-brown);
            border: 1px solid var(--accent-brown);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: var(--transition);
        }

        .clear-cart-btn:hover {
            background: var(--accent-brown);
            color: var(--white);
        }

        /* Empty Cart State */
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-cart-icon {
            font-size: 4rem;
            color: var(--accent-gold);
            margin-bottom: 1rem;
        }

        .empty-cart h3 {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--primary-green);
            margin-bottom: 0.5rem;
        }

        .empty-cart p {
            color: var(--accent-brown);
            margin-bottom: 2rem;
        }

        .btn-continue-shopping {
            background: var(--primary-green);
            color: var(--white);
            padding: 0.875rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-continue-shopping:hover {
            background: var(--accent-gold);
            transform: translateY(-2px);
        }

        /* Cart Item */
        .cart-item {
            display: flex;
            gap: 1.5rem;
            padding: 1.5rem;
            background: var(--bg-cream);
            border-radius: 15px;
            margin-bottom: 1rem;
            transition: var(--transition);
        }

        .cart-item:hover {
            box-shadow: 0 4px 15px rgba(79, 111, 82, 0.1);
        }

        .cart-item-image {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .cart-item-name {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            color: var(--primary-green);
            margin-bottom: 0.25rem;
        }

        .cart-item-category {
            font-size: 0.875rem;
            color: var(--accent-brown);
            opacity: 0.8;
            margin-bottom: 0.75rem;
        }

        .cart-item-price {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--primary-green);
            font-family: var(--font-heading);
        }

        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--white);
            border-radius: 8px;
            padding: 0.25rem;
        }

        .quantity-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: var(--bg-cream);
            color: var(--primary-green);
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .quantity-btn:hover {
            background: var(--primary-green);
            color: var(--white);
        }

        .quantity-value {
            min-width: 40px;
            text-align: center;
            font-weight: 600;
            color: var(--primary-green);
        }

        .remove-item-btn {
            background: transparent;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 1.25rem;
            padding: 0.5rem;
            transition: var(--transition);
        }

        .remove-item-btn:hover {
            color: #dc2626;
            transform: scale(1.1);
        }

        /* Cart Summary */
        .cart-summary {
            background: var(--white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 30px rgba(79, 111, 82, 0.1);
            position: sticky;
            top: 100px;
        }

        .cart-summary h3 {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--primary-green);
            margin-bottom: 1.5rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .summary-label {
            color: var(--accent-brown);
        }

        .summary-value {
            font-weight: 600;
            color: var(--primary-green);
        }

        .summary-divider {
            height: 1px;
            background: var(--bg-cream);
            margin: 1.5rem 0;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 2rem;
        }

        .summary-total .total-value {
            color: var(--accent-gold);
            font-family: var(--font-heading);
            font-size: 1.75rem;
        }

        .promo-code {
            margin-bottom: 1.5rem;
        }

        .promo-code input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid var(--bg-cream);
            border-radius: 10px;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }

        .promo-code input:focus {
            outline: none;
            border-color: var(--accent-gold);
        }

        .btn-apply-promo {
            width: 100%;
            background: var(--bg-cream);
            color: var(--primary-green);
            border: none;
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-apply-promo:hover {
            background: var(--accent-gold);
            color: var(--white);
        }

        .btn-checkout {
            width: 100%;
            background: var(--primary-green);
            color: var(--white);
            border: none;
            padding: 1rem;
            border-radius: 30px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 1rem;
        }

        .btn-checkout:hover {
            background: var(--accent-gold);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(217, 154, 74, 0.3);
        }

        .secure-checkout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--accent-brown);
            opacity: 0.8;
        }

        /* Trust Badges */
        .trust-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--bg-cream);
        }

        .trust-item {
            text-align: center;
            font-size: 0.8rem;
            color: var(--accent-brown);
        }

        .trust-item svg {
            margin-bottom: 0.25rem;
        }

        /* Notification */
        .cart-notification {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--white);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transform: translateY(150%);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            border-left: 4px solid var(--accent-gold);
        }

        .cart-notification.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #2f3d32 0%, #3a5139 50%, #4F6F52 100%);
            color: var(--white);
            padding: 2.5rem 0 1.5rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 0 1rem;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .footer-logo-title {
            font-family: var(--font-heading);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--white);
        }

        .footer-desc {
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.25rem;
            opacity: 0.92;
        }

        .footer-bottom {
            padding: 1.25rem 1rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            text-align: center;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        /* Responsive */
        @media (min-width: 768px) {
            .nav-menu {
                display: flex;
            }

            .cart-wrapper {
                grid-template-columns: 1fr 400px;
            }

            .cart-item {
                flex-direction: row;
            }

            .cart-item-image {
                width: 120px;
                height: 120px;
            }

            .footer-grid {
                grid-template-columns: 2fr 1fr 1fr 1fr;
                gap: 3rem;
            }
        }

        @media (max-width: 767px) {
            .cart-hero h1 {
                font-size: 2rem;
            }

            .cart-item {
                flex-direction: column;
            }

            .cart-item-image {
                width: 100%;
                height: 200px;
            }

            .trust-section {
                grid-template-columns: 1fr;
            }

            .cart-notification {
                left: 1rem;
                right: 1rem;
                bottom: 1rem;
            }
        }
    </style>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Top Banner -->
    <div class="top-banner">
        <div class="container">
            <p>🌿 Free Wellness Consultation | 100% Forest-Sourced Ingredients | Lab-Tested & Certified</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="<?php echo home_url('/'); ?>" class="logo">
                    <div class="logo-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                            <circle cx="20" cy="20" r="18" fill="#4F6F52"/>
                            <path d="M20 10C20 10 16 14 16 18C16 20.2091 17.7909 22 20 22C22.2091 22 24 20.2091 24 18C24 14 20 10 20 10Z" fill="#D99A4A"/>
                            <path d="M20 18L14 24C14 24 12 26 12 28C12 30.2091 13.7909 32 16 32C18.2091 32 20 30.2091 20 28V18Z" fill="#e6f0e2" opacity="0.8"/>
                            <path d="M20 18L26 24C26 24 28 26 28 28C28 30.2091 26.2091 32 24 32C21.7909 32 20 30.2091 20 28V18Z" fill="#e6f0e2" opacity="0.8"/>
                        </svg>
                    </div>
                    <div class="logo-text">
                        <span class="logo-title"><?php bloginfo( 'name' ); ?></span>
                        <span class="logo-subtitle">Rooted in Nature</span>
                    </div>
                </a>
                
                 <ul class="nav-menu">
                    <li>
  <a href="<?php echo site_url('/'); ?>"
     class="nav-link <?php if (is_front_page()) echo 'active'; ?>">
     Home
  </a>
</li>

<li>
  <a href="<?php echo site_url('/shop'); ?>"
     class="nav-link <?php if (is_page('shop')) echo 'active'; ?>">
     Shop Medicines
  </a>
</li>

<li>
  <a href="<?php echo site_url('/blog'); ?>"
     class="nav-link <?php if (is_home() || is_single()) echo 'active'; ?>">
     Blog
  </a>
</li>

<li>
  <a href="<?php echo site_url('/contact'); ?>"
     class="nav-link <?php if (is_page('contact')) echo 'active'; ?>">
     Contact
  </a>
</li>
<li>
  <a href="<?php echo site_url('/wellness'); ?>"
     class="nav-link <?php if (is_page('wellness')) echo 'active'; ?>">
     Wellness
  </a>
</li>
<li>
  <a href="<?php echo site_url('/rewards'); ?>"
     class="nav-link <?php if (is_page('rewards')) echo 'active'; ?>">
     Rewards
  </a>
</li>
                    
                  
                    
                </ul>

                <div class="nav-actions">
                    <button class="icon-btn profile-btn" aria-label="Profile">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                            <path d="M4 18a6 6 0 0 1 12 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <button class="icon-btn cart-btn" aria-label="Shopping Cart">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M2 2h2l1 8h10l2-6H5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="8" cy="17" r="1" fill="currentColor"/>
                            <circle cx="15" cy="17" r="1" fill="currentColor"/>
                        </svg>
                        <span class="cart-count">0</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Cart Hero -->
    <section class="cart-hero">
        <div class="container">
            <h1>Your Shopping Cart</h1>
            <p>Review your natural wellness selections</p>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="cart-section">
        <div class="container">
            <div class="cart-wrapper">
                <!-- Cart Items -->
                <div class="cart-items-container">
                    <div class="cart-header">
                        <h2>Cart Items (<span id="itemCount">0</span>)</h2>
                        <button class="clear-cart-btn" onclick="clearCart()">Clear Cart</button>
                    </div>
                    
                    <div id="cartItemsList">
                        <!-- Cart items will be dynamically inserted here -->
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value" id="subtotal">₹0</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Shipping</span>
                        <span class="summary-value" style="color: #22c55e;">FREE</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Tax (18%)</span>
                        <span class="summary-value" id="tax">₹0</span>
                    </div>
                    
                    <div class="summary-divider"></div>
                    
                    <div class="summary-total">
                        <span>Total</span>
                        <span class="total-value" id="total">₹0</span>
                    </div>
                    
                    <div class="promo-code">
                        <input type="text" placeholder="Enter promo code" id="promoInput">
                        <button class="btn-apply-promo" onclick="applyPromo()">Apply Code</button>
                    </div>
                    
                    <button class="btn-checkout" onclick="checkout()">Proceed to Checkout</button>
                    
                    <div class="secure-checkout">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 1L3 3v4c0 3.5 2 6 5 7 3-1 5-3.5 5-7V3l-5-2z" stroke="currentColor" stroke-width="1.5" fill="none"/>
                        </svg>
                        Secure Checkout
                    </div>
                    
                    <div class="trust-section">
                        <div class="trust-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                            <div>100% Secure</div>
                        </div>
                        <div class="trust-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 6v6l4 2"/>
                            </svg>
                            <div>Fast Delivery</div>
                        </div>
                        <div class="trust-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <div>Easy Returns</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <div class="logo-icon">
                            <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <circle cx="20" cy="20" r="18" fill="#4F6F52"/>
                                <path d="M20 10C20 10 16 14 16 18C16 20.2091 17.7909 22 20 22C22.2091 22 24 20.2091 24 18C24 14 20 10 20 10Z" fill="#D99A4A"/>
                            </svg>
                        </div>
                        <div>
                            <div class="footer-logo-title">Vedashi</div>
                        </div>
                    </div>
                    <p class="footer-desc">
                        Ancient Ayurvedic wisdom meets modern wellness. Discover the power of forest-sourced 
                        healing for a balanced, healthier life.
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Vedashi Wellness. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Notification -->
    <div class="cart-notification" id="notification">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
            <circle cx="10" cy="10" r="9" fill="#D99A4A" opacity="0.2"/>
            <path d="M6 10l3 3 5-6" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span id="notificationText"></span>
    </div>
 <script>
        // Sample product images (you can replace these with your actual product images)
        const productImages = {
            'Triphala Supreme': 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&h=600&fit=crop',
            'Ashwagandha Gold': 'https://images.unsplash.com/photo-1512069675100-b04c0f3133a6?w=600&h=600&fit=crop',
            'Turmeric Elixir': 'https://images.unsplash.com/photo-1615485500704-8e990f9900f7?w=600&h=600&fit=crop',
            'Brahmi Memory Tea': 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=600&h=600&fit=crop',
            'Shilajit Resin': 'https://images.unsplash.com/photo-1505944270255-72b8c68c6a70?w=600&h=600&fit=crop',
            'Amla Immunity Plus': 'https://images.unsplash.com/photo-1599932888499-6c5024d5d1c7?w=600&h=600&fit=crop'
        };

        const productCategories = {
            'Triphala Supreme': 'Digestive Wellness',
            'Ashwagandha Gold': 'Stress Relief',
            'Turmeric Elixir': 'Immunity Boost',
            'Brahmi Memory Tea': 'Mind & Spirit',
            'Shilajit Resin': 'Energy & Vitality',
            'Amla Immunity Plus': 'Immunity Boost'
        };

        // Initialize cart from localStorage
        let cart = JSON.parse(localStorage.getItem('vedashiCart')) || [];

        // Render cart on page load
        renderCart();

        function renderCart() {
            const cartItemsList = document.getElementById('cartItemsList');
            const itemCount = document.getElementById('itemCount');
            
            if (cart.length === 0) {
                cartItemsList.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">🛒</div>
                        <h3>Your cart is empty</h3>
                        <p>Add some natural wellness products to get started!</p>
                        <a href="shop.html" class="btn-continue-shopping">Continue Shopping</a>
                    </div>
                `;
                itemCount.textContent = '0';
            } else {
                cartItemsList.innerHTML = cart.map((item, index) => `
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="${productImages[item.name] || 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&h=600&fit=crop'}" alt="${item.name}">
                        </div>
                        <div class="cart-item-details">
                            <div>
                                <h3 class="cart-item-name">${item.name}</h3>
                                <p class="cart-item-category">${productCategories[item.name] || 'Ayurvedic Medicine'}</p>
                            </div>
                            <div class="cart-item-price">₹${item.price.toLocaleString()}</div>
                            <div class="cart-item-actions">
                                <div class="quantity-controls">
                                    <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">-</button>
                                    <span class="quantity-value">${item.quantity}</span>
                                    <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">+</button>
                                </div>
                                <button class="remove-item-btn" onclick="removeItem(${index})" title="Remove item">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M15 5L5 15M5 5l10 10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');
                itemCount.textContent = cart.length;
            }
            
            updateSummary();
        }

        function updateQuantity(index, change) {
            cart[index].quantity += change;
            
            if (cart[index].quantity <= 0) {
                removeItem(index);
            } else {
                localStorage.setItem('vedashiCart', JSON.stringify(cart));
                renderCart();
                showNotification(`Quantity updated`);
            }
        }

        function removeItem(index) {
            const itemName = cart[index].name;
            cart.splice(index, 1);
            localStorage.setItem('vedashiCart', JSON.stringify(cart));
            renderCart();
            showNotification(`${itemName} removed from cart`);
        }

        function clearCart() {
            if (confirm('Are you sure you want to clear your cart?')) {
                cart = [];
                localStorage.setItem('vedashiCart', JSON.stringify(cart));
                renderCart();
                showNotification('Cart cleared');
            }
        }

        function updateSummary() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.18;
            const total = subtotal + tax;
            
            document.getElementById('subtotal').textContent = `₹${subtotal.toLocaleString()}`;
            document.getElementById('tax').textContent = `₹${Math.round(tax).toLocaleString()}`;
            document.getElementById('total').textContent = `₹${Math.round(total).toLocaleString()}`;
        }

        function applyPromo() {
            const promoInput = document.getElementById('promoInput');
            const code = promoInput.value.trim().toUpperCase();
            
            if (code === 'VEDASHI10') {
                showNotification('Promo code applied! 10% discount');
                promoInput.value = '';
            } else if (code) {
                showNotification('Invalid promo code', 'error');
            }
        }

        function checkout() {
            if (cart.length === 0) {
                showNotification('Your cart is empty', 'error');
                return;
            }
            
            showNotification('Proceeding to checkout...');
            setTimeout(() => {
                alert('Checkout functionality would redirect to payment page');
            }, 1000);
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = message;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Listen for storage changes (when items are added from shop page)
        window.addEventListener('storage', function(e) {
            if (e.key === 'vedashiCart') {
                cart = JSON.parse(e.newValue) || [];
                renderCart();
            }
        });
    </script>
</body>
</html>