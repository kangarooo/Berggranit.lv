<?php
/**
 * Category filter chips.
 *
 * @package Berggranit
 */

$terms    = berggranit_get_terms();
$current  = is_tax( 'darbu-kategorija' ) ? get_queried_object_id() : 0;
$archive  = get_post_type_archive_link( 'darbs' );
?>
<nav class="category-filter" aria-label="<?php esc_attr_e( 'Darbu kategorijas', 'berggranit' ); ?>">
	<a class="category-filter__link <?php echo ! $current ? 'is-active' : ''; ?>" href="<?php echo esc_url( $archive ); ?>" <?php echo ! $current ? 'aria-current="page"' : ''; ?>>
		<?php esc_html_e( 'Visi', 'berggranit' ); ?>
	</a>
	<?php foreach ( $terms as $term ) : ?>
		<a class="category-filter__link <?php echo (int) $current === (int) $term->term_id ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>" <?php echo (int) $current === (int) $term->term_id ? 'aria-current="page"' : ''; ?>>
			<?php echo esc_html( $term->name ); ?>
		</a>
	<?php endforeach; ?>
</nav>
