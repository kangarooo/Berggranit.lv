<?php
/**
 * Full-bleed quote.
 *
 * @package Berggranit
 */
?>
<section class="quote" aria-label="<?php esc_attr_e( 'Darbnīcas princips', 'berggranit' ); ?>">
	<div class="quote__media" aria-hidden="true">
		<img src="<?php echo esc_url( berggranit_asset( 'quote-hand.jpg' ) ); ?>" alt="" width="1600" height="900" loading="lazy" decoding="async">
	</div>
	<div class="quote__shade" aria-hidden="true"></div>

	<div class="quote__inner container">
		<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Darbnīcas princips', 'berggranit' ); ?></p>
		<blockquote class="quote__block">
			<p>“<?php echo esc_html( berggranit_opt( 'quote_text' ) ); ?>”</p>
			<cite><?php echo esc_html( berggranit_opt( 'quote_author' ) ); ?></cite>
		</blockquote>
	</div>
</section>
