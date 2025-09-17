<?php
function feane_theme_customize_register( $wp_customize ) {
    // 1. Header Section
    $wp_customize->add_panel( 'feane_header_panel', array(
        'title' => __( 'Header Options', 'feane-theme' ),
        'priority' => 10,
    ) );
    
    // Header - Logo
    $wp_customize->add_section( 'feane_header_logo_section', array(
        'title' => __( 'Logo Settings', 'feane-theme' ),
        'panel' => 'feane_header_panel',
    ) );
    $wp_customize->add_setting( 'feane_header_logo_text', array(
        'default' => 'Feane',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'feane_header_logo_text', array(
        'label' => __( 'Logo Text', 'feane-theme' ),
        'section' => 'feane_header_logo_section',
        'type' => 'text',
    ) );

    // 2. Footer Section
    $wp_customize->add_panel( 'feane_footer_panel', array(
        'title' => __( 'Footer Options', 'feane-theme' ),
        'priority' => 20,
    ) );
    
    // Footer - Contact Info
    $wp_customize->add_section( 'feane_footer_contact_section', array(
        'title' => __( 'Contact Information', 'feane-theme' ),
        'panel' => 'feane_footer_panel',
    ) );
    $wp_customize->add_setting( 'feane_footer_location', array(
        'default' => 'Location',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'feane_footer_location', array(
        'label' => __( 'Location Text', 'feane-theme' ),
        'section' => 'feane_footer_contact_section',
        'type' => 'text',
    ) );
    $wp_customize->add_setting( 'feane_footer_phone', array(
        'default' => '+01 1234567890',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'feane_footer_phone', array(
        'label' => __( 'Phone Number', 'feane-theme' ),
        'section' => 'feane_footer_contact_section',
        'type' => 'text',
    ) );
    $wp_customize->add_setting( 'feane_footer_email', array(
        'default' => 'demo@gmail.com',
        'sanitize_callback' => 'sanitize_email',
    ) );
    $wp_customize->add_control( 'feane_footer_email', array(
        'label' => __( 'Email Address', 'feane-theme' ),
        'section' => 'feane_footer_contact_section',
        'type' => 'email',
    ) );

    // Footer - Social Links
    $wp_customize->add_section( 'feane_footer_social_section', array(
        'title' => __( 'Social Links', 'feane-theme' ),
        'panel' => 'feane_footer_panel',
    ) );
    $wp_customize->add_setting( 'feane_social_facebook', array(
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'feane_social_facebook', array(
        'label' => 'Facebook URL',
        'section' => 'feane_footer_social_section',
        'type' => 'url',
    ) );

    // Footer - Copyright Text
    $wp_customize->add_section( 'feane_footer_copyright_section', array(
        'title' => __( 'Copyright Text', 'feane-theme' ),
        'panel' => 'feane_footer_panel',
    ) );
    $wp_customize->add_setting( 'feane_footer_copyright_text', array(
        'default' => 'All Rights Reserved By <a href="https://html.design/">Free Html Templates</a>',
        'sanitize_callback' => 'wp_kses_post',
    ) );
    $wp_customize->add_control( 'feane_footer_copyright_text', array(
        'label' => __( 'Copyright Text', 'feane-theme' ),
        'section' => 'feane_footer_copyright_section',
        'type' => 'textarea',
    ) );
}
add_action( 'customize_register', 'feane_theme_customize_register' );