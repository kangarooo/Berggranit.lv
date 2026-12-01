<?php
/**
 * Site footer.
 *
 * @package Berggranit
 */

$contacts = berggranit_contact_details();
$year     = (int) gmdate( 'Y' );
?>
<footer class="site-footer" id="footer">
	<div class="site-footer__inner">
		<div class="site-footer__top">
			<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'BERGGRANIT — uz sākumu', 'berggranit' ); ?>">
				<span class="footer-brand__mark">BERGGRANIT</span>
				<span class="footer-brand__sub"><?php esc_html_e( 'Akmeņkaļu darbnīca · kopš 1975', 'berggranit' ); ?></span>
			</a>

			<div class="site-footer__cols">
				<div class="site-footer__col">
					<p class="site-footer__label"><?php esc_html_e( 'Izvēlne', 'berggranit' ); ?></p>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-nav',
						'depth'          => 1,
						'fallback_cb'    => 'berggranit_nav_fallback',
					) );
					?>
				</div>

				<div class="site-footer__col">
					<p class="site-footer__label"><?php esc_html_e( 'Kontakti', 'berggranit' ); ?></p>
					<?php berggranit_phones(); ?>
					<a class="contact-link" href="mailto:<?php echo esc_attr( antispambot( $contacts['email'] ) ); ?>">
						<?php berggranit_the_icon( 'mail' ); ?>
						<span><?php echo esc_html( antispambot( $contacts['email'] ) ); ?></span>
					</a>
					<p class="site-footer__place"><?php echo esc_html( $contacts['place'] ); ?></p>
				</div>

				<div class="site-footer__col site-footer__col--wide">
					<p class="site-footer__label"><?php esc_html_e( 'Darbnīca', 'berggranit' ); ?></p>
					<p class="site-footer__text"><?php esc_html_e( 'Granīta pieminekļi, apmales, publiskie pieminekļi un akmens labiekārtojums. Roku darbs trīs paaudzēs.', 'berggranit' ); ?></p>
					<a class="text-link" href="<?php echo esc_url( berggranit_page_url( 'kontakti', '#kontakti' ) ); ?>">
						<span><?php esc_html_e( 'Pieprasīt konsultāciju', 'berggranit' ); ?></span>
						<?php berggranit_the_icon( 'arrow' ); ?>
					</a>
				</div>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p><?php echo esc_html( berggranit_opt( 'footer_note' ) ); ?> © 1975–<?php echo esc_html( (string) $year ); ?></p>
			<a class="to-top" href="#top" data-to-top>
				<span><?php esc_html_e( 'Uz augšu', 'berggranit' ); ?></span>
				<span class="to-top__arrow" aria-hidden="true">↑</span>
			</a>
		</div>
	</div>
</footer>

<dialog class="lightbox" id="berggranit-lightbox" aria-label="<?php esc_attr_e( 'Attēlu skatītājs', 'berggranit' ); ?>">
	<div class="lightbox__bar">
		<p class="lightbox__count"><span data-lightbox-current>1</span> <span aria-hidden="true">/</span> <span data-lightbox-total>1</span></p>
		<button class="lightbox__button lightbox__close" type="button" aria-label="<?php esc_attr_e( 'Aizvērt', 'berggranit' ); ?>">
			<?php berggranit_the_icon( 'close' ); ?>
		</button>
	</div>
	<button class="lightbox__button lightbox__prev" type="button" aria-label="<?php esc_attr_e( 'Iepriekšējais attēls', 'berggranit' ); ?>">
		<?php berggranit_the_icon( 'chevron-l' ); ?>
	</button>
	<figure class="lightbox__figure">
		<img data-lightbox-image src="" alt="">
		<figcaption data-lightbox-caption></figcaption>
	</figure>
	<button class="lightbox__button lightbox__next" type="button" aria-label="<?php esc_attr_e( 'Nākamais attēls', 'berggranit' ); ?>">
		<?php berggranit_the_icon( 'chevron-r' ); ?>
	</button>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
