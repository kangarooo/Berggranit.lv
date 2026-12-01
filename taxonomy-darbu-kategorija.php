<?php
/**
 * Work category archive.
 *
 * @package Berggranit
 */

get_header();

$term  = get_queried_object();
$image = $term instanceof WP_Term ? berggranit_term_image_url( $term ) : '';
?>
<main id="main" class="site-main archive-main">
	<header class="archive-header">
		<div class="container">
			<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Atrašanās vieta', 'berggranit' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Sākums', 'berggranit' ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'darbs' ) ); ?>"><?php esc_html_e( 'Darbi', 'berggranit' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( single_term_title( '', false ) ); ?></span>
			</nav>

			<p class="eyebrow"><?php esc_html_e( 'Darbu kategorija', 'berggranit' ); ?></p>
			<h1 class="archive-title"><?php single_term_title(); ?></h1>

			<div class="archive-header__foot">
				<?php if ( term_description() ) : ?>
					<div class="archive-lede"><?php echo wp_kses_post( term_description() ); ?></div>
				<?php endif; ?>
				<p class="archive-count"><?php echo esc_html( number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ) ); ?> <?php esc_html_e( 'darbi', 'berggranit' ); ?></p>
			</div>
		</div>

		<?php if ( $image ) : ?>
			<figure class="archive-figure">
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( single_term_title( '', false ) ); ?>" width="1200" height="900" fetchpriority="high" decoding="async">
			</figure>
		<?php endif; ?>
	</header>

	<div class="archive-body">
		<div class="container">
			<?php get_template_part( 'template-parts/category-filter' ); ?>

			<?php if ( have_posts() ) : ?>
				<div class="work-grid work-grid--archive">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card-work' );
					endwhile;
					?>
				</div>
				<?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?>
			<?php else : ?>
				<div class="empty-state">
					<p class="empty-state__title"><?php esc_html_e( 'Šeit vēl nav pievienotu darbu.', 'berggranit' ); ?></p>
					<p><?php esc_html_e( 'Darbi šajā kategorijā tiks publicēti drīzumā. Ja meklējat ko konkrētu, zvaniet — pastāstīsim par iespējām.', 'berggranit' ); ?></p>
					<a class="button button--outline" href="<?php echo esc_url( berggranit_page_url( 'kontakti', '#kontakti' ) ); ?>">
						<span><?php esc_html_e( 'Sazināties', 'berggranit' ); ?></span>
						<?php berggranit_the_icon( 'arrow' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/contact-strip' ); ?>
</main>
<?php
get_footer();
