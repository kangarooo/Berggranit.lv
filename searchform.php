<?php
/**
 * Search form.
 *
 * @package Berggranit
 */

$id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Meklēt', 'berggranit' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $id ); ?>" class="search-form__field" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" placeholder="<?php esc_attr_e( 'Meklēt vietnē…', 'berggranit' ); ?>">
	<button class="search-form__submit" type="submit" aria-label="<?php esc_attr_e( 'Meklēt', 'berggranit' ); ?>">
		<?php berggranit_the_icon( 'arrow' ); ?>
	</button>
</form>
