<?php
/**
 * 404.
 *
 * @package Berggranit
 */

get_header();
?>
<main id="main" class="site-main error-main">
	<div class="container error-main__inner">
		<p class="error-main__code" aria-hidden="true">404</p>
		<h1 class="error-main__title"><?php esc_html_e( 'Šis akmens vēl nav apstrādāts.', 'berggranit' ); ?></h1>
		<p class="error-main__text"><?php esc_html_e( 'Lapa nav atrasta. Atgriezieties sākumlapā vai aplūkojiet darbus.', 'berggranit' ); ?></p>
		<div class="error-main__actions">
			<a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Uz sākumu', 'berggranit' ); ?></span><?php berggranit_the_icon( 'arrow' ); ?></a>
			<a class="button button--outline" href="<?php echo esc_url( get_post_type_archive_link( 'darbs' ) ); ?>"><span><?php esc_html_e( 'Darbi', 'berggranit' ); ?></span></a>
		</div>
	</div>
</main>
<?php
get_footer();
