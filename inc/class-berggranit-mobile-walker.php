<?php
/**
 * Mobile menu walker (no duplicate DOM ids).
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the same menu without ids, with expanded sub-menus.
 */
class Berggranit_Mobile_Walker extends Walker_Nav_Menu {

	/**
	 * Sub-menu start.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="mobile-nav__sub">';
	}

	/**
	 * Sub-menu end.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Item start.
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Args.
	 * @param int      $current_object_id Current object ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$classes   = empty( $data_object->classes ) ? array() : (array) $data_object->classes;
		$classes[] = 'menu-item';
		$classes[] = 'menu-item--depth-' . absint( $depth );

		$is_current = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-parent', $classes, true );

		$output .= '<li class="' . esc_attr( implode( ' ', array_filter( $classes ) ) ) . '">';
		$output .= '<a href="' . esc_url( $data_object->url ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>';
		$output .= esc_html( $data_object->title );
		$output .= '</a>';
	}

	/**
	 * Item end.
	 *
	 * @param string   $output      Output.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Depth.
	 * @param stdClass $args        Args.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
