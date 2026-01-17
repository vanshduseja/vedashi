<?php
/**
 * Template Name: Shop Medicines
 * Vedashi Wellness - Shop Page
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Medicines - <?php bloginfo( 'name' ); ?></title>
    <?php wp_head(); ?>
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
                    <button class="icon-btn search-btn" aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="2"/>
                            <path d="M14 14l4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <button class="icon-btn wishlist-btn" aria-label="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M10 18S2 13 2 7a4 4 0 0 1 8-1 4 4 0 0 1 8 1c0 6-8 11-8 11z" stroke="currentColor" stroke-width="2" fill="none"/>
                        </svg>
                        <span class="wishlist-count">0</span>
                    </button>
                    <button class="icon-btn profile-btn" aria-label="Profile">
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

    <!-- Shop Hero -->
    <section class="shop-hero">
        <div class="shop-hero-background">
            <img src="https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?w=1920&q=80&auto=format" alt="Natural Ayurvedic herbs and spices" loading="eager">
            <div class="shop-hero-overlay"></div>
        </div>
        <div class="container">
            <div class="shop-hero-content">
                <h1 class="shop-hero-title">Discover Natural Healing</h1>
                <p class="shop-hero-subtitle">Authentic Ayurvedic formulations crafted from the heart of ancient forests</p>
            </div>
        </div>
    </section>

    <!-- Filter and Search Bar -->
    <section class="shop-filters">
        <div class="container">
            <div class="filters-wrapper">
                <div class="search-box">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="2"/>
                        <path d="M14 14l4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <input type="text" placeholder="Search medicines..." class="filter-search" id="productSearch">
                </div>
                <div class="filter-buttons">
                    <button class="filter-btn active" data-category="all">All Products</button>
                    <button class="filter-btn" data-category="immunity">Immunity</button>
                    <button class="filter-btn" data-category="digestion">Digestion</button>
                    <button class="filter-btn" data-category="stress">Stress Relief</button>
                    <button class="filter-btn" data-category="energy">Energy</button>
                    <button class="filter-btn" data-category="mind">Mind & Spirit</button>
                </div>
                <div class="sort-dropdown">
                    <select class="sort-select" id="sortProducts">
                        <option value="featured">Sort by: Featured</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="bestselling">Best Selling</option>
                        <option value="newest">Newest</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="shop-products">
        <div class="container">
            <div class="products-grid" id="productsGrid">
                <!-- Product 1 -->
                <div class="product-card" data-category="digestion" data-price="549" data-bestseller="true">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&h=600&fit=crop&auto=format&q=80" alt="Triphala Supreme" class="product-image" loading="lazy">
                        <div class="product-badge">Bestseller</div>
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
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
                            <button class="btn-add-cart" data-product="Triphala Supreme" data-price="549">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card" data-category="stress" data-price="899" data-new="true">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1512069675100-b04c0f3133a6?w=600&h=600&fit=crop&auto=format&q=80" alt="Ashwagandha Gold" class="product-image" loading="lazy">
                        <div class="product-badge new">New</div>
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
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
                            <button class="btn-add-cart" data-product="Ashwagandha Gold" data-price="899">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card" data-category="immunity" data-price="649">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1615485500704-8e990f9900f7?w=600&h=600&fit=crop&auto=format&q=80" alt="Turmeric Elixir" class="product-image" loading="lazy">
                        <div class="product-badge limited">Limited</div>
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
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
                            <button class="btn-add-cart" data-product="Turmeric Elixir" data-price="649">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card" data-category="mind" data-price="449">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=600&h=600&fit=crop&auto=format&q=80" alt="Brahmi Memory Tea" class="product-image" loading="lazy">
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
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
                            <button class="btn-add-cart" data-product="Brahmi Memory Tea" data-price="449">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="product-card" data-category="energy" data-price="1299">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1505944270255-72b8c68c6a70?w=600&h=600&fit=crop&auto=format&q=80" alt="Shilajit Resin" class="product-image" loading="lazy">
                        <div class="product-badge">Premium</div>
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Energy & Vitality</span>
                        <h3 class="product-name">Shilajit Resin</h3>
                        <p class="product-desc">Himalayan mineral complex for stamina</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(289 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹1,299</span>
                            </div>
                            <button class="btn-add-cart" data-product="Shilajit Resin" data-price="1299">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="product-card" data-category="immunity" data-price="549">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1599932888499-6c5024d5d1c7?w=600&h=600&fit=crop&auto=format&q=80" alt="Amla Immunity" class="product-image" loading="lazy">
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Immunity Boost</span>
                        <h3 class="product-name">Amla Immunity Plus</h3>
                        <p class="product-desc">Vitamin C-rich superfruit for immunity</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(201 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹549</span>
                            </div>
                            <button class="btn-add-cart" data-product="Amla Immunity Plus" data-price="549">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 7 -->
                <div class="product-card" data-category="digestion" data-price="399">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=600&h=600&fit=crop&auto=format&q=80" alt="Digestive Blend" class="product-image" loading="lazy">
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Digestive Wellness</span>
                        <h3 class="product-name">Hingvastak Churna</h3>
                        <p class="product-desc">Traditional blend for digestive fire</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(178 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹399</span>
                            </div>
                            <button class="btn-add-cart" data-product="Hingvastak Churna" data-price="399">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 8 -->
                <div class="product-card" data-category="stress" data-price="499">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=600&h=600&fit=crop&auto=format&q=80" alt="Sleep Blend" class="product-image" loading="lazy">
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Stress Relief</span>
                        <h3 class="product-name">Peaceful Sleep Tea</h3>
                        <p class="product-desc">Calming herbs for restful nights</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(223 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹499</span>
                            </div>
                            <button class="btn-add-cart" data-product="Peaceful Sleep Tea" data-price="499">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 9 -->
                <div class="product-card" data-category="energy" data-price="749">
                    <div class="product-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1609840114347-ba86d5531f9d?w=600&h=600&fit=crop&auto=format&q=80" alt="Ginseng Power" class="product-image" loading="lazy">
                        <button class="wishlist-heart" aria-label="Add to wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21S3 15 3 8a5 5 0 0 1 10-1 5 5 0 0 1 10 1c0 7-9 13-9 13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
                    </div>
                    <div class="product-content">
                        <span class="product-category">Energy & Vitality</span>
                        <h3 class="product-name">Ginseng Energy Boost</h3>
                        <p class="product-desc">Korean ginseng for sustained energy</p>
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <span class="rating-count">(195 reviews)</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">₹749</span>
                            </div>
                            <button class="btn-add-cart" data-product="Ginseng Energy Boost" data-price="749">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load More -->
            <div class="load-more-wrapper">
                <button class="btn-load-more">Load More Products</button>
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
                        <a href="#" class="social-link" aria-label="Facebook">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke="currentColor" stroke-width="2"/>
                                <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/>
                                <circle cx="17.5" cy="6.5" r="1.5" fill="currentColor"/>
                            </svg>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#" class="social-link" aria-label="YouTube">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Shop</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo site_url('/shop'); ?>">All Products</a></li>
                        <li><a href="<?php echo site_url('/shop?filter=bestsellers'); ?>">Bestsellers</a></li>
                        <li><a href="<?php echo site_url('/shop?filter=new'); ?>">New Arrivals</a></li>
                        <li><a href="<?php echo site_url('/shop?filter=offers'); ?>">Special Offers</a></li>
                        <li><a href="<?php echo site_url('/shop?category=gift-sets'); ?>">Gift Sets</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Learn</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo site_url('/philosophy'); ?>">Ayurvedic Philosophy</a></li>
                        <li><a href="<?php echo site_url('/blog'); ?>">Wellness Blog</a></li>
                        <li><a href="<?php echo site_url('/dosha-quiz'); ?>">Dosha Quiz</a></li>
                        <li><a href="<?php echo site_url('/seasonal-guide'); ?>">Seasonal Guide</a></li>
                        <li><a href="<?php echo site_url('/recipes'); ?>">Recipes</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Support</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo site_url('/consultations'); ?>">Book Consultation</a></li>
                        <li><a href="<?php echo site_url('/faq'); ?>">FAQs</a></li>
                        <li><a href="<?php echo site_url('/shipping-returns'); ?>">Shipping & Returns</a></li>
                        <li><a href="<?php echo site_url('/track-order'); ?>">Track Order</a></li>
                        <li><a href="<?php echo site_url('/contact'); ?>">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Vedashi Wellness. All rights reserved. | <a href="<?php echo site_url('/privacy-policy'); ?>">Privacy Policy</a> | <a href="<?php echo site_url('/terms-of-service'); ?>">Terms of Service</a></p>
                <div class="footer-certifications">
                    <span>Certified by:</span>
                    <span class="cert-badge">Ayush</span>
                    <span class="cert-badge">GMP</span>
                    <span class="cert-badge">ISO 9001</span>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
    <script src="<?php echo get_template_directory_uri(); ?>/shop-functionality.js"></script>
</body>
</html>