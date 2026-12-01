<?php
/**
 * Customizer settings.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all theme options.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function berggranit_customize_register( $wp_customize ) {
	$defaults = berggranit_defaults();

	$wp_customize->add_panel( 'berggranit_panel', array(
		'title'       => __( 'Berggranit iestatījumi', 'berggranit' ),
		'description' => __( 'Sākumlapas teksts, attēli un kontaktinformācija.', 'berggranit' ),
		'priority'    => 20,
	) );

	/* ---------------------------------- Hero --------------------------------- */
	$wp_customize->add_section( 'berggranit_hero', array(
		'title' => __( 'Sākuma ekrāns', 'berggranit' ),
		'panel' => 'berggranit_panel',
	) );

	$hero_text = array(
		'hero_eyebrow'    => __( 'Virsraksts virs nosaukuma', 'berggranit' ),
		'hero_title_1'    => __( 'Virsraksta pirmā rinda', 'berggranit' ),
		'hero_title_2'    => __( 'Virsraksta otrā rinda (slīpraksts)', 'berggranit' ),
		'hero_lede'       => __( 'Ievadteksts', 'berggranit' ),
		'hero_cta_label'  => __( 'Pirmās pogas teksts', 'berggranit' ),
		'hero_cta_url'    => __( 'Pirmās pogas saite', 'berggranit' ),
		'hero_cta2_label' => __( 'Otrās pogas teksts', 'berggranit' ),
		'hero_cta2_url'   => __( 'Otrās pogas saite', 'berggranit' ),
	);

	foreach ( $hero_text as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $defaults[ $key ],
			'sanitize_callback' => in_array( $key, array( 'hero_cta_url', 'hero_cta2_url' ), true ) ? 'esc_url_raw' : 'sanitize_text_field',
		) );

		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'berggranit_hero',
			'type'    => in_array( $key, array( 'hero_lede' ), true ) ? 'textarea' : 'text',
		) );
	}

	$wp_customize->add_setting( 'hero_image', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'hero_image', array(
		'label'       => __( 'Sākuma attēls', 'berggranit' ),
		'description' => __( 'Ieteicams horizontāls attēls vismaz 1600 px platumā.', 'berggranit' ),
		'section'     => 'berggranit_hero',
		'mime_type'   => 'image',
	) ) );

	/* --------------------------------- Intro -------------------------------- */
	$wp_customize->add_section( 'berggranit_intro', array(
		'title' => __( 'Darbnīcas ievads', 'berggranit' ),
		'panel' => 'berggranit_panel',
	) );

	$intro_text = array(
		'intro_heading'    => __( 'Virsraksts', 'berggranit' ),
		'intro_text'       => __( 'Pirmā rindkopa', 'berggranit' ),
		'intro_text_2'     => __( 'Otrā rindkopa', 'berggranit' ),
		'intro_link_label' => __( 'Saites teksts', 'berggranit' ),
	);

	foreach ( $intro_text as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $defaults[ $key ],
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'berggranit_intro',
			'type'    => 'textarea',
		) );
	}

	foreach ( array( 'intro_image_1' => __( 'Lielais attēls', 'berggranit' ), 'intro_image_2' => __( 'Mazais attēls', 'berggranit' ) ) as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $key, array(
			'label'     => $label,
			'section'   => 'berggranit_intro',
			'mime_type' => 'image',
		) ) );
	}

	/* --------------------------------- Quote -------------------------------- */
	$wp_customize->add_section( 'berggranit_quote', array(
		'title' => __( 'Citāts', 'berggranit' ),
		'panel' => 'berggranit_panel',
	) );

	$wp_customize->add_setting( 'quote_text', array(
		'default'           => $defaults['quote_text'],
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'quote_text', array(
		'label'   => __( 'Citāts', 'berggranit' ),
		'section' => 'berggranit_quote',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'quote_author', array(
		'default'           => $defaults['quote_author'],
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'quote_author', array(
		'label'   => __( 'Paraksts', 'berggranit' ),
		'section' => 'berggranit_quote',
	) );

	/* -------------------------------- Contact ------------------------------- */
	$wp_customize->add_section( 'berggranit_contact', array(
		'title' => __( 'Kontakti', 'berggranit' ),
		'panel' => 'berggranit_panel',
	) );

	$contact_fields = array(
		'contact_heading' => array( 'label' => __( 'Virsraksts', 'berggranit' ), 'type' => 'text' ),
		'contact_text'    => array( 'label' => __( 'Ievadteksts', 'berggranit' ), 'type' => 'textarea' ),
		'contact_phone_1' => array( 'label' => __( 'Tālrunis 1', 'berggranit' ), 'type' => 'text' ),
		'contact_phone_2' => array( 'label' => __( 'Tālrunis 2', 'berggranit' ), 'type' => 'text' ),
		'contact_email'   => array( 'label' => __( 'E-pasts', 'berggranit' ), 'type' => 'email' ),
		'contact_place'   => array( 'label' => __( 'Vieta', 'berggranit' ), 'type' => 'text' ),
		'contact_note'    => array( 'label' => __( 'Piezīme zem formas', 'berggranit' ), 'type' => 'textarea' ),
	);

	foreach ( $contact_fields as $key => $field ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $defaults[ $key ],
			'sanitize_callback' => 'email' === $field['type'] ? 'sanitize_email' : 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $field['label'],
			'section' => 'berggranit_contact',
			'type'    => $field['type'],
		) );
	}

	/* --------------------------------- Footer ------------------------------- */
	$wp_customize->add_section( 'berggranit_footer', array(
		'title' => __( 'Kājene un SEO', 'berggranit' ),
		'panel' => 'berggranit_panel',
	) );

	$wp_customize->add_setting( 'footer_note', array(
		'default'           => $defaults['footer_note'],
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'footer_note', array(
		'label'   => __( 'Autortiesību teksts', 'berggranit' ),
		'section' => 'berggranit_footer',
	) );

	$wp_customize->add_setting( 'seo_description', array(
		'default'           => $defaults['seo_description'],
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'seo_description', array(
		'label'   => __( 'Sākumlapas apraksts meklētājiem', 'berggranit' ),
		'section' => 'berggranit_footer',
		'type'    => 'textarea',
	) );
}
add_action( 'customize_register', 'berggranit_customize_register' );
