<?php
/**
 * Works archive.
 *
 * @package Berggranit
 */

get_header();
?>
<main id="main" class="site-main archive-main">
	<header class="archive-header archive-header--short">
		<div class="container">
			<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Atrašanās vieta', 'berggranit' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Sākums', 'berggranit' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php esc_html_e( 'Darbi', 'berggranit' ); ?></span>
			</nav>

			<p class="eyebrow"><?php esc_html_e( 'Arhīvs', 'berggranit' ); ?></p>
			<h1 class="archive-title"><?php esc_html_e( 'Darbi', 'berggranit' ); ?></h1>
			<div class="archive-header__foot">
				<p class="archive-lede"><?php esc_html_e( 'Pieminekļi, apmales, soli un citi akmens darbi, kas izgājuši cauri mūsu darbnīcai. Katrs no tiem sākās ar sarunu.', 'berggranit' ); ?></p>
				<p class="archive-count"><?php echo esc_html( number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ) ); ?> <?php esc_html_e( 'darbi', 'berggranit' ); ?></p>
			</div>
		</div>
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
					<p class="empty-state__title"><?php esc_html_e( 'Darbu arhīvs tiek papildināts.', 'berggranit' ); ?></p>
					<p><?php esc_html_e( 'Aplūkojiet darbu virzienus sākumlapā vai sazinieties, lai runātu par savu projektu.', 'berggranit' ); ?></p>
					<a class="button button--outline" href="<?php echo esc_url( home_url( '/#darbi' ) ); ?>">
						<span><?php esc_html_e( 'Darbu virzieni', 'berggranit' ); ?></span>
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
