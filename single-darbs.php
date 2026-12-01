<?php
/**
 * Single work.
 *
 * @package Berggranit
 */

get_header();

while ( have_posts() ) :
	the_post();

	$terms    = get_the_terms( get_the_ID(), 'darbu-kategorija' );
	$category = $terms && ! is_wp_error( $terms ) ? $terms[0] : null;
	$image    = berggranit_work_image_url();
	$full     = get_the_post_thumbnail_url( get_the_ID(), 'full' );
	$meta     = berggranit_work_meta();
	?>
	<main id="main" class="site-main single-work">
		<header class="work-header">
			<div class="container">
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Atrašanās vieta', 'berggranit' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Sākums', 'berggranit' ); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'darbs' ) ); ?>"><?php esc_html_e( 'Darbi', 'berggranit' ); ?></a>
					<?php if ( $category ) : ?>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
					<?php endif; ?>
				</nav>

				<h1 class="work-title"><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="work-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<figure class="work-figure">
			<a href="<?php echo esc_url( $full ? $full : $image ); ?>" data-lightbox data-caption="<?php echo esc_attr( get_the_title() ); ?>">
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( berggranit_work_image_alt() ); ?>" width="1600" height="1200" fetchpriority="high" decoding="async">
			</a>
		</figure>

		<div class="container">
			<div class="work-body">
				<aside class="work-meta">
					<?php if ( $category ) : ?>
						<div class="work-meta__row">
							<span class="work-meta__label"><?php esc_html_e( 'Kategorija', 'berggranit' ); ?></span>
							<a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
						</div>
					<?php endif; ?>
					<?php foreach ( $meta as $label => $value ) : ?>
						<div class="work-meta__row">
							<span class="work-meta__label"><?php echo esc_html( $label ); ?></span>
							<span><?php echo esc_html( $value ); ?></span>
						</div>
					<?php endforeach; ?>
				</aside>

				<div class="entry work-entry">
					<?php the_content(); ?>
				</div>
			</div>
		</div>

		<?php
		if ( $category ) :
			$related = new WP_Query( array(
				'post_type'           => 'darbs',
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'tax_query'           => array(
					array(
						'taxonomy' => 'darbu-kategorija',
						'field'    => 'term_id',
						'terms'    => $category->term_id,
					),
				),
			) );

			if ( $related->have_posts() ) :
				?>
				<section class="related">
					<div class="container">
						<div class="related__head">
							<h2><?php esc_html_e( 'Citi darbi šajā kategorijā', 'berggranit' ); ?></h2>
							<a class="text-link" href="<?php echo esc_url( get_term_link( $category ) ); ?>">
								<span><?php echo esc_html( $category->name ); ?></span>
								<?php berggranit_the_icon( 'arrow' ); ?>
							</a>
						</div>
						<div class="work-grid work-grid--archive">
							<?php
							while ( $related->have_posts() ) :
								$related->the_post();
								get_template_part( 'template-parts/card-work' );
							endwhile;
							?>
						</div>
					</div>
				</section>
				<?php
			endif;
			wp_reset_postdata();
		endif;
		?>

		<?php get_template_part( 'template-parts/contact-strip' ); ?>
	</main>
	<?php
endwhile;

get_footer();
