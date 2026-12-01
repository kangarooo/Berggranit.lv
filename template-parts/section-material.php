<?php
/**
 * Material section.
 *
 * @package Berggranit
 */
?>
<section class="section section--material" id="materials">
	<div class="container">
		<?php
		berggranit_section_head(
			'04',
			__( 'Materiāls', 'berggranit' ),
			'Granīts ir lēmums <em>uz gadu desmitiem.</em>'
		);
		?>

		<div class="material__grid">
			<div class="material__copy">
				<p class="material__text"><?php echo esc_html( berggranit_opt( 'material_text' ) ); ?></p>

				<ul class="finishes">
					<?php foreach ( berggranit_finishes() as $finish ) : ?>
						<li class="finish">
							<span class="finish__name"><?php echo esc_html( $finish['name'] ); ?></span>
							<span class="finish__text"><?php echo esc_html( $finish['text'] ); ?></span>
							<span class="finish__mark" aria-hidden="true"></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<figure class="material__figure">
				<img src="<?php echo esc_url( berggranit_asset( 'intro-detail.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Granītā kalti burti', 'berggranit' ); ?>" width="1200" height="900" loading="lazy" decoding="async">
			</figure>
		</div>
	</div>
</section>
