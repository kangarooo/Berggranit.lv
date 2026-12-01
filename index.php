<?php
/**
 * Blog index fallback.
 *
 * @package Berggranit
 */

get_header();
?>
<main id="main" class="site-main archive-main">
	<header class="archive-header archive-header--short">
		<div class="container">
			<p class="eyebrow"><?php esc_html_e( 'Žurnāls', 'berggranit' ); ?></p>
			<h1 class="archive-title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Raksti', 'berggranit' );
				}
				?>
			</h1>
		</div>
	</header>

	<div class="archive-body">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="post-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article <?php post_class( 'post-card' ); ?>>
							<a class="post-card__link" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<figure class="post-card__media"><?php the_post_thumbnail( 'berggranit-card' ); ?></figure>
								<?php endif; ?>
								<p class="post-card__date"><?php echo esc_html( get_the_date() ); ?></p>
								<h2 class="post-card__title"><?php the_title(); ?></h2>
								<p class="post-card__excerpt"><?php echo esc_html( berggranit_excerpt( 20 ) ); ?></p>
							</a>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?>
			<?php else : ?>
				<div class="empty-state">
					<p class="empty-state__title"><?php esc_html_e( 'Rakstu vēl nav.', 'berggranit' ); ?></p>
					<a class="button button--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Uz sākumu', 'berggranit' ); ?></span></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
