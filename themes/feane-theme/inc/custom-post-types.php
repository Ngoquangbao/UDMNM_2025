<?php
function feane_register_post_types() {
    // Register Food Menu Custom Post Type
    $labels_menu = array(
        'name' => 'Menu Items',
        'singular_name' => 'Menu Item',
        'add_new' => 'Add New Item',
        'add_new_item' => 'Add New Menu Item',
        'edit_item' => 'Edit Menu Item',
        'new_item' => 'New Menu Item',
        'view_item' => 'View Menu Item',
        'search_items' => 'Search Menu Items',
        'not_found' => 'No menu items found',
        'not_found_in_trash' => 'No menu items found in trash',
    );
    $args_menu = array(
        'labels' => $labels_menu,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-food',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest' => true,
        'taxonomies' => array('food_category')
    );
    register_post_type('food_menu', $args_menu);

    // Register Food Category Taxonomy
    $labels_cat = array(
        'name' => 'Food Categories',
        'singular_name' => 'Food Category',
    );
    $args_cat = array(
        'labels' => $labels_cat,
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
    );
    register_taxonomy('food_category', array('food_menu'), $args_cat);

    // Register Testimonials Custom Post Type
    $labels_testimonial = array(
        'name' => 'Testimonials',
        'singular_name' => 'Testimonial',
        'add_new' => 'Add New Testimonial',
    );
    $args_testimonial = array(
        'labels' => $labels_testimonial,
        'public' => true,
        'menu_icon' => 'dashicons-format-chat',
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    );
    register_post_type('testimonial', $args_testimonial);
}
add_action('init', 'feane_register_post_types');