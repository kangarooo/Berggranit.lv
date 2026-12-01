<?php
/**
 * Styles and scripts.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Asset version for cache busting.
 *
 * @param string $relative Path inside the theme.
 * @return string
 */
function berggranit_asset_version( $relative ) {
	$file = BERGGRANIT_DIR . '/' . ltrim( $relative, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : BERGGRANIT_VERSION;
}

/**
 * Front-end assets.
 */
function berggranit_enqueue_assets() {
	wp_enqueue_style(
		'berggranit-fonts',
		BERGGRANIT_URI . '/assets/css/fonts.css',
		array(),
		berggranit_asset_version( 'assets/css/fonts.css' )
	);

	wp_enqueue_style(
		'berggranit',
		BERGGRANIT_URI . '/assets/css/theme.css',
		array( 'berggranit-fonts' ),
		berggranit_asset_version( 'assets/css/theme.css' )
	);

	wp_enqueue_script(
		'berggranit',
		BERGGRANIT_URI . '/assets/js/theme.js',
		array(),
		berggranit_asset_version( 'assets/js/theme.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	wp_localize_script( 'berggranit', 'berggranitData', array(
		'home'    => home_url( '/' ),
		'close'   => __( 'Aizvērt', 'berggranit' ),
		'prev'    => __( 'Iepriekšējais', 'berggranit' ),
		'next'    => __( 'Nākamais', 'berggranit' ),
		'of'      => __( 'no', 'berggranit' ),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'berggranit_enqueue_assets' );

/**
 * Preload the two faces used above the fold.
 */
function berggranit_preload_fonts() {
	$fonts = array(
		'assets/fonts/inter-normal-latin.woff2',
		'assets/fonts/playfair-display-normal-latin.woff2',
		'assets/fonts/playfair-display-italic-latin.woff2',
		'assets/fonts/playfair-display-normal-latin-ext.woff2',
	);

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( BERGGRANIT_URI . '/' . $font )
		);
	}
}
add_action( 'wp_head', 'berggranit_preload_fonts', 1 );

/**
 * Add a pingback header on singular pages.
 */
function berggranit_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'berggranit_pingback_header' );

/**
 * Keep the front end lean: no emoji detector, no oEmbed discovery clutter.
 */
function berggranit_clean_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'berggranit_clean_head' );

/**
 * Admin styles for the demo-content screen.
 *
 * @param string $hook Current admin page.
 */
function berggranit_admin_styles( $hook ) {
	if ( 'appearance_page_berggranit-demo' !== $hook ) {
		return;
	}

	$css = '.bg-demo{max-width:760px}.bg-demo .card{max-width:100%;padding:24px 28px;background:#fff;border:1px solid #dcdcde;margin-top:24px}.bg-demo h2{margin-top:0}.bg-demo ul{list-style:disc;margin-left:20px}.bg-demo .button-primary{margin-top:8px}';
	wp_add_inline_style( 'wp-admin', $css );
}
add_action( 'admin_enqueue_scripts', 'berggranit_admin_styles' );
