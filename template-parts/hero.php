<?php
/**
 * Hero.
 *
 * @package Berggranit
 */

$hero_id = (int) get_theme_mod( 'hero_image', 0 );
$hero    = $hero_id ? wp_get_attachment_image_src( $hero_id, 'full' ) : false;
$hero_url = $hero ? $hero[0] : berggranit_asset( 'hero-boulder.jpg' );
$hero_w   = $hero ? $hero[1] : 1920;
$hero_h   = $hero ? $hero[2] : 1152;
$srcset   = $hero_id ? wp_get_attachment_image_srcset( $hero_id, 'full' ) : berggranit_asset( 'hero-boulder.jpg' ) . ' 1920w, ' . berggranit_asset( 'hero-boulder-960.jpg' ) . ' 960w';

$works_url = berggranit_page_url( 'darbi', get_post_type_archive_link( 'darbs' ) );
$cta_url   = berggranit_opt( 'hero_cta_url' );

if ( '#darbi' === $cta_url ) {
	$cta_url = $works_url . '#darbi';
}
?>
<section class="hero" id="top">
	<div class="hero__media" aria-hidden="true">
		<img
			src="<?php echo esc_url( $hero_url ); ?>"
			<?php if ( $srcset ) : ?>srcset="<?php echo esc_attr( $srcset ); ?>" sizes="100vw"<?php endif; ?>
			width="<?php echo esc_attr( (string) $hero_w ); ?>"
			height="<?php echo esc_attr( (string) $hero_h ); ?>"
			alt=""
			fetchpriority="high"
			decoding="async">
	</div>
	<div class="hero__shade" aria-hidden="true"></div>

	<div class="hero__inner container">
		<div class="hero__meta">
			<p class="eyebrow eyebrow--light"><?php echo esc_html( berggranit_opt( 'hero_eyebrow' ) ); ?></p>
			<p class="hero__coords" aria-hidden="true"><?php esc_html_e( 'Latvija', 'berggranit' ); ?><br><?php esc_html_e( 'Kopš 1975', 'berggranit' ); ?></p>
		</div>

		<div class="hero__bottom">
			<div class="hero__copy">
				<h1 class="hero__title">
					<span><?php echo esc_html( berggranit_opt( 'hero_title_1' ) ); ?></span>
					<em><?php echo esc_html( berggranit_opt( 'hero_title_2' ) ); ?></em>
				</h1>
				<p class="hero__lede"><?php echo esc_html( berggranit_opt( 'hero_lede' ) ); ?></p>
				<div class="hero__actions">
					<a class="button button--light" href="<?php echo esc_url( $cta_url ); ?>">
						<span><?php echo esc_html( berggranit_opt( 'hero_cta_label' ) ); ?></span>
						<?php berggranit_the_icon( 'arrow' ); ?>
					</a>
					<a class="button button--ghost-light" href="<?php echo esc_url( berggranit_opt( 'hero_cta2_url' ) ); ?>">
						<span><?php echo esc_html( berggranit_opt( 'hero_cta2_label' ) ); ?></span>
					</a>
				</div>
			</div>

			<ul class="hero__facts" aria-label="<?php esc_attr_e( 'Darbnīca īsumā', 'berggranit' ); ?>">
				<li><span class="hero__fact-value">1975</span><span class="hero__fact-label"><?php esc_html_e( 'Dibināšanas gads', 'berggranit' ); ?></span></li>
				<li><span class="hero__fact-value">3</span><span class="hero__fact-label"><?php esc_html_e( 'Paaudzes', 'berggranit' ); ?></span></li>
				<li><span class="hero__fact-value">9</span><span class="hero__fact-label"><?php esc_html_e( 'Darbu virzieni', 'berggranit' ); ?></span></li>
			</ul>
		</div>
	</div>

	<a class="hero__scroll" href="#darbnica">
		<span><?php esc_html_e( 'Uz leju', 'berggranit' ); ?></span>
		<?php berggranit_the_icon( 'arrow-down' ); ?>
	</a>
</section>
