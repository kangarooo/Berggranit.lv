<?php
/**
 * Process section.
 *
 * @package Berggranit
 */
?>
<section class="section section--process" id="process">
	<div class="container">
		<?php
		berggranit_section_head(
			'03',
			__( 'Process', 'berggranit' ),
			'No pirmās sarunas <em>līdz uzstādīšanai.</em>',
			berggranit_opt( 'process_lede' )
		);
		?>

		<div class="process__grid">
			<figure class="process__figure">
				<img src="<?php echo esc_url( berggranit_asset( 'process-workshop.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Akmens apstrāde darbnīcā', 'berggranit' ); ?>" width="1200" height="900" loading="lazy" decoding="async">
				<figcaption class="process__caption">
					<span class="process__caption-mark">BERGGRANIT</span>
					<span><?php esc_html_e( 'Darbnīca · Latvija', 'berggranit' ); ?></span>
				</figcaption>
			</figure>

			<ol class="process__steps">
				<?php foreach ( berggranit_process_steps() as $index => $step ) : ?>
					<li class="process-step">
						<span class="process-step__num"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div class="process-step__body">
							<h3 class="process-step__title"><?php echo esc_html( $step['title'] ); ?></h3>
							<p class="process-step__text"><?php echo esc_html( $step['text'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>

		<div class="process__foot">
			<a class="text-link text-link--light" href="<?php echo esc_url( berggranit_page_url( 'darba-process', '#process' ) ); ?>">
				<span><?php esc_html_e( 'Vairāk par darba procesu', 'berggranit' ); ?></span>
				<?php berggranit_the_icon( 'arrow' ); ?>
			</a>
		</div>
	</div>
</section>
