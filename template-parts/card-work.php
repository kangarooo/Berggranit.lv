<?php
/**
 * Work card.
 *
 * @package Berggranit
 */

$terms    = get_the_terms( get_the_ID(), 'darbu-kategorija' );
$category = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '';
$year     = get_post_meta( get_the_ID(), '_berggranit_year', true );
$image    = berggranit_work_image_url();
?>
<article <?php post_class( 'work-card' ); ?>>
	<a class="work-card__link" href="<?php the_permalink(); ?>">
		<figure class="work-card__media">
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( berggranit_work_image_alt() ); ?>" loading="lazy" decoding="async" width="1200" height="900">
			<span class="work-card__arrow" aria-hidden="true"><?php berggranit_the_icon( 'arrow' ); ?></span>
		</figure>
		<div class="work-card__body">
			<h2 class="work-card__title"><?php the_title(); ?></h2>
			<p class="work-card__meta">
				<?php if ( $category ) : ?><span><?php echo esc_html( $category ); ?></span><?php endif; ?>
				<?php if ( $year ) : ?><span><?php echo esc_html( $year ); ?></span><?php endif; ?>
			</p>
		</div>
	</a>
</article>
