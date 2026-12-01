<?php
/**
 * Contact section.
 *
 * @package Berggranit
 */

$contacts = berggranit_contact_details();
?>
<section class="section section--contact" id="kontakti">
	<div class="container">
		<div class="contact__grid">
			<div class="contact__intro">
				<p class="section-head__label"><span>05</span><?php esc_html_e( 'Kontakti', 'berggranit' ); ?></p>
				<h2 class="contact__title"><?php echo esc_html( berggranit_opt( 'contact_heading' ) ); ?></h2>
				<p class="contact__text"><?php echo esc_html( berggranit_opt( 'contact_text' ) ); ?></p>

				<div class="contact__details">
					<div class="contact__detail">
						<span class="contact__detail-label"><?php esc_html_e( 'Tālrunis', 'berggranit' ); ?></span>
						<?php berggranit_phones( false ); ?>
					</div>
					<div class="contact__detail">
						<span class="contact__detail-label"><?php esc_html_e( 'E-pasts', 'berggranit' ); ?></span>
						<a class="contact-link" href="mailto:<?php echo esc_attr( antispambot( $contacts['email'] ) ); ?>"><?php echo esc_html( antispambot( $contacts['email'] ) ); ?></a>
					</div>
					<div class="contact__detail">
						<span class="contact__detail-label"><?php esc_html_e( 'Vieta', 'berggranit' ); ?></span>
						<span><?php echo esc_html( $contacts['place'] ); ?></span>
					</div>
				</div>
			</div>

			<div class="contact__form-wrap">
				<p class="contact__form-title"><?php esc_html_e( 'Pieprasījuma forma', 'berggranit' ); ?></p>
				<?php berggranit_contact_form(); ?>
			</div>
		</div>
	</div>
</section>
