<?php get_header(); ?>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
  <!-- Hero Image -->
  <img 
    src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=1920&q=80&auto=format" 
    class="hero-img"
    alt="Wellness at Vedashi">

  <!-- Overlay -->
  <div class="hero-overlay"></div>

  <!-- Hero Content -->
  <div class="hero-content">
    <span class="badge">🌿 Wellness Guide</span>

    <h1>
      Your Journey to
      <span>Holistic Wellness</span>
    </h1>

    <p>
      Explore our comprehensive library of wellness articles, guides,
      and videos rooted in ancient Ayurvedic wisdom and modern science.
    </p>

    <div class="hero-buttons">
      <a href="<?php echo site_url('/blog'); ?>" class="btn-primary">
        Start Reading <span>→</span>
      </a>
    </div>
  </div>
</section>

<!-- ===== CATEGORIES ===== -->
<section class="section">
  <h2>Browse by Category</h2>
  <p>Dive into topics that matter to your wellness journey</p>

  <div class="category-grid">
    <div class="category-card">
      <div class="icon-box heart">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
        </svg>
      </div>
      <h3>Heart Health</h3>
      <p>Natural support for cardiovascular wellness</p>
      <span class="article-count">12 articles</span>
    </div>

    <div class="category-card">
      <div class="icon-box brain">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"></path>
          <path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z"></path>
        </svg>
      </div>
      <h3>Mental Wellness</h3>
      <p>Herbs for cognitive function and clarity</p>
      <span class="article-count">18 articles</span>
    </div>

    <div class="category-card">
      <div class="icon-box moon">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
        </svg>
      </div>
      <h3>Sleep & Stress</h3>
      <p>Natural remedies for restful nights</p>
      <span class="article-count">15 articles</span>
    </div>

    <div class="category-card">
      <div class="icon-box energy">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
        </svg>
      </div>
      <h3>Energy & Vitality</h3>
      <p>Boost your natural energy levels</p>
      <span class="article-count">10 articles</span>
    </div>

    <div class="category-card">
      <div class="icon-box shield">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
        </svg>
      </div>
      <h3>Immunity</h3>
      <p>Strengthen your body's defenses</p>
      <span class="article-count">14 articles</span>
    </div>

    <div class="category-card">
      <div class="icon-box leaf">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
          <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
        </svg>
      </div>
      <h3>Digestive Health</h3>
      <p>Support gut health naturally</p>
      <span class="article-count">11 articles</span>
    </div>
  </div>
</section>

<!-- ===== FEATURED ARTICLES ===== -->
<section class="section" style="background: #f9fafb;">
  <div class="section-header">
    <div class="upper-section">
      <span class="small-badge">✨ Featured</span>
      <h2>Popular Articles</h2>
    </div>
    <a href="<?php echo site_url('/blog'); ?>" class="view-all">View All →</a>
  </div>

  <div class="article-grid">
    <div class="article-card large">
      <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=800&h=800&fit=crop&auto=format&q=80" alt="Ashwagandha Guide">
      <div class="article-content">
        <span class="tag">Ayurveda</span>
        <h3>The Complete Guide to Ashwagandha</h3>
        <p>Discover the ancient adaptogen taking the wellness world by storm.</p>
        <small>8 min read</small>
      </div>
    </div>

    <div class="article-card">
      <img src="https://images.unsplash.com/photo-1512069675100-b04c0f3133a6?w=600&h=600&fit=crop&auto=format&q=80" alt="Doshas">
      <div class="article-content">
        <span class="tag">Ayurveda Basics</span>
        <h3>Understanding Your Doshas</h3>
        <p>Learn about Vata, Pitta & Kapha.</p>
        <small>12 min read</small>
      </div>
    </div>

    <div class="article-card">
      <img src="https://images.unsplash.com/photo-1615485500704-8e990f9900f7?w=600&h=600&fit=crop&auto=format&q=80" alt="Immunity Herbs">
      <div class="article-content">
        <span class="tag">Immunity</span>
        <h3>Top 10 Immunity Boosting Herbs</h3>
        <p>Natural ways to strengthen immunity.</p>
        <small>6 min read</small>
      </div>
    </div>

    <div class="article-card">
      <img src="https://images.unsplash.com/photo-1545389336-cf090694435e?w=600&h=600&fit=crop&auto=format&q=80" alt="Meditation">
      <div class="article-content">
        <span class="tag">Mental Wellness</span>
        <h3>Meditation for Beginners</h3>
        <p>Start your meditation journey.</p>
        <small>5 min read</small>
      </div>
    </div>
  </div>
</section>

<!-- ===== VIDEO SECTION ===== -->
<!-- ===== VIDEO SECTION ===== -->
<section class="section video-section">
  <span class="small-badge red">▶ Video Library</span>
  <h2>Learn Through Videos</h2>
  <p>Watch our expert-led wellness tutorials</p>

  <div class="video-grid">
    <div class="video-card">
      <div class="video-thumb-img">
        <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&h=400&fit=crop&auto=format&q=80" alt="Morning Wellness Routine">
        <div class="play-overlay">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor">
            <polygon points="5 3 19 12 5 21 5 3"></polygon>
          </svg>
        </div>
      </div>
      <h3>Morning Wellness Routine</h3>
      <small>12K views • 15:32</small>
    </div>

    <div class="video-card">
      <div class="video-thumb-img">
        <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=600&h=400&fit=crop&auto=format&q=80" alt="Ayurvedic Cooking">
        <div class="play-overlay">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor">
            <polygon points="5 3 19 12 5 21 5 3"></polygon>
          </svg>
        </div>
      </div>
      <h3>Ayurvedic Cooking Basics</h3>
      <small>8K views • 22:15</small>
    </div>

    <div class="video-card">
      <div class="video-thumb-img">
        <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&h=400&fit=crop&auto=format&q=80" alt="Yoga for Energy">
        <div class="play-overlay">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor">
            <polygon points="5 3 19 12 5 21 5 3"></polygon>
          </svg>
        </div>
      </div>
      <h3>Yoga for Energy</h3>
      <small>15K views • 30:00</small>
    </div>

    <div class="video-card">
      <div class="video-thumb-img">
        <img src="https://images.unsplash.com/photo-1545389336-cf090694435e?w=600&h=400&fit=crop&auto=format&q=80" alt="Breathing Techniques">
        <div class="play-overlay">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor">
            <polygon points="5 3 19 12 5 21 5 3"></polygon>
          </svg>
        </div>
      </div>
      <h3>Breathing Techniques</h3>
      <small>9K views • 18:45</small>
    </div>
  </div>
</section>

<!-- ===== WELLNESS TIPS SECTION ===== -->
<section class="section" style="background: var(--white);">
  <h2>Quick Wellness Tips</h2>
  <p>Simple practices for daily wellness</p>
  
  <div class="tips-grid">
    <div class="tip-card">
      <div class="tip-icon">🌅</div>
      <h3>Morning Ritual</h3>
      <p>Start your day with warm lemon water and 10 minutes of meditation</p>
    </div>
    
    <div class="tip-card">
      <div class="tip-icon">🧘</div>
      <h3>Mindful Movement</h3>
      <p>Practice gentle yoga or stretching for 15-20 minutes daily</p>
    </div>
    
    <div class="tip-card">
      <div class="tip-icon">🍵</div>
      <h3>Herbal Teas</h3>
      <p>Sip on tulsi or chamomile tea throughout the day for calm</p>
    </div>
    
    <div class="tip-card">
      <div class="tip-icon">😴</div>
      <h3>Sleep Hygiene</h3>
      <p>Maintain a consistent sleep schedule and create a relaxing bedtime routine</p>
    </div>
  </div>
</section>

<!-- ===== NEWSLETTER SECTION ===== -->
<section class="newsletter-section">
  <div class="newsletter-icon">✨</div>
  
  <h2>Get Weekly Wellness Tips</h2>
  
  <p>
    Subscribe to our newsletter and receive curated wellness content directly in your inbox.
  </p>
  
  <a href="<?php echo site_url('/shop'); ?>" class="newsletter-btn">
    Explore Products
    <span>→</span>
  </a>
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

<?php get_footer(); ?>