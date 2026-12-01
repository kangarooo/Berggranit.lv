<?php
/**
 * Template Name: Kontakti
 *
 * @package Berggranit
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="site-main page-main">
		<header class="page-header">
			<div class="container">
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Atrašanās vieta', 'berggranit' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Sākums', 'berggranit' ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>
				<p class="eyebrow"><?php esc_html_e( 'Sazināties', 'berggranit' ); ?></p>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="page-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="container">
			<div class="entry entry--intro">
				<?php the_content(); ?>
			</div>
		</div>

		<?php get_template_part( 'template-parts/section-contact' ); ?>
	</main>
	<?php
endwhile;

get_footer();
