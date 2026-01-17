<?php
/**
 * Vedashi Wellness Theme Functions
 * Rooted in Nature, Guided by Ayurveda
 */

// Add theme support
function vedashi_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
}
add_action( 'after_setup_theme', 'vedashi_theme_setup' );

// Enqueue CSS and JavaScript
function vedashi_enqueue_scripts() {
    // Google Fonts
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap' );
    
    // Main CSS
    wp_enqueue_style( 'vedashi-style', get_stylesheet_uri() );
    
    // JavaScript
    wp_enqueue_script( 'vedashi-script', get_template_directory_uri() . '/js/script.js', array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'vedashi_enqueue_scripts' );

// Register Navigation Menus
function vedashi_register_menus() {
    register_nav_menus( array(
        'main-menu' => __( 'Main Menu', 'vedashi' ),
    ) );
}
add_action( 'init', 'vedashi_register_menus' );

// Remove default WordPress styles
function vedashi_remove_default_styles() {
    wp_dequeue_style( 'wp-block-library' );
}
add_action( 'wp_enqueue_scripts', 'vedashi_remove_default_styles', 100 );
function vedashi_styles() {
    wp_enqueue_style('vedashi-style', get_stylesheet_uri());

    // Blog stylesheet (only load on Blog page)
    if (is_page('blog')) {
        wp_enqueue_style('vedashi-blog-style', get_template_directory_uri() . '/blog.css');

        wp_enqueue_script(
            'vedashi-blog-js',
            get_template_directory_uri() . '/blog.js',
            array(),      // dependencies
            '1.0',
            true          // load in footer
        );

        // Pass PHP value to JS
        wp_localize_script('vedashi-blog-js', 'vedashiData', array(
        'themeUrl' => get_template_directory_uri(),
                'pageUrl'  => get_permalink()
        ));
    }
}


add_action('wp_enqueue_scripts', 'vedashi_styles');
?>