<?php
/**
 * Vedashi Wellness - About Page (about.php)
 * Rooted in Nature, Guided by Ayurveda
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo( 'name' ); ?> - About Us</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

   <?php get_header(); ?>
    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1511497584788-876760111969?w=1920&q=80&auto=format" alt="Ancient forest">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="about-hero-content">
                <div class="hero-badge">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2C8 2 6 4 6 6C6 7.1 6.9 8 8 8C9.1 8 10 7.1 10 6C10 4 8 2 8 2Z" fill="currentColor"/>
                        <circle cx="8" cy="11" r="3" stroke="currentColor" stroke-width="1.5" fill="none"/>
                    </svg>
                    <span>Our Story</span>
                </div>
                <h1 class="hero-title">
                    From Ancient Forests<br/>
                    <span class="hero-title-accent">to Your Home</span>
                </h1>
                <p class="hero-description">
                    Discover the philosophy behind Vedashi and how we're bringing 5000 years of<br class="desktop-break"/>
                    Ayurvedic wisdom to modern wellness seekers around the world.
                </p>
            </div>
        </div>
    </section>

    <!-- Our Mission Section -->
    <section class="about-mission">
        <div class="container">
            <div class="mission-grid">
                <div class="mission-content">
                    <span class="section-label">Our Mission</span>
                    <h2 class="mission-title">Bridging Ancient Wisdom<br/><span class="text-accent">and Modern Science</span></h2>
                    <p class="mission-text">
                        At Vedashi, we believe that true wellness comes from honoring the ancient traditions of Ayurveda 
                        while embracing modern scientific validation. Our mission is to make authentic, forest-sourced 
                        Ayurvedic medicines accessible to everyone seeking a natural path to balance and healing.
                    </p>
                    <p class="mission-text">
                        We are committed to sustainability, ethical sourcing, and the highest standards of purity, 
                        ensuring every product we create is a testament to nature's healing power.
                    </p>
                    <div class="mission-cta">
                        <a href="<?php echo site_url('/shop'); ?>" class="btn-mission">Explore Our Products</a>
                    </div>
                </div>
                <div class="mission-image">
                    <img src="https://images.unsplash.com/photo-1545239705-1564e58b9e4a?w=800&q=80&auto=format" alt="Ayurvedic ingredients">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values Section -->
    <section class="about-values">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Core Values</h2>
                <p class="section-subtitle">Principles that guide every decision we make</p>
            </div>

            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                            <circle cx="20" cy="20" r="18" stroke="#4F6F52" stroke-width="2" fill="none"/>
                            <path d="M20 8c4 0 6 4 6 8 0 6-6 10-6 10s-6-4-6-10c0-4 2-8 6-8z" fill="#4F6F52"/>
                            <circle cx="20" cy="15" r="2" fill="#e6f0e2"/>
                        </svg>
                    </div>
                    <h3 class="value-title">Authenticity</h3>
                    <p class="value-desc">Every ingredient is sourced directly from pristine forests and verified for purity. We never compromise on quality or origin.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                            <path d="M8 20c0-6.627 5.373-12 12-12s12 5.373 12 12-5.373 12-12 12-12-5.373-12-12z" stroke="#4F6F52" stroke-width="2" fill="none"/>
                            <path d="M20 14v6h6" stroke="#4F6F52" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="value-title">Sustainability</h3>
                    <p class="value-desc">We practice ethical harvesting and forest conservation, ensuring our medicines heal people while preserving nature for generations.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                            <path d="M20 4l5.09 10.26L36 16.07l-8.05 7.85L29.27 36 20 31.27 10.73 36 12.05 23.92 4 16.07l10.91-1.81L20 4z" fill="#D99A4A"/>
                        </svg>
                    </div>
                    <h3 class="value-title">Excellence</h3>
                    <p class="value-desc">Lab-tested, certified, and formulated by Ayurvedic experts. We maintain the highest standards in every batch.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                            <path d="M20 4c8.84 0 16 7.16 16 16s-7.16 16-16 16S4 28.84 4 20 11.16 4 20 4zm-2 12v8h4v-8h-4zm0-4v2h4v-2h-4z" fill="#4F6F52"/>
                        </svg>
                    </div>
                    <h3 class="value-title">Transparency</h3>
                    <p class="value-desc">We believe in full disclosure. Know exactly where your ingredients come from and how they're processed.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Journey Section -->
    <section class="about-journey">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Journey</h2>
                <p class="section-subtitle">From passion to purpose</p>
            </div>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-marker">2018</div>
                    <div class="timeline-content">
                        <h3>The Beginning</h3>
                        <p>Founded by a passionate group of Ayurvedic practitioners and wellness enthusiasts, Vedashi was born from a vision to make authentic Ayurveda accessible to the modern world.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">2019</div>
                    <div class="timeline-content">
                        <h3>First Partnership</h3>
                        <p>We established our first sustainable forestry partnerships with certified herb cultivators, ensuring 100% natural and ethically sourced ingredients.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">2020</div>
                    <div class="timeline-content">
                        <h3>Lab Certification</h3>
                        <p>Achieved GMP and ISO 9001 certifications. Every product now undergoes rigorous lab testing to ensure purity, potency, and safety.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">2021</div>
                    <div class="timeline-content">
                        <h3>Community Growth</h3>
                        <p>Reached 5000+ satisfied customers across India. Launched our expert consultation program to provide personalized wellness guidance.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">2022</div>
                    <div class="timeline-content">
                        <h3>Expansion & Innovation</h3>
                        <p>Expanded our product range to 50+ formulations. Introduced digital wellness assessments and personalized recommendation system.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">2024</div>
                    <div class="timeline-content">
                        <h3>Global Vision</h3>
                        <p>Continuing to grow with a commitment to bringing Ayurvedic wellness to health-conscious individuals worldwide.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="about-why">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Why Choose Vedashi</h2>
                <p class="section-subtitle">What sets us apart in the wellness industry</p>
            </div>

            <div class="why-grid">
                <div class="why-card">
                    <div class="why-icon">🌲</div>
                    <h3>100% Forest-Sourced</h3>
                    <p>Direct partnerships with sustainable forest cultivators. Every herb is hand-selected from pristine natural sources.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon">🔬</div>
                    <h3>Lab Tested & Certified</h3>
                    <p>GMP certified, ISO 9001 compliant, and AYUSH approved. Rigorous quality control at every stage of production.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon">👨‍⚕️</div>
                    <h3>Expert Formulations</h3>
                    <p>Created by experienced Ayurvedic practitioners combining ancient wisdom with modern scientific understanding.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon">🎯</div>
                    <h3>Personalized Approach</h3>
                    <p>Free Dosha assessment and personalized consultations to help you find the perfect products for your unique constitution.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon">💚</div>
                    <h3>No Fillers or Additives</h3>
                    <p>Pure, unadulterated formulations. No artificial ingredients, preservatives, or harmful chemicals.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon">🌍</div>
                    <h3>Sustainable Practices</h3>
                    <p>Committed to environmental preservation and ethical sourcing that benefits both people and planet.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="about-team">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Meet Our Team</h2>
                <p class="section-subtitle">Passionate experts dedicated to your wellness</p>
            </div>

            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&q=80&auto=format" alt="Dr. Priya Sharma">
                    </div>
                    <h3 class="member-name">Dr. Priya Sharma</h3>
                    <p class="member-title">Founder & Chief Ayurvedic Consultant</p>
                    <p class="member-bio">30+ years of experience in traditional Ayurveda and holistic wellness. PhD in Ayurvedic Science.</p>
                </div>

                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80&auto=format" alt="Rajesh Kumar">
                    </div>
                    <h3 class="member-name">Rajesh Kumar</h3>
                    <p class="member-title">Sourcing & Sustainability Lead</p>
                    <p class="member-bio">Forest conservation expert with deep connections to sustainable herb cultivators across India.</p>
                </div>

                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&q=80&auto=format" alt="Anjali Desai">
                    </div>
                    <h3 class="member-name">Anjali Desai</h3>
                    <p class="member-title">Product Development & Quality Assurance</p>
                    <p class="member-bio">Biochemist specializing in natural product formulation and herbal medicine quality standards.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="about-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number">5000+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Products</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Forest-Sourced Herbs</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">5000</div>
                    <div class="stat-label">Years of Wisdom</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="about-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Start Your Wellness Journey?</h2>
                <p>Explore our curated collection of authentic Ayurvedic medicines and discover what nature can do for you.</p>
                <div class="cta-buttons">
                    <a href="<?php echo site_url('/shop'); ?>" class="btn-cta-primary">Shop Now</a>
                    <a href="<?php echo site_url('/contact'); ?>" class="btn-cta-secondary">Get Consultation</a>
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