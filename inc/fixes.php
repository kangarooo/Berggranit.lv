<?php
/**
 * Fix attachment page conflicts with taxonomy terms.
 * WordPress can redirect taxonomy terms to attachment pages when slugs match.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Disable attachment pages entirely - redirect to parent post or home.
 */
function berggranit_disable_attachment_pages() {
	if ( is_attachment() ) {
		$parent = wp_get_post_parent_id( get_the_ID() );
		if ( $parent ) {
			wp_redirect( get_permalink( $parent ), 301 );
		} else {
			wp_redirect( home_url( '/' ), 301 );
		}
		exit;
	}
}
add_action( 'template_redirect', 'berggranit_disable_attachment_pages', 1 );

/**
 * Prevent canonical redirect from matching attachment URLs on taxonomy pages.
 */
function berggranit_fix_canonical_redirect( $redirect_url ) {
	if ( is_tax() || is_post_type_archive() ) {
		return false;
	}
	return $redirect_url;
}
add_filter( 'redirect_canonical', 'berggranit_fix_canonical_redirect', 10 );