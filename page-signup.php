<?php
/**
 * Vedashi Wellness - Signup Page (signup.php)
 * Rooted in Nature, Guided by Ayurveda
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo( 'name' ); ?> - Create Account</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'signup-page' ); ?>>

   <?php get_header(); ?>
    <!-- Signup Section -->
    <section class="auth-section signup-section">
        <div class="auth-container signup-container">
            <!-- Left Side - Image/Info -->
            <div class="auth-visual signup-visual">
                <img src="https://images.unsplash.com/photo-1502224562085-639556652f33?w=600&q=80&auto=format" alt="Your Wellness Journey">
                <div class="auth-visual-overlay"></div>
                <div class="auth-visual-content signup-visual-content">
                    <div class="visual-badge">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M16 6L12 14L4 16L10 22L8 30L16 26L24 30L22 22L28 16L20 14L16 6Z" stroke="#D99A4A" stroke-width="2" fill="none"/>
                        </svg>
                        <span>Join 15,000+ Happy Customers</span>
                    </div>
                    <h2>Begin Your Wellness Journey</h2>
                    <p>Get personalized Ayurvedic recommendations and exclusive wellness benefits</p>
                    
                    <div class="benefits-list">
                        <div class="benefit-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Personalized Dosha Assessment</span>
                        </div>
                        <div class="benefit-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Free Wellness Consultation</span>
                        </div>
                        <div class="benefit-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Exclusive Member Offers</span>
                        </div>
                        <div class="benefit-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 6L9 17l-5-5" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>10% Off First Order</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Content -->
            <div class="auth-content signup-content">
                <div class="auth-content-inner">
                    <div class="auth-badge">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 2C8 2 6 4 6 6C6 7.1 6.9 8 8 8C9.1 8 10 7.1 10 6C10 4 8 2 8 2Z" fill="currentColor"/>
                            <circle cx="8" cy="11" r="3" stroke="currentColor" stroke-width="1.5" fill="none"/>
                        </svg>
                        <span>Secure Registration</span>
                    </div>
                    <h1 class="auth-title">Create Your Account</h1>
                    <p class="auth-subtitle">Join our wellness community and unlock personalized healing</p>
                    
                    <form class="auth-form signup-form" method="post" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input 
                                    type="text" 
                                    id="first_name" 
                                    name="first_name" 
                                    placeholder="First name" 
                                    required
                                >
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input 
                                    type="text" 
                                    id="last_name" 
                                    name="last_name" 
                                    placeholder="Last name" 
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="Enter your email" 
                                required
                            >
                            <svg class="form-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M2 4h16c1.1 0 2 .9 2 2v10c0 1.1-.9 2-2 2H2c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <path d="M2 6l8 5 8-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Create a strong password" 
                                required
                            >
                            <svg class="form-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <rect x="4" y="9" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <path d="M6 9V6c0-1.66 1.34-3 3-3s3 1.34 3 3v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                placeholder="Confirm your password" 
                                required
                            >
                            <svg class="form-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <rect x="4" y="9" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <path d="M6 9V6c0-1.66 1.34-3 3-3s3 1.34 3 3v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                placeholder="+91 XXXXX XXXXX" 
                            >
                        </div>

                        <label class="checkbox-label">
                            <input type="checkbox" name="terms" id="terms" required>
                            <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
                        </label>

                        <label class="checkbox-label">
                            <input type="checkbox" name="newsletter" id="newsletter" checked>
                            <span>Send me wellness tips and exclusive offers</span>
                        </label>

                        <button type="submit" class="btn-auth-primary">Create Account</button>
                    </form>

                    <div class="auth-divider">
                        <span>OR</span>
                    </div>

                    <div class="social-login">
                        <button class="btn-social btn-google" onclick="alert('Google signup coming soon')">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M18.6 10.23c0-.82-.1-1.42-.25-2.05h-8.9v3.26h5.5c-.15.95-.74 2.35-2.04 3.06v2.34h3.3c1.96-1.83 3.09-4.53 3.09-7.61z"/>
                                <path d="M9.34 15.13c-.82.69-2.04 1.12-3.44 1.12-2.6 0-4.8-1.74-5.58-4.15H.01v2.4C1.56 18.45 4.97 20 9.34 20c2.7 0 4.96-.89 6.62-2.42l-3.09-2.45z"/>
                                <path d="M3.99 10c0-.69.12-1.35.32-1.97V5.07H.4C.14 6.55 0 8.22 0 10s.14 3.45.4 4.93l3.9-3.15c-.2-.63-.32-1.28-.32-1.97z"/>
                                <path d="M9.34 3.58c1.68 0 2.84.57 3.5 1.04l2.6-2.58C14.3 1.05 12.04.22 9.34.22 4.97.22 1.56 1.87.01 4.8l3.98 3.1c.78-2.4 2.98-4.32 5.35-4.32z"/>
                            </svg>
                            Google
                        </button>
                        <button class="btn-social btn-facebook" onclick="alert('Facebook signup coming soon')">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M20 10.08c0-5.53-4.5-10.08-10.06-10.08-5.57 0-10.08 4.54-10.08 10.08 0 5.02 3.66 9.2 8.44 9.95v-7.04h-2.54V10.4h2.54V8.1c0-2.55 1.51-3.95 3.83-3.95 1.11 0 2.27.2 2.27.2v2.5h-1.28c-1.26 0-1.65.78-1.65 1.58v1.9h2.8l-.45 2.57h-2.35v7.04c4.78-.74 8.44-4.93 8.44-9.95z"/>
                            </svg>
                            Facebook
                        </button>
                    </div>

                    <p class="auth-footer">
                        Already have an account? 
                        <a href="<?php echo site_url('/login'); ?>">Login here</a>
                    </p>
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

    <script src="<?php echo get_template_directory_uri(); ?>/script.js"></script>
    <?php wp_footer(); ?>
</body>
</html>