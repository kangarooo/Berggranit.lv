<?php
/**
 * Works post type and taxonomy.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "Darbi" post type.
 */
function berggranit_register_work_post_type() {
	$labels = array(
		'name'               => __( 'Darbi', 'berggranit' ),
		'singular_name'      => __( 'Darbs', 'berggranit' ),
		'menu_name'          => __( 'Darbi', 'berggranit' ),
		'add_new'            => __( 'Pievienot darbu', 'berggranit' ),
		'add_new_item'       => __( 'Pievienot jaunu darbu', 'berggranit' ),
		'edit_item'          => __( 'Labot darbu', 'berggranit' ),
		'new_item'           => __( 'Jauns darbs', 'berggranit' ),
		'view_item'          => __( 'Skatīt darbu', 'berggranit' ),
		'search_items'       => __( 'Meklēt darbus', 'berggranit' ),
		'not_found'          => __( 'Darbi nav atrasti', 'berggranit' ),
		'not_found_in_trash' => __( 'Miskastē nav darbu', 'berggranit' ),
		'all_items'          => __( 'Visi darbi', 'berggranit' ),
	);

	register_post_type( 'darbs', array(
		'labels'             => $labels,
		'public'             => true,
		'has_archive'        => 'darbi',
		'rewrite'            => array(
			'slug'       => 'darbi',
			'with_front' => false,
		),
		'menu_icon'          => 'dashicons-format-gallery',
		'menu_position'      => 20,
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'show_in_rest'       => true,
		'taxonomies'         => array( 'darbu-kategorija' ),
		'capability_type'    => 'post',
		'map_meta_cap'       => true,
	) );
}
add_action( 'init', 'berggranit_register_work_post_type' );

/**
 * Register the work taxonomy.
 */
function berggranit_register_work_taxonomy() {
	$labels = array(
		'name'              => __( 'Darbu kategorijas', 'berggranit' ),
		'singular_name'     => __( 'Darbu kategorija', 'berggranit' ),
		'search_items'      => __( 'Meklēt kategorijas', 'berggranit' ),
		'all_items'         => __( 'Visas kategorijas', 'berggranit' ),
		'parent_item'       => __( 'Vecākkategorija', 'berggranit' ),
		'parent_item_colon' => __( 'Vecākkategorija:', 'berggranit' ),
		'edit_item'         => __( 'Labot kategoriju', 'berggranit' ),
		'update_item'       => __( 'Atjaunināt kategoriju', 'berggranit' ),
		'add_new_item'      => __( 'Pievienot kategoriju', 'berggranit' ),
		'new_item_name'     => __( 'Jaunas kategorijas nosaukums', 'berggranit' ),
		'menu_name'         => __( 'Kategorijas', 'berggranit' ),
	);

	register_taxonomy( 'darbu-kategorija', array( 'darbs' ), array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array(
			'slug'         => 'darbi/kategorija',
			'with_front'   => false,
			'hierarchical' => true,
		),
	) );
}
add_action( 'init', 'berggranit_register_work_taxonomy' );

/**
 * Insert the eight workshop categories once.
 */
function berggranit_seed_default_terms() {
	foreach ( berggranit_default_terms() as $slug => $term ) {
		if ( term_exists( $slug, 'darbu-kategorija' ) ) {
			continue;
		}

		wp_insert_term( $term['name'], 'darbu-kategorija', array(
			'slug'        => $slug,
			'description' => $term['description'],
		) );
	}
}
add_action( 'init', 'berggranit_seed_default_terms', 20 );

/**
 * Work details meta box.
 */
function berggranit_add_meta_box() {
	add_meta_box(
		'berggranit-work-details',
		__( 'Darba detaļas', 'berggranit' ),
		'berggranit_render_meta_box',
		'darbs',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'berggranit_add_meta_box' );

/**
 * Meta box fields.
 *
 * @param WP_Post $post Current post.
 */
function berggranit_render_meta_box( $post ) {
	wp_nonce_field( 'berggranit_save_meta', 'berggranit_meta_nonce' );

	$fields = array(
		'_berggranit_material'   => array( 'label' => __( 'Materiāls', 'berggranit' ), 'placeholder' => 'Granīts' ),
		'_berggranit_dimensions' => array( 'label' => __( 'Izmēri', 'berggranit' ), 'placeholder' => '120 × 80 cm' ),
		'_berggranit_year'       => array( 'label' => __( 'Gads', 'berggranit' ), 'placeholder' => '2025' ),
		'_berggranit_location'   => array( 'label' => __( 'Vieta', 'berggranit' ), 'placeholder' => 'Rīga' ),
	);

	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		printf(
			'<p><label for="%1$s" style="display:block;margin-bottom:4px;font-weight:600">%2$s</label><input type="text" id="%1$s" name="%1$s" value="%3$s" placeholder="%4$s" class="widefat"></p>',
			esc_attr( $key ),
			esc_html( $field['label'] ),
			esc_attr( $value ),
			esc_attr( $field['placeholder'] )
		);
	}
}

/**
 * Save work meta.
 *
 * @param int $post_id Post ID.
 */
function berggranit_save_meta( $post_id ) {
	if ( ! isset( $_POST['berggranit_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['berggranit_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'berggranit_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'_berggranit_material',
		'_berggranit_dimensions',
		'_berggranit_year',
		'_berggranit_location',
	);

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}
add_action( 'save_post_darbs', 'berggranit_save_meta' );

/**
 * Thumbnail column in the works list.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function berggranit_work_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['berggranit_thumb'] = __( 'Attēls', 'berggranit' );
		}
		$new[ $key ] = $label;
	}

	return $new;
}
add_filter( 'manage_darbs_posts_columns', 'berggranit_work_columns' );

/**
 * Render the thumbnail column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function berggranit_work_column_content( $column, $post_id ) {
	if ( 'berggranit_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 64, 64 ), array( 'style' => 'width:56px;height:56px;object-fit:cover;display:block' ) );
		} else {
			echo '<span style="color:#8c8f94">—</span>';
		}
	}
}
add_action( 'manage_darbs_posts_custom_column', 'berggranit_work_column_content', 10, 2 );
