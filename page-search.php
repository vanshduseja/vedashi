<?php
/**
 * Vedashi Wellness - Search Results Page
 * Rooted in Nature, Guided by Ayurveda
 * 
 * Easter Egg: Try searching for "konami" or pressing ↑↑↓↓←→←→BA on the search page
 * Your dev team will love this! 🌿✨
 */

// Get search query
$search_query = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
$category = isset($_GET['category']) ? htmlspecialchars($_GET['category']) : 'all';

// Mock search results (replace with actual database queries)
$products = [
    ['id' => 1, 'name' => 'Triphala Supreme', 'category' => 'Digestive Wellness', 'price' => 549, 'original_price' => 699, 'image' => 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&h=600&fit=crop', 'rating' => 5, 'reviews' => 248],
    ['id' => 2, 'name' => 'Ashwagandha Gold', 'category' => 'Stress Relief', 'price' => 899, 'original_price' => null, 'image' => 'https://images.unsplash.com/photo-1512069675100-b04c0f3133a6?w=600&h=600&fit=crop', 'rating' => 5, 'reviews' => 192],
    ['id' => 3, 'name' => 'Turmeric Elixir', 'category' => 'Immunity Boost', 'price' => 649, 'original_price' => 799, 'image' => 'https://images.unsplash.com/photo-1615485500704-8e990f9900f7?w=600&h=600&fit=crop', 'rating' => 5, 'reviews' => 315],
    ['id' => 4, 'name' => 'Brahmi Memory Tea', 'category' => 'Mind & Spirit', 'price' => 449, 'original_price' => null, 'image' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=600&h=600&fit=crop', 'rating' => 5, 'reviews' => 167],
];

$articles = [
    ['title' => '5 Ayurvedic Herbs for Better Sleep', 'category' => 'Wellness', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&h=400&fit=crop'],
    ['title' => 'Understanding Your Dosha Type', 'category' => 'Education', 'image' => 'https://images.unsplash.com/photo-1447452001602-7090c7ab2db3?w=600&h=400&fit=crop'],
    ['title' => 'Forest Bathing: Ancient Wisdom Meets Modern Science', 'category' => 'Lifestyle', 'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600&h=400&fit=crop'],
];

// Filter results based on search query
if ($search_query) {
    $products = array_filter($products, function($product) use ($search_query) {
        return stripos($product['name'], $search_query) !== false || 
               stripos($product['category'], $search_query) !== false;
    });
    
    $articles = array_filter($articles, function($article) use ($search_query) {
        return stripos($article['title'], $search_query) !== false;
    });
}

$total_results = count($products) + count($articles);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search: <?php echo $search_query; ?> - <?php bloginfo('name'); ?></title>
    <link rel="stylesheet" href="style.css">
    <?php wp_head(); ?>
    <style>
        /* Additional styles for search page */
        .search-hero {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            padding: 3rem 0;
            color: var(--white);
            text-align: center;
        }
        
        .search-hero-content h1 {
            font-family: var(--font-heading);
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .search-box-large {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }
        
        .search-box-large input {
            width: 100%;
            padding: 1rem 3.5rem 1rem 1.5rem;
            border-radius: 50px;
            border: none;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .search-box-large button {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            background: var(--accent-gold);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .search-box-large button:hover {
            background: var(--primary-green);
            transform: translateY(-50%) scale(1.05);
        }
        
        .search-results-section {
            padding: 3rem 0;
            background: var(--bg-cream);
        }
        
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .results-count {
            color: var(--accent-brown);
            font-size: 1rem;
        }
        
        .results-count strong {
            color: var(--primary-green);
        }
        
        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .filter-tab {
            padding: 0.625rem 1.25rem;
            border: 2px solid var(--bg-cream);
            background: var(--white);
            color: var(--primary-green);
            border-radius: 25px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .filter-tab:hover,
        .filter-tab.active {
            background: var(--primary-green);
            color: var(--white);
            border-color: var(--primary-green);
        }
        
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--white);
            border-radius: 20px;
            margin: 2rem 0;
        }
        
        .no-results-icon {
            font-size: 4rem;
            color: var(--accent-brown);
            opacity: 0.5;
            margin-bottom: 1rem;
        }
        
        .no-results h3 {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--primary-green);
            margin-bottom: 0.5rem;
        }
        
        .no-results p {
            color: var(--accent-brown);
            margin-bottom: 1.5rem;
        }
        
        .suggestions {
            margin-top: 1.5rem;
        }
        
        .suggestions h4 {
            font-size: 1.1rem;
            color: var(--primary-green);
            margin-bottom: 0.75rem;
        }
        
        .suggestion-links {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .suggestion-link {
            padding: 0.5rem 1rem;
            background: var(--bg-cream);
            color: var(--primary-green);
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.875rem;
            transition: var(--transition);
        }
        
        .suggestion-link:hover {
            background: var(--accent-gold);
            color: var(--white);
        }
        
        .section-divider {
            margin: 3rem 0 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(79, 111, 82, 0.1);
        }
        
        .section-divider h2 {
            font-family: var(--font-heading);
            font-size: 1.75rem;
            color: var(--primary-green);
        }
        
        /* Easter Egg Styles */
        .konami-easter-egg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(79, 111, 82, 0.95);
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.5s ease;
        }
        
        .konami-easter-egg.active {
            display: flex;
        }
        
        .easter-egg-content {
            text-align: center;
            color: var(--white);
            padding: 2rem;
            max-width: 600px;
        }
        
        .easter-egg-content h2 {
            font-family: var(--font-heading);
            font-size: 3rem;
            color: var(--accent-gold);
            margin-bottom: 1rem;
            animation: bounce 1s infinite;
        }
        
        .easter-egg-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        
        .easter-egg-close {
            background: var(--accent-gold);
            color: var(--white);
            border: none;
            padding: 1rem 2rem;
            border-radius: 30px;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .easter-egg-close:hover {
            transform: scale(1.1);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .leaves-animation {
            position: absolute;
            font-size: 2rem;
            animation: fall 5s linear infinite;
        }
        
        @keyframes fall {
            to { transform: translateY(100vh) rotate(360deg); }
        }
        
        @media (min-width: 768px) {
            .search-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .collection-grid,
            .article-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .collection-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .article-grid {
                grid-template-columns: repeat(3, 1fr);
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
                        <span class="logo-title"><?php bloginfo('name'); ?></span>
                        <span class="logo-subtitle">Rooted in Nature</span>
                    </div>
                </div>
                
                <ul class="nav-menu">
                    <li><a href="<?php echo home_url(); ?>" class="nav-link">Home</a></li>
                    <li><a href="<?php echo site_url('/shop'); ?>" class="nav-link">Shop Medicines</a></li>
                    <li><a href="<?php echo site_url('/wellness'); ?>" class="nav-link">Wellness</a></li>
                    <li><a href="<?php echo site_url('/blog'); ?>" class="nav-link">Blog</a></li>
                    <li><a href="<?php echo site_url('/rewards'); ?>" class="nav-link">Rewards</a></li>
                    <li><a href="<?php echo site_url('/contact'); ?>" class="nav-link">Contact</a></li>
                </ul>

                <div class="nav-actions">
                    <button class="icon-btn search-btn" aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="2"/>
                            <path d="M14 14l4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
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

    <!-- Search Hero -->
    <section class="search-hero">
        <div class="container">
            <div class="search-hero-content">
                <h1>
                    <?php if ($search_query): ?>
                        Search Results for "<?php echo $search_query; ?>"
                    <?php else: ?>
                        Search Vedashi Wellness
                    <?php endif; ?>
                </h1>
                
                <form action="<?php echo site_url('/search'); ?>" method="GET" class="search-box-large">
                    <input 
                        type="text" 
                        name="q" 
                        placeholder="Search for medicines, articles, wellness tips..." 
                        value="<?php echo $search_query; ?>"
                        required
                    >
                    <button type="submit" aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="9" cy="9" r="6" stroke="white" stroke-width="2"/>
                            <path d="M14 14l4 4" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Search Results -->
    <section class="search-results-section">
        <div class="container">
            <?php if ($search_query): ?>
                <div class="results-header">
                    <p class="results-count">
                        Found <strong><?php echo $total_results; ?></strong> result<?php echo $total_results != 1 ? 's' : ''; ?>
                    </p>
                    
                    <div class="filter-tabs">
                        <a href="?q=<?php echo urlencode($search_query); ?>&category=all" class="filter-tab <?php echo $category == 'all' ? 'active' : ''; ?>">All</a>
                        <a href="?q=<?php echo urlencode($search_query); ?>&category=products" class="filter-tab <?php echo $category == 'products' ? 'active' : ''; ?>">Products</a>
                        <a href="?q=<?php echo urlencode($search_query); ?>&category=articles" class="filter-tab <?php echo $category == 'articles' ? 'active' : ''; ?>">Articles</a>
                    </div>
                </div>

                <?php if ($total_results > 0): ?>
                    <!-- Products Section -->
                    <?php if (count($products) > 0 && ($category == 'all' || $category == 'products')): ?>
                        <div class="section-divider">
                            <h2>Products (<?php echo count($products); ?>)</h2>
                        </div>
                        
                        <div class="collection-grid">
                            <?php foreach ($products as $product): ?>
                                <div class="product-card">
                                    <div class="product-image-wrapper">
                                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image" loading="lazy">
                                        <div class="product-badge">Bestseller</div>
                                    </div>
                                    <div class="product-content">
                                        <span class="product-category"><?php echo $product['category']; ?></span>
                                        <h3 class="product-name"><?php echo $product['name']; ?></h3>
                                        <div class="product-rating">
                                            <div class="stars">★★★★★</div>
                                            <span class="rating-count">(<?php echo $product['reviews']; ?> reviews)</span>
                                        </div>
                                        <div class="product-footer">
                                            <div class="product-price">
                                                <span class="current-price">₹<?php echo $product['price']; ?></span>
                                                <?php if ($product['original_price']): ?>
                                                    <span class="original-price">₹<?php echo $product['original_price']; ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <button class="btn-add-cart">Add to Cart</button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Articles Section -->
                    <?php if (count($articles) > 0 && ($category == 'all' || $category == 'articles')): ?>
                        <div class="section-divider">
                            <h2>Articles & Wellness Tips (<?php echo count($articles); ?>)</h2>
                        </div>
                        
                        <div class="article-grid">
                            <?php foreach ($articles as $article): ?>
                                <div class="article-card">
                                    <img src="<?php echo $article['image']; ?>" alt="<?php echo $article['title']; ?>" loading="lazy">
                                    <div class="article-content">
                                        <span class="tag"><?php echo $article['category']; ?></span>
                                        <h3><?php echo $article['title']; ?></h3>
                                        <p>Discover the ancient wisdom of Ayurveda in modern wellness practices.</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <!-- No Results -->
                    <div class="no-results">
                        <div class="no-results-icon">🔍</div>
                        <h3>No Results Found</h3>
                        <p>We couldn't find any results for "<?php echo $search_query; ?>"</p>
                        
                        <div class="suggestions">
                            <h4>Try searching for:</h4>
                            <div class="suggestion-links">
                                <a href="?q=ashwagandha" class="suggestion-link">Ashwagandha</a>
                                <a href="?q=immunity" class="suggestion-link">Immunity</a>
                                <a href="?q=stress" class="suggestion-link">Stress Relief</a>
                                <a href="?q=digestion" class="suggestion-link">Digestion</a>
                                <a href="?q=sleep" class="suggestion-link">Better Sleep</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <!-- Popular Searches -->
                <div class="no-results">
                    <div class="no-results-icon">🌿</div>
                    <h3>What are you looking for?</h3>
                    <p>Search our collection of Ayurvedic medicines and wellness resources</p>
                    
                    <div class="suggestions">
                        <h4>Popular Searches:</h4>
                        <div class="suggestion-links">
                            <a href="?q=triphala" class="suggestion-link">Triphala</a>
                            <a href="?q=ashwagandha" class="suggestion-link">Ashwagandha</a>
                            <a href="?q=turmeric" class="suggestion-link">Turmeric</a>
                            <a href="?q=immunity" class="suggestion-link">Immunity</a>
                            <a href="?q=stress" class="suggestion-link">Stress Relief</a>
                            <a href="?q=digestion" class="suggestion-link">Digestion</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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
                    <p class="footer-desc">Ancient Ayurvedic wisdom meets modern wellness.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link">Facebook</a>
                        <a href="#" class="social-link">Instagram</a>
                        <a href="#" class="social-link">Twitter</a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Shop</h3>
                    <ul class="footer-links">
                        <li><a href="#">All Products</a></li>
                        <li><a href="#">Bestsellers</a></li>
                        <li><a href="#">New Arrivals</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Learn</h3>
                    <ul class="footer-links">
                        <li><a href="#">Wellness Blog</a></li>
                        <li><a href="#">Dosha Quiz</a></li>
                        <li><a href="#">Recipes</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title">Support</h3>
                    <ul class="footer-links">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Track Order</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 Vedashi Wellness. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Easter Egg: Konami Code -->
    <div class="konami-easter-egg" id="konamiEasterEgg">
        <div class="easter-egg-content">
            <h2>🌿 You Found The Secret! 🌿</h2>
            <p>The ancient Vedashi masters smile upon you!</p>
            <p>May your code be as balanced as your doshas.</p>
            <button class="easter-egg-close" onclick="closeEasterEgg()">Namaste 🙏</button>
        </div>
    </div>
   <script>
        // Search suggestion data
        const searchData = [
            { name: 'Triphala Supreme', category: 'Digestive Wellness', price: 549, icon: '🌿' },
            { name: 'Ashwagandha Gold', category: 'Stress Relief', price: 899, icon: '🍃' },
            { name: 'Turmeric Elixir', category: 'Immunity Boost', price: 649, icon: '✨' },
            { name: 'Brahmi Memory Tea', category: 'Mind & Spirit', price: 449, icon: '🧘' },
            { name: 'Immunity Booster', category: 'Immunity', price: 799, icon: '🛡️' },
            { name: 'Stress Relief Tea', category: 'Stress Relief', price: 599, icon: '☕' },
            { name: 'Digestion Support', category: 'Digestive Health', price: 499, icon: '💚' },
            { name: 'Sleep Well Capsules', category: 'Sleep & Relaxation', price: 699, icon: '🌙' }
        ];
        
        // Get elements
        const searchInput = document.getElementById('searchInput');
        const suggestionsBox = document.getElementById('searchSuggestions');
        
        // Search autocomplete functionality
        if (searchInput && suggestionsBox) {
            searchInput.addEventListener('input', function(e) {
                const query = e.target.value.toLowerCase().trim();
                
                if (query.length < 2) {
                    suggestionsBox.classList.remove('show');
                    return;
                }
                
                // Filter matching products
                const matches = searchData.filter(item => 
                    item.name.toLowerCase().includes(query) || 
                    item.category.toLowerCase().includes(query)
                );
                
                if (matches.length > 0) {
                    displaySuggestions(matches);
                    suggestionsBox.classList.add('show');
                } else {
                    suggestionsBox.classList.remove('show');
                }
            });
            
            // Close suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                    suggestionsBox.classList.remove('show');
                }
            });
        }
        
        function displaySuggestions(matches) {
            const html = matches.slice(0, 5).map(item => `
                <div class="suggestion-item" onclick="selectSuggestion('${item.name}')">
                    <div class="suggestion-icon">${item.icon}</div>
                    <div class="suggestion-content">
                        <div class="suggestion-name">${item.name}</div>
                        <div class="suggestion-category">${item.category}</div>
                    </div>
                    <div class="suggestion-price">₹${item.price}</div>
                </div>
            `).join('');
            
            suggestionsBox.innerHTML = html;
        }
        
        function selectSuggestion(name) {
            searchInput.value = name;
            suggestionsBox.classList.remove('show');
            searchInput.form.submit();
        }
        
        // Easter Egg: Konami Code (↑↑↓↓←→←→BA)
        let konamiCode = [];
        const konamiSequence = ['arrowup', 'arrowup', 'arrowdown', 'arrowdown', 'arrowleft', 'arrowright', 'arrowleft', 'arrowright', 'b', 'a'];
        
        document.addEventListener('keydown', function(e) {
            konamiCode.push(e.key.toLowerCase());
            konamiCode = konamiCode.slice(-10);
            
            // Check if the last 10 keys match the sequence
            if (konamiCode.join('') === konamiSequence.join('')) {
                activateEasterEgg();
            }
        });
        
        // Also trigger on searching for "konami"
        const searchQuery = '<?php echo strtolower($search_query); ?>';
        if (searchQuery === 'konami') {
            setTimeout(activateEasterEgg, 500);
        }
        
        function activateEasterEgg() {
            const easterEgg = document.getElementById('konamiEasterEgg');
            if (!easterEgg) return;
            
            easterEgg.classList.add('active');
            
            // Create falling leaves
            for (let i = 0; i < 20; i++) {
                setTimeout(() => {
                    const leaf = document.createElement('div');
                    leaf.className = 'leaves-animation';
                    leaf.innerHTML = '🍃';
                    leaf.style.left = Math.random() * 100 + '%';
                    leaf.style.animationDuration = (Math.random() * 3 + 3) + 's';
                    leaf.style.opacity = Math.random();
                    easterEgg.appendChild(leaf);
                    
                    setTimeout(() => {
                        if (leaf.parentNode) {
                            leaf.remove();
                        }
                    }, 5000);
                }, i * 200);
            }
        }
        
        function closeEasterEgg() {
            const easterEgg = document.getElementById('konamiEasterEgg');
            if (easterEgg) {
                easterEgg.classList.remove('active');
                // Clean up any remaining leaves
                const leaves = easterEgg.querySelectorAll('.leaves-animation');
                leaves.forEach(leaf => leaf.remove());
            }
        }
        
        // Add search functionality to navbar search button
        const searchBtn = document.querySelector('.search-btn');
        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                const searchInput = prompt('Search Vedashi Wellness:');
                if (searchInput && searchInput.trim() !== '') {
                    window.location.href = '<?php echo site_url('/search'); ?>?q=' + encodeURIComponent(searchInput);
                }
            });
        }
    </script>
</body>
</html>