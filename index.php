<?php
/**
 * Vedashi Wellness - Main Template (index.php)
 * Rooted in Nature, Guided by Ayurveda
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo( 'name' ); ?> - <?php bloginfo( 'description' ); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    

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
                <div class="logo">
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
                </div>
             
                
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
                    <button class="icon-btn search-btn" aria-label="Search" onclick="window.location.href='<?php echo site_url('/search'); ?>'">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="2"/>
                            <path d="M14 14l4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <button class="icon-btn wishlist-btn" aria-label="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M10 18S2 13 2 7a4 4 0 0 1 8-1 4 4 0 0 1 8 1c0 6-8 11-8 11z" stroke="currentColor" stroke-width="2" fill="none"/>
                        </svg>
                        <span class="wishlist-count">120</span>
                    </button>
                   <button class="icon-btn profile-btn" aria-label="Profile" onclick="window.location.href='<?php echo site_url('/login'); ?>'">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
        <circle cx="10" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
        <path d="M4 18a6 6 0 0 1 12 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
    
</button>
                   <button class="icon-btn cart-btn" aria-label="Shopping Cart" onclick="window.location.href='<?php echo site_url('/card'); ?>'">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
        <path d="M2 2h2l1 8h10l2-6H5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="8" cy="17" r="1" fill="currentColor"/>
        <circle cx="15" cy="17" r="1" fill="currentColor"/>
    </svg>
    <span class="cart-count">0</span>
</button>
                </div>

                <button class="mobile-menu-toggle" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1920&q=80&auto=format" alt="Ancient forest" class="hero-bg-image">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content-wrapper">
                <div class="hero-badge">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2C8 2 6 4 6 6C6 7.1 6.9 8 8 8C9.1 8 10 7.1 10 6C10 4 8 2 8 2Z" fill="currentColor"/>
                        <circle cx="8" cy="11" r="3" stroke="currentColor" stroke-width="1.5" fill="none"/>
                    </svg>
                    <span>Forest-sourced Ayurvedic medicines</span>
                </div>
                <h1 class="hero-title">
                    Rooted in Nature.<br/>
                    <span class="hero-title-accent">Guided by Ayurveda.</span>
                </h1>
                <p class="hero-description">
                    Authentic Ayurvedic medicines inspired by forest wisdom, crafted to restore balance<br class="desktop-break"/>
                    to your body, mind, and spirit.
                </p>
                <div class="hero-actions">
                    <button class="btn-hero-primary">Explore Medicines</button>
                    <button class="btn-hero-secondary">Take Wellness Quiz</button>
                </div>

                <!-- Trust Badges -->
                <div class="trust-badges">
                    <div class="trust-item">
                        <div class="trust-icon">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M16 6L12 14L4 16L10 22L8 30L16 26L24 30L22 22L28 16L20 14L16 6Z" stroke="#D99A4A" stroke-width="2" fill="none"/>
                            </svg>
                        </div>
                        <div class="trust-text">
                            <strong>100% Natural</strong>
                            <span>Ingredients</span>
                        </div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M16 8C16 8 12 12 12 16C12 18.2 13.8 20 16 20C18.2 20 20 18.2 20 16C20 12 16 8 16 8Z" stroke="#D99A4A" stroke-width="2" fill="none"/>
                                <circle cx="16" cy="24" r="2" fill="#D99A4A"/>
                            </svg>
                        </div>
                        <div class="trust-text">
                            <strong>Expert</strong>
                            <span>Formulations</span>
                        </div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <rect x="8" y="12" width="16" height="14" rx="2" stroke="#D99A4A" stroke-width="2" fill="none"/>
                                <path d="M12 12V10C12 8 13 6 16 6C19 6 20 8 20 10V12" stroke="#D99A4A" stroke-width="2"/>
                            </svg>
                        </div>
                        <div class="trust-text">
                            <strong>Lab Tested</strong>
                            <span>& Certified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-scroll-indicator">
            <span>Discover More</span>
            <svg width="12" height="20" viewBox="0 0 12 20" fill="none">
                <path d="M6 2v16m0 0l4-4m-4 4l-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    <!-- Featured Collection Section -->
    <section class="featured-collection" id="medicines">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Handcrafted Ayurvedic Formulations</h2>
                <p class="section-subtitle">Each product is a blend of ancient wisdom and modern science</p>
            </div>

            <div class="collection-grid">
                <!-- Product 1 -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&h=600&fit=crop&auto=format&q=80" alt="Triphala Supreme" class="product-image" loading="lazy">
                        <div class="product-badge">Bestseller</div>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Digestive Wellness</span>
                        <h3 class="product-name">Triphala Supreme</h3>
                        <p class="product-desc">Ancient cleansing formula for digestive harmony</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(248 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹549</span>
                                <span class="original-price">₹699</span>
                            </div>
                            <button class="btn-add-cart">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1512069675100-b04c0f3133a6?w=600&h=600&fit=crop&auto=format&q=80" alt="Ashwagandha Gold" class="product-image" loading="lazy">
                        <div class="product-badge new">New Arrival</div>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Stress Relief</span>
                        <h3 class="product-name">Ashwagandha Gold</h3>
                        <p class="product-desc">Adaptogenic herb for stress and vitality</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(192 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹899</span>
                            </div>
                            <button class="btn-add-cart">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1615485500704-8e990f9900f7?w=600&h=600&fit=crop&auto=format&q=80" alt="Turmeric Elixir" class="product-image" loading="lazy">
                        <div class="product-badge limited">Limited</div>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Immunity Boost</span>
                        <h3 class="product-name">Turmeric Elixir</h3>
                        <p class="product-desc">Golden immunity booster with black pepper</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(315 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹649</span>
                                <span class="original-price">₹799</span>
                            </div>
                            <button class="btn-add-cart">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=600&h=600&fit=crop&auto=format&q=80" alt="Brahmi Memory Tea" class="product-image" loading="lazy">
                    </div>
                    <div class="product-content">
                        <span class="product-category">Mind & Spirit</span>
                        <h3 class="product-name">Brahmi Memory Tea</h3>
                        <p class="product-desc">Cognitive enhancement blend for mental clarity</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(167 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹449</span>
                            </div>
                            <button class="btn-add-cart">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Wellness Journey Section -->
    <section class="wellness-journey">
        <div class="container">
            <div class="journey-grid">
                <div class="journey-content">
                    <span class="journey-label">Your Wellness Path</span>
                    <h2 class="journey-title">Discover Your<br/><span class="text-accent">Perfect Balance</span></h2>
                    <p class="journey-text">
                        Every individual has a unique wellness journey. Our Ayurvedic experts combine ancient diagnostic 
                        methods with modern health insights to create personalized formulations tailored to your specific needs.
                    </p>
                    <ul class="journey-benefits">
                        <li>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Personalized Dosha Assessment</span>
                        </li>
                        <li>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Custom Formulation Blends</span>
                        </li>
                        <li>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Ongoing Expert Consultations</span>
                        </li>
                        <li>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Holistic Lifestyle Guidance</span>
                        </li>
                    </ul>
                    <button class="btn-journey">Start Your Journey</button>
                </div>
                <div class="journey-image">
                    <img src="https://images.unsplash.com/photo-1545239705-1564e58b9e4a?w=800&q=80&auto=format" alt="Ayurvedic herbs and spices">
                    <div class="journey-stat">
                        <span class="stat-number">15,000+</span>
                        <span class="stat-label">Happy Customers</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
   
    <section class="categories-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Explore by Wellness Goals</h2>
                <p class="section-subtitle">Natural solutions for every aspect of your well-being</p>
            </div>

            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&q=80&auto=format" alt="Immunity">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Immunity & Defense</h3>
                        <p class="category-desc">Strengthen your natural defenses</p>
                        <button class="btn-category">Explore →</button>
                    </div>
                </div>

                <div class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1447452001602-7090c7ab2db3?w=600&q=80&auto=format" alt="Stress Relief">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Stress & Calm</h3>
                        <p class="category-desc">Find peace in the chaos</p>
                        <button class="btn-category">Explore →</button>
                    </div>
                </div>

                <div class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1499209974431-9dddcece7f88?w=600&q=80&auto=format" alt="Digestion">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Digestive Health</h3>
                        <p class="category-desc">Nurture your inner fire</p>
                        <button class="btn-category">Explore →</button>
                    </div>
                </div>

                <div class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1502224562085-639556652f33?w=600&q=80&auto=format" alt="Energy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h3 class="category-name">Energy & Vitality</h3>
                        <p class="category-desc">Awaken your natural vigor</p>
                        <button class="btn-category">Explore →</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Nature Story Section -->
    <section class="nature-story" id="philosophy">
        <div class="story-background">
            <img src="https://images.unsplash.com/photo-1511497584788-876760111969?w=1920&q=80&auto=format" alt="Forest herbs">
            <div class="story-overlay"></div>
        </div>
        <div class="container">
            <div class="story-content">
                <h2 class="story-title">From Ancient Forests<br/>to Your Home</h2>
                <p class="story-text">
                    For centuries, our ancestors turned to the forest for healing. At Vedashi, we honor this tradition by 
                    sustainably sourcing the finest herbs from pristine forests, ensuring every product carries the pure 
                    essence of nature's wisdom.
                </p>
                <div class="story-stats">
                    <div class="stat-item">
                        <span class="stat-value">5000+</span>
                        <span class="stat-label">Years of Ayurvedic Wisdom</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">200+</span>
                        <span class="stat-label">Forest-Sourced Herbs</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">100%</span>
                        <span class="stat-label">Sustainable Practices</span>
                    </div>
                </div>
                <button class="btn-story">Our Philosophy</button>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Healing Stories</h2>
                <p class="section-subtitle">Real transformations from our wellness community</p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&q=80&auto=format" alt="Priya Sharma">
                    </div>
                    <div class="testimonial-content">
                        <div class="stars">★★★★★</div>
                        <p class="testimonial-text">
                            "The Ashwagandha Gold has been life-changing for my stress levels. I feel more balanced and 
                            centered than I have in years. Thank you, Vedashi!"
                        </p>
                        <div class="testimonial-author">
                            <strong>Priya Sharma</strong>
                            <span>Mumbai, Maharashtra</span>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80&auto=format" alt="Rajesh Kumar">
                    </div>
                    <div class="testimonial-content">
                        <div class="stars">★★★★★</div>
                        <p class="testimonial-text">
                            "Triphala Supreme has completely transformed my digestion. Natural, effective, and no side effects. 
                            This is true Ayurveda at its finest."
                        </p>
                        <div class="testimonial-author">
                            <strong>Rajesh Kumar</strong>
                            <span>Bangalore, Karnataka</span>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80&auto=format" alt="Anjali Desai">
                    </div>
                    <div class="testimonial-content">
                        <div class="stars">★★★★★</div>
                        <p class="testimonial-text">
                            "I've tried many Ayurvedic brands, but Vedashi's quality and authenticity are unmatched. 
                            The personalized consultation made all the difference."
                        </p>
                        <div class="testimonial-author">
                            <strong>Anjali Desai</strong>
                            <span>Pune, Maharashtra</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content">
                <div class="newsletter-text">
                    <h2 class="newsletter-title">Join Our Wellness Circle</h2>
                    <p class="newsletter-subtitle">Get exclusive Ayurvedic tips, seasonal remedies, and special offers delivered to your inbox</p>
                </div>
                <form class="newsletter-form" method="POST">
                    <input type="email" placeholder="Enter your email" class="newsletter-input" required>
                    <button type="submit" class="newsletter-btn">Subscribe</button>
                </form>
                <p class="newsletter-note">🌿 Plus, get 10% off your first order when you subscribe</p>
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
                                <path d="M20 18L14 24C14 24 12 26 12 28C12 30.2091 13.7909 32 16 32C18.2091 32 20 30.2091 20 28V18Z" fill="#e6f0e2" opacity="0.8"/>
                                <path d="M20 18L26 24C26 24 28 26 28 28C28 30.2091 26.2091 32 24 32C21.7909 32 20 30.2091 20 28V18Z" fill="#e6f0e2" opacity="0.8"/>
                            </svg>
                        </div>
                        <div>
                            <div class="footer-logo-title">Vedashi</div>
                            <div class="footer-logo-subtitle">Rooted in Nature</div>
                        </div>
                    </div>
                    <p class="footer-desc">
                        Ancient Ayurvedic wisdom meets modern wellness. Discover the power of forest-sourced 
                        healing for a balanced, healthier life.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link">Facebook</a>
                        <a href="#" class="social-link">Instagram</a>
                        <a href="#" class="social-link">Twitter</a>
                        <a href="#" class="social-link">YouTube</a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Shop</h3>
                    <ul class="footer-links">
                        <li><a href="#">All Products</a></li>
                        <li><a href="#">Bestsellers</a></li>
                        <li><a href="#">New Arrivals</a></li>
                        <li><a href="#">Special Offers</a></li>
                        <li><a href="#">Gift Sets</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Learn</h3>
                    <ul class="footer-links">
                        <li><a href="#">Ayurvedic Philosophy</a></li>
                        <li><a href="#">Wellness Blog</a></li>
                        <li><a href="#">Dosha Quiz</a></li>
                        <li><a href="#">Seasonal Guide</a></li>
                        <li><a href="#">Recipes</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Support</h3>
                    <ul class="footer-links">
                        <li><a href="#">Book Consultation</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Shipping & Returns</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 Vedashi Wellness. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
                <div class="footer-certifications">
                    <span>Certified by:</span>
                    <span class="cert-badge">Ayush</span>
                    <span class="cert-badge">GMP</span>
                    <span class="cert-badge">ISO 9001</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>