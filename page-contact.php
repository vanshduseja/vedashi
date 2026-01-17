<?php
/**
 * Template Name: Contact
 * Vedashi Wellness - Contact Page
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php bloginfo( 'name' ); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
<?php get_header(); ?>
   
    <!-- Contact Hero -->
    <section class="contact-hero">
        <div class="contact-hero-background">
            <img src="https://images.unsplash.com/photo-1545239705-1564e58b9e4a?w=1920&q=80&auto=format" alt="Ayurvedic consultation">
            <div class="contact-hero-overlay"></div>
        </div>
        <div class="container">
            <div class="contact-hero-content">
                <h1 class="contact-hero-title">Let's Begin Your<br/><span class="title-accent">Wellness Journey</span></h1>
                <p class="contact-hero-subtitle">We're here to guide you toward natural healing and balance</p>
            </div>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="contact-info-section">
        <div class="container">
            <div class="contact-info-grid">
                <div class="contact-info-card">
                    <div class="info-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M24 28C24 28 26 26 26 22V12L16 6L6 12V22C6 26 8 28 8 28" stroke="#4F6F52" stroke-width="2" stroke-linecap="round"/>
                            <path d="M16 22C18.2091 22 20 20.2091 20 18C20 15.7909 18.2091 14 16 14C13.7909 14 12 15.7909 12 18C12 20.2091 13.7909 22 16 22Z" stroke="#4F6F52" stroke-width="2"/>
                            <path d="M16 22V28" stroke="#4F6F52" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="info-title">Visit Our Wellness Center</h3>
                    <p class="info-text">123 Forest Lane, Ayurveda District<br/>Bhopal, Madhya Pradesh 462001<br/>India</p>
                    <a href="#" class="info-link">Get Directions →</a>
                </div>

                <div class="contact-info-card">
                    <div class="info-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M22 10C22 10 24 12 24 16C24 20 22 22 22 22" stroke="#4F6F52" stroke-width="2" stroke-linecap="round"/>
                            <path d="M10 10C10 10 8 12 8 16C8 20 10 22 10 22" stroke="#4F6F52" stroke-width="2" stroke-linecap="round"/>
                            <rect x="12" y="8" width="8" height="16" rx="2" stroke="#4F6F52" stroke-width="2"/>
                        </svg>
                    </div>
                    <h3 class="info-title">Call Us Anytime</h3>
                    <p class="info-text">Customer Care: +91 755 123 4567<br/>Consultation: +91 755 123 4568<br/>Mon-Sat: 9AM - 7PM IST</p>
                    <a href="tel:+917551234567" class="info-link">Call Now →</a>
                </div>

                <div class="contact-info-card">
                    <div class="info-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <rect x="4" y="8" width="24" height="16" rx="2" stroke="#4F6F52" stroke-width="2"/>
                            <path d="M4 10L16 18L28 10" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="info-title">Email Support</h3>
                    <p class="info-text">General: info@vedashiwellness.com<br/>Support: support@vedashiwellness.com<br/>24/7 Response Time</p>
                    <a href="mailto:info@vedashiwellness.com" class="info-link">Send Email →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-form-container">
                    <div class="form-header">
                        <h2 class="form-title">Send Us a Message</h2>
                        <p class="form-subtitle">Share your wellness goals or questions with our experts</p>
                    </div>

                    <form class="contact-form" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" placeholder="Your name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" placeholder="your@email.com" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="+91 12345 67890">
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Select a topic</option>
                                    <option value="consultation">Book Consultation</option>
                                    <option value="product">Product Inquiry</option>
                                    <option value="order">Order Support</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <textarea id="message" name="message" rows="6" placeholder="Tell us how we can help you on your wellness journey..." required></textarea>
                        </div>

                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter">
                                <span>Yes, I'd like to receive wellness tips and exclusive offers</span>
                            </label>
                        </div>

                        <button type="submit" class="btn-submit">Send Message</button>
                        <p class="form-note">We typically respond within 24 hours</p>
                    </form>
                </div>

                <div class="contact-sidebar">
                    <div class="sidebar-card consultation-card">
                        <div class="consultation-icon">
                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="20" stroke="#D99A4A" stroke-width="2"/>
                                <path d="M24 14C24 14 20 18 20 22C20 24.2091 21.7909 26 24 26C26.2091 26 28 24.2091 28 22C28 18 24 14 24 14Z" fill="#D99A4A"/>
                                <circle cx="24" cy="32" r="2" fill="#D99A4A"/>
                            </svg>
                        </div>
                        <h3>Book a Free Consultation</h3>
                        <p>Speak with our Ayurvedic experts to create your personalized wellness plan.</p>
                        <ul class="consultation-benefits">
                            <li>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M13 4L6 11L3 8" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>30-minute session</span>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M13 4L6 11L3 8" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Dosha assessment</span>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M13 4L6 11L3 8" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Custom recommendations</span>
                            </li>
                        </ul>
                        <button class="btn-consultation">Schedule Now</button>
                    </div>

                    <div class="sidebar-card faq-card">
                        <h3>Quick Answers</h3>
                        <div class="faq-item">
                            <h4>Shipping & Delivery</h4>
                            <p>Free shipping on orders above ₹999. Delivery within 3-5 business days.</p>
                        </div>
                        <div class="faq-item">
                            <h4>Return Policy</h4>
                            <p>30-day money-back guarantee on all products. No questions asked.</p>
                        </div>
                        <div class="faq-item">
                            <h4>Product Authenticity</h4>
                            <p>All products are lab-tested and certified by AYUSH ministry.</p>
                        </div>
                        <a href="#" class="faq-link">View All FAQs →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="map-container">
            <div class="map-overlay">
                <div class="map-info">
                    <h3>Visit Our Wellness Center</h3>
                    <p>Experience our Ayurvedic sanctuary in person</p>
                    <button class="btn-map">Get Directions</button>
                </div>
            </div>
            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?w=1920&q=80&auto=format" alt="Wellness center location" class="map-image">
        </div>
    </section>

    <!-- Trust Section -->
    <section class="contact-trust">
        <div class="container">
            <div class="trust-content">
                <h2 class="trust-title">Trusted by Thousands</h2>
                <div class="trust-stats-grid">
                    <div class="trust-stat">
                        <span class="stat-number">15,000+</span>
                        <span class="stat-label">Happy Customers</span>
                    </div>
                    <div class="trust-stat">
                        <span class="stat-number">4.9/5</span>
                        <span class="stat-label">Average Rating</span>
                    </div>
                    <div class="trust-stat">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">5-Star Reviews</span>
                    </div>
                    <div class="trust-stat">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Natural Ingredients</span>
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

    <?php wp_footer(); ?>
</body>
</html>