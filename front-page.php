<?php
/**
 * Front page.
 *
 * @package Berggranit
 */

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/section-intro' );
get_template_part( 'template-parts/section-works' );
get_template_part( 'template-parts/section-process' );
get_template_part( 'template-parts/section-material' );
get_template_part( 'template-parts/section-quote' );
get_template_part( 'template-parts/section-contact' );

get_footer();
