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


<!-- ===== SITE HEADER ===== -->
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
                        <span class="wishlist-count">120</span>
                    </button>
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