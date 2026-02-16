<?php

function teste_wp_setup() {
    
    add_theme_support( 'title-tag' );

    
    add_theme_support( 'post-thumbnails' );

    
    add_theme_support( 'custom-logo' );

    
    register_nav_menus( array(
        'primary' => __( 'Menu Principal', 'teste-wp-figma' ),
    ) );
}
add_action( 'after_setup_theme', 'teste_wp_setup' );


function teste_wp_scripts() {
    
    wp_enqueue_style( 'teste-wp-style', get_stylesheet_uri() );
    

    wp_enqueue_style( 
        'teste-wp-main', 
        get_template_directory_uri() . '/assets/css/main.css', 
        array('teste-wp-style'), 
        '1.0' 
    );
}
add_action( 'wp_enqueue_scripts', 'teste_wp_scripts' );

add_filter( 'excerpt_length', function($length) {
    return 20;
}, 999 );

if ( ! defined( 'ABSPATH' ) ) {
	exit; 
}
