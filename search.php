<?php
/**
 * Search results.
 *
 * @package Berggranit
 */

get_header();
?>
<main id="main" class="site-main archive-main">
	<header class="archive-header archive-header--short">
		<div class="container">
			<p class="eyebrow"><?php esc_html_e( 'Meklēšana', 'berggranit' ); ?></p>
			<h1 class="archive-title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Rezultāti: “%s”', 'berggranit' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<div class="archive-header__foot">
				<p class="archive-count"><?php echo esc_html( number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ) ); ?> <?php esc_html_e( 'rezultāti', 'berggranit' ); ?></p>
				<div class="archive-search"><?php get_search_form(); ?></div>
			</div>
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
								<p class="post-card__date"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p>
								<h2 class="post-card__title"><?php the_title(); ?></h2>
								<p class="post-card__excerpt"><?php echo esc_html( berggranit_excerpt( 20 ) ); ?></p>
							</a>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?>
			<?php else : ?>
				<div class="empty-state">
					<p class="empty-state__title"><?php esc_html_e( 'Nekas neatradās.', 'berggranit' ); ?></p>
					<p><?php esc_html_e( 'Pamēģiniet citu vārdu vai aplūkojiet darbus pēc kategorijas.', 'berggranit' ); ?></p>
					<a class="button button--outline" href="<?php echo esc_url( get_post_type_archive_link( 'darbs' ) ); ?>">
						<span><?php esc_html_e( 'Visi darbi', 'berggranit' ); ?></span>
						<?php berggranit_the_icon( 'arrow' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
