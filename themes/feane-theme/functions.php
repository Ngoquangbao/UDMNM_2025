<?php
/**
 * Feane Theme Functions
 */

// Yêu cầu file tùy chỉnh Customizer và Custom Post Types
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/custom-post-types.php';

// Yêu cầu Navwalker (phải có file này trong inc/)
require_once get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';

/**
 * Thiết lập theme
 */
if ( ! function_exists( 'feane_theme_setup' ) ) :
    function feane_theme_setup() {
        add_theme_support( 'title-tag' );
        add_theme_support( 'custom-logo', array(
            'height'      => 50,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        ) );
        add_theme_support( 'post-thumbnails' );

        register_nav_menus( array(
            'primary-menu' => esc_html__( 'Primary Menu', 'feane-theme' ),
        ) );

        add_theme_support( 'woocommerce' );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );
        add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
        add_theme_support( 'elementor-child-theme-support' );
    }
endif;
add_action( 'after_setup_theme', 'feane_theme_setup' );

/**
 * Enqueue Styles và Scripts
 */
function feane_theme_scripts() {
    // Styles
    wp_enqueue_style( 'feane-bootstrap', get_template_directory_uri() . '/css/bootstrap.css', array(), '4.3.1' );
    wp_enqueue_style( 'feane-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css', array(), '4.7.0' );
    wp_enqueue_style( 'feane-owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css', array(), '2.3.4' );
    wp_enqueue_style( 'feane-nice-select', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css', array(), '1.1.0' );
    wp_enqueue_style( 'feane-main-style', get_template_directory_uri() . '/css/style.css', array(), '1.0' );
    wp_enqueue_style( 'feane-responsive', get_template_directory_uri() . '/css/responsive.css', array(), '1.0' );

    // Scripts
    wp_enqueue_script( 'feane-jquery', get_template_directory_uri() . '/js/jquery-3.4.1.min.js', array(), '3.4.1', true );
    wp_enqueue_script( 'feane-popper', 'https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js', array('feane-jquery'), '1.16.0', true );
    wp_enqueue_script( 'feane-bootstrap-js', get_template_directory_uri() . '/js/bootstrap.js', array('feane-jquery', 'feane-popper'), '4.3.1', true );
    wp_enqueue_script( 'feane-owl-carousel-js', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', array('feane-jquery'), '2.3.4', true );
    wp_enqueue_script( 'feane-isotope', 'https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js', array('feane-jquery'), '3.0.4', true );
    wp_enqueue_script( 'feane-nice-select', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js', array('feane-jquery'), '1.1.0', true );
        // Ensure libraries (isotope, owl, nice-select) are loaded before custom
        wp_enqueue_script( 'feane-custom', get_template_directory_uri() . '/js/custom.js', array('feane-jquery', 'feane-bootstrap-js', 'feane-owl-carousel-js', 'feane-isotope', 'feane-nice-select'), '1.0', true );

        // Google Map (chú ý thay YOUR_API_KEY) - keep this here but if your key
        // is invalid Google Maps will show an error in console. Replace with a
        // valid API key and enable billing / Maps JavaScript API in Google Cloud.
        wp_enqueue_script(
            'feane-google-map',
            'https://maps.googleapis.com/maps/api/js?key=AIzaSyCIGlwOyvDxf7cP8sAhOdeGrqsq5xXz3cs&callback=myMap',
            array(),
            null,
            true
        );
}
add_action( 'wp_enqueue_scripts', 'feane_theme_scripts' );

/**
 * Wrapper cho WooCommerce
 */
function feane_theme_woocommerce_wrapper_start() {
    echo '<div class="container">';
}
add_action( 'woocommerce_before_main_content', 'feane_theme_woocommerce_wrapper_start', 10 );

function feane_theme_woocommerce_wrapper_end() {
    echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'feane_theme_woocommerce_wrapper_end', 10 );
