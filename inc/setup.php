<?php
/**
 * Theme setup.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports, menus and image sizes.
 */
function berggranit_setup() {
	load_theme_textdomain( 'berggranit', BERGGRANIT_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( array(
		'primary' => __( 'Galvenā izvēlne', 'berggranit' ),
		'footer'  => __( 'Kājene', 'berggranit' ),
	) );

	add_image_size( 'berggranit-card', 1000, 1000, true );
	add_image_size( 'berggranit-wide', 1800, 1100, true );
	add_image_size( 'berggranit-portrait', 900, 1200, true );

	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'after_setup_theme', 'berggranit_setup' );

/**
 * Content width for embeds and wide blocks.
 */
function berggranit_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'berggranit_content_width', 760 );
}
add_action( 'after_setup_theme', 'berggranit_content_width', 0 );

/**
 * Body classes that drive layout and motion.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function berggranit_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'has-hero';
	}

	if ( is_singular() && has_post_thumbnail() ) {
		$classes[] = 'has-featured-image';
	}

	return $classes;
}
add_filter( 'body_class', 'berggranit_body_classes' );

/**
 * A short, readable excerpt.
 *
 * @param int    $length Word count.
 * @param string $more   Ending.
 * @return string
 */
function berggranit_excerpt( $length = 26, $more = '…' ) {
	$text = get_the_excerpt();

	if ( '' === $text ) {
		$text = wp_strip_all_tags( get_the_content() );
	}

	return wp_trim_words( $text, $length, $more );
}

/**
 * Flush rewrites once when the theme is activated, then seed default categories.
 */
function berggranit_after_switch_theme() {
	berggranit_register_work_post_type();
	berggranit_register_work_taxonomy();
	berggranit_seed_default_terms();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'berggranit_after_switch_theme' );
