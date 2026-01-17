
<?php
/**
 * Vedashi Wellness - Rewards Page (reward.php)
 * Rooted in Nature, Guided by Ayurveda
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wellness Rewards - <?php bloginfo( 'name' ); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
   

  
<?php get_header(); ?>
    
    <!-- Rewards Hero Section -->
    <section class="rewards-hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1512429234305-12fe5b0b0f07?w=1920&q=80&auto=format" alt="Wellness Rewards" class="hero-bg-image">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="rewards-hero-content">
                <div class="hero-badge">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2L6 6L2 6.5L5 9.5L4.5 14L8 12L11.5 14L11 9.5L14 6.5L10 6L8 2Z" fill="currentColor"/>
                    </svg>
                    <span>Wellness Rewards Program</span>
                </div>
                <h1 class="hero-title">
                    Earn Wellness Points.<br/>
                    <span class="hero-title-accent">Live Better.</span>
                </h1>
                <p class="hero-description">
                    Every purchase, referral, and wellness action brings you closer to exclusive rewards,<br class="desktop-break"/>
                    discounts, and personalized Ayurvedic consultations.
                </p>

                <!-- Rewards Dashboard Card -->
                <div class="rewards-dashboard-card">
                    <div class="rewards-points-display">
                        <div class="points-icon">
                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="22" fill="#D99A4A" opacity="0.2"/>
                                <path d="M24 8L20 18L10 20L16 26L14.5 36L24 31L33.5 36L32 26L38 20L28 18L24 8Z" fill="#D99A4A"/>
                            </svg>
                        </div>
                        <div class="points-info">
                            <span class="points-label">Your Wellness Points</span>
                            <span class="points-value">2,450</span>
                        </div>
                    </div>
                    <div class="rewards-tier">
                        <span class="tier-label">Current Tier</span>
                        <span class="tier-name">🌿 Forest Guardian</span>
                    </div>
                    <button class="btn-hero-primary">Redeem Points</button>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">How to Earn Wellness Points</h2>
                <p class="section-subtitle">Simple actions, meaningful rewards</p>
            </div>

            <div class="earn-ways-grid">
                <div class="earn-way-card">
                    <div class="earn-icon">
                        <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                            <circle cx="28" cy="28" r="26" fill="#e6f0e2"/>
                            <path d="M20 28h16M28 20v16" stroke="#4F6F52" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="earn-title">Make a Purchase</h3>
                    <p class="earn-desc">Earn 10 points for every ₹100 spent on Ayurvedic products</p>
                    <span class="earn-points">10 pts per ₹100</span>
                </div>

                <div class="earn-way-card">
                    <div class="earn-icon">
                        <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                            <circle cx="28" cy="28" r="26" fill="#e6f0e2"/>
                            <path d="M20 28h8l4-8 4 16 4-8h8" stroke="#4F6F52" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="earn-title">Write a Review</h3>
                    <p class="earn-desc">Share your wellness journey and help others discover healing</p>
                    <span class="earn-points">50 pts per review</span>
                </div>

                <div class="earn-way-card">
                    <div class="earn-icon">
                        <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                            <circle cx="28" cy="28" r="26" fill="#e6f0e2"/>
                            <path d="M20 36h16M24 28h8M26 20h4" stroke="#4F6F52" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="earn-title">Refer a Friend</h3>
                    <p class="earn-desc">Spread wellness wisdom and earn rewards for each referral</p>
                    <span class="earn-points">200 pts per referral</span>
                </div>

                <div class="earn-way-card">
                    <div class="earn-icon">
                        <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                            <circle cx="28" cy="28" r="26" fill="#e6f0e2"/>
                            <circle cx="28" cy="24" r="6" stroke="#4F6F52" stroke-width="3"/>
                            <path d="M18 40a10 10 0 0 1 20 0" stroke="#4F6F52" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="earn-title">Complete Profile</h3>
                    <p class="earn-desc">Fill out your wellness profile for personalized recommendations</p>
                    <span class="earn-points">100 pts one-time</span>
                </div>

                <div class="earn-way-card">
                    <div class="earn-icon">
                        <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                            <circle cx="28" cy="28" r="26" fill="#e6f0e2"/>
                            <path d="M28 16v24M16 28h24" stroke="#4F6F52" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="28" cy="28" r="10" stroke="#4F6F52" stroke-width="3"/>
                        </svg>
                    </div>
                    <h3 class="earn-title">Take Dosha Quiz</h3>
                    <p class="earn-desc">Discover your unique constitution with our Ayurvedic assessment</p>
                    <span class="earn-points">75 pts one-time</span>
                </div>

                <div class="earn-way-card">
                    <div class="earn-icon">
                        <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                            <circle cx="28" cy="28" r="26" fill="#e6f0e2"/>
                            <path d="M28 20v8l6 4" stroke="#4F6F52" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="28" cy="28" r="12" stroke="#4F6F52" stroke-width="3"/>
                        </svg>
                    </div>
                    <h3 class="earn-title">Birthday Bonus</h3>
                    <p class="earn-desc">Celebrate your special day with bonus wellness points</p>
                    <span class="earn-points">300 pts annually</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Membership Tiers Section -->
    <section class="membership-tiers">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Wellness Membership Tiers</h2>
                <p class="section-subtitle">Unlock exclusive benefits as you grow on your wellness journey</p>
            </div>

            <div class="tiers-grid">
                <!-- Seedling Tier -->
                <div class="tier-card">
                    <div class="tier-header">
                        <div class="tier-icon">🌱</div>
                        <h3 class="tier-name">Seedling</h3>
                        <p class="tier-requirement">0 - 999 points</p>
                    </div>
                    <ul class="tier-benefits">
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Earn points on purchases</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Birthday bonus points</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Access to wellness blog</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Email newsletters</span>
                        </li>
                    </ul>
                </div>

                <!-- Forest Guardian Tier -->
                <div class="tier-card featured">
                    <div class="tier-badge">Most Popular</div>
                    <div class="tier-header">
                        <div class="tier-icon">🌿</div>
                        <h3 class="tier-name">Forest Guardian</h3>
                        <p class="tier-requirement">1,000 - 4,999 points</p>
                    </div>
                    <ul class="tier-benefits">
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span><strong>All Seedling benefits</strong></span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>10% off all purchases</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Free shipping on orders ₹500+</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>1 free wellness consultation</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#D99A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Early access to new products</span>
                        </li>
                    </ul>
                </div>

                <!-- Ayurvedic Master Tier -->
                <div class="tier-card">
                    <div class="tier-header">
                        <div class="tier-icon">🌳</div>
                        <h3 class="tier-name">Ayurvedic Master</h3>
                        <p class="tier-requirement">5,000+ points</p>
                    </div>
                    <ul class="tier-benefits">
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span><strong>All Guardian benefits</strong></span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>15% off all purchases</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Free shipping on all orders</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>3 free wellness consultations</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Exclusive VIP events</span>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16 6L8 14l-4-4" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Personalized product bundles</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Redeem Rewards Section -->
    <section class="redeem-rewards">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Redeem Your Wellness Points</h2>
                <p class="section-subtitle">Transform points into meaningful wellness experiences</p>
            </div>

            <div class="rewards-catalog-grid">
                <div class="reward-item">
                    <div class="reward-image">
                        <img src="https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=400&q=80&auto=format" alt="Discount Coupon" loading="lazy">
                    </div>
                    <div class="reward-content">
                        <h3 class="reward-title">₹100 OFF Coupon</h3>
                        <p class="reward-desc">Save on your next Ayurvedic medicine purchase</p>
                        <div class="reward-footer">
                            <span class="reward-cost">500 points</span>
                            <button class="btn-redeem">Redeem</button>
                        </div>
                    </div>
                </div>

                <div class="reward-item">
                    <div class="reward-image">
                        <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400&q=80&auto=format" alt="Free Consultation" loading="lazy">
                    </div>
                    <div class="reward-content">
                        <h3 class="reward-title">Free Wellness Consultation</h3>
                        <p class="reward-desc">30-minute session with Ayurvedic expert</p>
                        <div class="reward-footer">
                            <span class="reward-cost">1,000 points</span>
                            <button class="btn-redeem">Redeem</button>
                        </div>
                    </div>
                </div>

                <div class="reward-item">
                    <div class="reward-image">
                        <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=400&q=80&auto=format" alt="Free Product" loading="lazy">
                    </div>
                    <div class="reward-content">
                        <h3 class="reward-title">Free Triphala Supreme</h3>
                        <p class="reward-desc">Complimentary bottle of our bestselling product</p>
                        <div class="reward-footer">
                            <span class="reward-cost">1,500 points</span>
                            <button class="btn-redeem">Redeem</button>
                        </div>
                    </div>
                </div>

                <div class="reward-item">
                    <div class="reward-image">
                        <img src="https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?w=400&q=80&auto=format" alt="Gift Set" loading="lazy">
                    </div>
                    <div class="reward-content">
                        <h3 class="reward-title">Wellness Gift Set</h3>
                        <p class="reward-desc">Curated selection of 5 premium products</p>
                        <div class="reward-footer">
                            <span class="reward-cost">3,000 points</span>
                            <button class="btn-redeem">Redeem</button>
                        </div>
                    </div>
                </div>

                <div class="reward-item">
                    <div class="reward-image">
                        <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=400&q=80&auto=format" alt="Free Shipping" loading="lazy">
                    </div>
                    <div class="reward-content">
                        <h3 class="reward-title">Free Shipping Pass</h3>
                        <p class="reward-desc">Free delivery on your next 3 orders</p>
                        <div class="reward-footer">
                            <span class="reward-cost">750 points</span>
                            <button class="btn-redeem">Redeem</button>
                        </div>
                    </div>
                </div>

                <div class="reward-item">
                    <div class="reward-image">
                        <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=400&q=80&auto=format" alt="Workshop" loading="lazy">
                    </div>
                    <div class="reward-content">
                        <h3 class="reward-title">Ayurveda Workshop</h3>
                        <p class="reward-desc">Attend exclusive online wellness workshop</p>
                        <div class="reward-footer">
                            <span class="reward-cost">2,000 points</span>
                            <button class="btn-redeem">Redeem</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Referral Program Section -->
    <section class="referral-program">
        <div class="container">
            <div class="referral-content-wrapper">
                <div class="referral-content">
                    <h2 class="referral-title">Share the Gift of Wellness</h2>
                    <p class="referral-text">
                        Invite friends to experience authentic Ayurveda. When they make their first purchase, 
                        you both earn 200 wellness points!
                    </p>
                    <div class="referral-code-box">
                        <label>Your Unique Referral Code</label>
                        <div class="code-input-wrapper">
                            <input type="text" value="WELLNESS-ABC123" readonly class="referral-code-input">
                            <button class="btn-copy-code">Copy Code</button>
                        </div>
                    </div>
                    <div class="referral-stats">
                        <div class="stat-item">
                            <span class="stat-number">12</span>
                            <span class="stat-label">Friends Referred</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">2,400</span>
                            <span class="stat-label">Points Earned</span>
                        </div>
                    </div>
                </div>
                <div class="referral-image">
                    <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800&q=80&auto=format" alt="Share wellness">
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="rewards-faq">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Everything you need to know about our rewards program</p>
            </div>

            <div class="faq-grid">
                <div class="faq-item">
                    <h3 class="faq-question">How do I join the Wellness Rewards Program?</h3>
                    <p class="faq-answer">Simply create an account on our website and you're automatically enrolled! Start earning points with your first purchase.</p>
                </div>

                <div class="faq-item">
                    <h3 class="faq-question">Do my points expire?</h3>
                    <p class="faq-answer">Points remain active for 12 months from the date of earning. Keep engaging with us to maintain your balance!</p>
                </div>

                <div class="faq-item">
                    <h3 class="faq-question">Can I combine points with other discounts?</h3>
                    <p class="faq-answer">Yes! You can use your redeemed rewards alongside most promotional offers for maximum savings.</p>
                </div>

                <div class="faq-item">
                    <h3 class="faq-question">How do I check my points balance?</h3>
                    <p class="faq-answer">Log in to your account and visit the Rewards page. Your current balance and tier status will be displayed at the top.</p>
                </div>

                <div class="faq-item">
                    <h3 class="faq-question">What happens when I reach a new tier?</h3>
                    <p class="faq-answer">You'll receive an email notification and unlock all benefits of your new tier immediately. Tier status is updated in real-time!</p>
                </div>

                <div class="faq-item">
                    <h3 class="faq-question">Can I gift my points to someone else?</h3>
                    <p class="faq-answer">Currently, points are non-transferable, but you can use your points to purchase gift sets or vouchers for loved ones.</p>
                </div>

                <div class="faq-item">
                    <h3 class="faq-question">How long does it take for points to appear in my account?</h3>
                    <p class="faq-answer">Purchase points are added within 24 hours of order delivery. Activity-based points (reviews, referrals) appear instantly upon completion.</p>
                </div>

                <div class="faq-item">
                    <h3 class="faq-question">What if I return a product I earned points on?</h3>
                    <p class="faq-answer">If you return a product, the points earned from that purchase will be deducted from your account balance.</p>
                </div>
            </div>

            <div class="faq-cta">
                <p class="faq-cta-text">Still have questions about our Wellness Rewards?</p>
                <button class="btn-faq-contact">Contact Our Support Team</button>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="rewards-cta">
        <div class="container">
            <div class="cta-content">
                <div class="cta-icon">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                        <circle cx="32" cy="32" r="30" fill="#D99A4A" opacity="0.2"/>
                        <path d="M32 12L28 24L16 26L24 34L22 46L32 40L42 46L40 34L48 26L36 24L32 12Z" fill="#D99A4A"/>
                    </svg>
                </div>
                <h2 class="cta-title">Ready to Start Your Wellness Journey?</h2>
                <p class="cta-description">Join thousands of members earning rewards while discovering authentic Ayurvedic healing</p>
                <div class="cta-buttons">
                    <button class="btn-cta-primary">Create Free Account</button>
                    <button class="btn-cta-secondary">Explore Products</button>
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
    <script src="<?php echo get_template_directory_uri(); ?>/script.js"></script>
</body>
</html>