<?php
/**
 * Berggranit theme bootstrap.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BERGGRANIT_VERSION', '1.0.0' );
define( 'BERGGRANIT_DIR', get_template_directory() );
define( 'BERGGRANIT_URI', get_template_directory_uri() );

require_once BERGGRANIT_DIR . '/inc/defaults.php';
require_once BERGGRANIT_DIR . '/inc/setup.php';
require_once BERGGRANIT_DIR . '/inc/enqueue.php';
require_once BERGGRANIT_DIR . '/inc/template-tags.php';
require_once BERGGRANIT_DIR . '/inc/post-types.php';
require_once BERGGRANIT_DIR . '/inc/customizer.php';
require_once BERGGRANIT_DIR . '/inc/contact.php';
require_once BERGGRANIT_DIR . '/inc/seo.php';
require_once BERGGRANIT_DIR . '/inc/demo-content.php';
require_once BERGGRANIT_DIR . '/inc/class-berggranit-mobile-walker.php';
require_once BERGGRANIT_DIR . '/inc/fixes.php';
