<?php
/**
 * Workshop introduction.
 *
 * @package Berggranit
 */

$image_1 = (int) get_theme_mod( 'intro_image_1', 0 );
$image_2 = (int) get_theme_mod( 'intro_image_2', 0 );
$url_1   = $image_1 ? wp_get_attachment_image_url( $image_1, 'berggranit-portrait' ) : berggranit_asset( 'intro-craftsman.jpg' );
$url_2   = $image_2 ? wp_get_attachment_image_url( $image_2, 'berggranit-portrait' ) : berggranit_asset( 'intro-detail.jpg' );
$alt_1   = $image_1 ? get_post_meta( $image_1, '_wp_attachment_image_alt', true ) : __( 'Akmeņkalis pie darba', 'berggranit' );
$alt_2   = $image_2 ? get_post_meta( $image_2, '_wp_attachment_image_alt', true ) : __( 'Granītā kalti raksti', 'berggranit' );
?>
<section class="section section--intro" id="darbnica">
	<div class="container">
		<?php
		berggranit_section_head(
			'01',
			__( 'Darbnīca', 'berggranit' ),
			'Trīs paaudzes <em>pie viena akmens.</em>'
		);
		?>

		<div class="intro__grid">
			<div class="intro__copy">
				<p class="intro__paragraph"><?php echo esc_html( berggranit_opt( 'intro_text' ) ); ?></p>
				<p class="intro__paragraph"><?php echo esc_html( berggranit_opt( 'intro_text_2' ) ); ?></p>

				<a class="text-link" href="<?php echo esc_url( berggranit_page_url( 'darbnica', '#darbnica' ) ); ?>">
					<span><?php echo esc_html( berggranit_opt( 'intro_link_label' ) ); ?></span>
					<?php berggranit_the_icon( 'arrow' ); ?>
				</a>

				<dl class="intro__stats">
					<div><dt>1975</dt><dd><?php esc_html_e( 'Gads, kad sākām', 'berggranit' ); ?></dd></div>
					<div><dt>3</dt><dd><?php esc_html_e( 'Paaudzes darbnīcā', 'berggranit' ); ?></dd></div>
					<div><dt>1</dt><dd><?php esc_html_e( 'Darbnīca Latvijā', 'berggranit' ); ?></dd></div>
				</dl>
			</div>

			<div class="intro__media">
				<figure class="intro__figure intro__figure--tall">
					<img src="<?php echo esc_url( $url_1 ); ?>" alt="<?php echo esc_attr( $alt_1 ); ?>" width="800" height="1000" loading="lazy" decoding="async">
				</figure>
				<figure class="intro__figure intro__figure--short">
					<img src="<?php echo esc_url( $url_2 ); ?>" alt="<?php echo esc_attr( $alt_2 ); ?>" width="800" height="1000" loading="lazy" decoding="async">
				</figure>
			</div>
		</div>
	</div>
</section>
