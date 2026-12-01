<?php
/**
 * Single post.
 *
 * @package Berggranit
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="site-main page-main">
		<article <?php post_class( 'page-article' ); ?>>
			<header class="page-header">
				<div class="container">
					<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Atrašanās vieta', 'berggranit' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Sākums', 'berggranit' ); ?></a>
						<span aria-hidden="true">/</span>
						<span><?php the_title(); ?></span>
					</nav>
					<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="page-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-figure"><?php the_post_thumbnail( 'berggranit-wide' ); ?></figure>
			<?php endif; ?>

			<div class="container">
				<div class="entry">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>
	</main>
	<?php
endwhile;

get_footer();
