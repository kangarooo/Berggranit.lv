<?php
/**
 * Contact strip at the end of inner pages.
 *
 * @package Berggranit
 */

$contacts = berggranit_contact_details();
?>
<section class="contact-strip">
	<div class="container contact-strip__inner">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Nākamais solis', 'berggranit' ); ?></p>
			<h2 class="contact-strip__title"><?php esc_html_e( 'Pastāstiet, ko vēlaties veidot.', 'berggranit' ); ?></h2>
		</div>
		<div class="contact-strip__actions">
			<a class="contact-strip__phone" href="<?php echo esc_url( berggranit_tel_href( $contacts['phone_1'] ) ); ?>"><?php echo esc_html( $contacts['phone_1'] ); ?></a>
			<a class="button button--primary" href="<?php echo esc_url( berggranit_page_url( 'kontakti', '#kontakti' ) ); ?>">
				<span><?php esc_html_e( 'Sazināties', 'berggranit' ); ?></span>
				<?php berggranit_the_icon( 'arrow' ); ?>
			</a>
		</div>
	</div>
</section>
