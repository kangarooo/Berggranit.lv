<?php
/**
 * Meta tags and structured data.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Description for the current view.
 *
 * @return string
 */
function berggranit_meta_description() {
	if ( is_front_page() ) {
		return berggranit_opt( 'seo_description' );
	}

	if ( is_singular() ) {
		$excerpt = get_the_excerpt();

		if ( $excerpt ) {
			return wp_trim_words( wp_strip_all_tags( $excerpt ), 32, '…' );
		}
	}

	if ( is_tax() || is_category() || is_tag() ) {
		$description = term_description();

		if ( $description ) {
			return wp_trim_words( wp_strip_all_tags( $description ), 32, '…' );
		}
	}

	return get_bloginfo( 'description', 'display' );
}

/**
 * Share image URL.
 *
 * @return string
 */
function berggranit_share_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$url = get_the_post_thumbnail_url( get_the_ID(), 'berggranit-wide' );

		if ( $url ) {
			return $url;
		}
	}

	$hero_id = (int) get_theme_mod( 'hero_image', 0 );

	if ( $hero_id ) {
		$url = wp_get_attachment_image_url( $hero_id, 'berggranit-wide' );

		if ( $url ) {
			return $url;
		}
	}

	return berggranit_asset( 'hero-boulder.jpg' );
}

/**
 * Print meta tags in the head.
 */
function berggranit_meta_tags() {
	$description = berggranit_meta_description();
	$title       = wp_get_document_title();
	$url         = is_front_page() ? home_url( '/' ) : get_permalink();
	$image       = berggranit_share_image();

	echo '<meta name="theme-color" content="#141310">' . "\n";

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	printf( '<meta property="og:type" content="%s">' . "\n", is_singular() ? 'article' : 'website' );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( str_replace( '-', '_', get_locale() ) ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'berggranit_meta_tags', 2 );

/**
 * LocalBusiness structured data on the front page.
 */
function berggranit_structured_data() {
	if ( ! is_front_page() ) {
		return;
	}

	$contacts = berggranit_contact_details();

	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'LocalBusiness',
		'name'        => 'V. Berga akmeņkaļa meistardarbnīca BERGGRANIT',
		'description' => berggranit_opt( 'seo_description' ),
		'url'         => home_url( '/' ),
		'image'       => berggranit_share_image(),
		'foundingDate'=> '1975',
		'areaServed'  => $contacts['place'],
		'email'       => $contacts['email'],
		'telephone'   => $contacts['phone_1'],
		'knowsAbout'  => array( 'Granīta pieminekļi', 'Kapu apmales', 'Akmens apstrāde', 'Pieminekļi' ),
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
	);
}
add_action( 'wp_head', 'berggranit_structured_data', 5 );
