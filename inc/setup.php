<?php
/** Theme setup and assets. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function pc_theme_setup() {
	load_theme_textdomain( 'plugin-crafter', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	register_nav_menus( array( 'primary' => __( 'Primary Navigation', 'plugin-crafter' ), 'footer' => __( 'Footer Navigation', 'plugin-crafter' ) ) );
}
add_action( 'after_setup_theme', 'pc_theme_setup' );

function pc_enqueue_assets() {
	$css = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style( 'plugin-crafter', get_stylesheet_uri(), array(), file_exists( $css ) ? filemtime( $css ) : wp_get_theme()->get( 'Version' ) );
	$js = get_template_directory() . '/assets/js/theme.js';
	if ( file_exists( $js ) ) { wp_enqueue_script( 'plugin-crafter', get_template_directory_uri() . '/assets/js/theme.js', array(), filemtime( $js ), true ); }
}
add_action( 'wp_enqueue_scripts', 'pc_enqueue_assets' );

