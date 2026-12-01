<?php
/**
 * Work categories grid.
 *
 * @package Berggranit
 */

$labels = array(
	'kapu-pieminekli'            => 'Granīts · gravējums',
	'granita-apmales'            => 'Apmales · segums',
	'publiskie-pieminekli'       => 'Piemiņas zīmes',
	'akmens-solini'              => 'Masīvs akmens',
	'kapa-vietas-labiekartosana' => 'Vietas iekārtojums',
	'majai-un-setai'             => 'Galdi · soli',
	'pieminekli-dzivniekiem'     => 'Piemiņas zīmes',
	'citi-darbi'                 => 'Individuāli darbi',
);

$items = array();

foreach ( berggranit_get_terms() as $term ) {
	$items[] = array(
		'title' => $term->name,
		'url'   => get_term_link( $term ),
		'image' => berggranit_term_image_url( $term ),
		'meta'  => isset( $labels[ $term->slug ] ) ? $labels[ $term->slug ] : 'Granīts · roku darbs',
	);
}

if ( empty( $items ) ) {
	foreach ( berggranit_default_terms() as $slug => $term ) {
		$items[] = array(
			'title' => $term['name'],
			'url'   => '#',
			'image' => berggranit_asset( $term['image'] ),
			'meta'  => isset( $labels[ $slug ] ) ? $labels[ $slug ] : 'Granīts · roku darbs',
		);
	}
}

$process = berggranit_process_tile();
$items[] = array(
	'title' => $process['title'],
	'url'   => $process['url'],
	'image' => $process['image'],
	'meta'  => $process['meta'],
	'class' => 'work-tile--process',
);

$works_archive = get_post_type_archive_link( 'darbs' );
?>
<section class="section section--works" id="darbi">
	<div class="container">
		<?php
		berggranit_section_head(
			'02',
			__( 'Darbi', 'berggranit' ),
			'Deviņi darbu virzieni. <em>Viens materiāls.</em>',
			berggranit_opt( 'works_lede' )
		);
		?>

		<div class="work-grid">
			<?php foreach ( $items as $index => $item ) : ?>
				<a class="work-tile work-tile--<?php echo esc_attr( (string) ( $index + 1 ) ); ?> <?php echo isset( $item['class'] ) ? esc_attr( $item['class'] ) : ''; ?>" href="<?php echo esc_url( $item['url'] ); ?>">
					<span class="work-tile__media">
						<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" decoding="async" width="1200" height="900">
					</span>
					<span class="work-tile__shade" aria-hidden="true"></span>
					<span class="work-tile__index"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<span class="work-tile__body">
						<span class="work-tile__text">
							<span class="work-tile__title"><?php echo esc_html( $item['title'] ); ?></span>
							<span class="work-tile__meta"><?php echo esc_html( $item['meta'] ); ?></span>
						</span>
						<span class="work-tile__arrow"><?php berggranit_the_icon( 'arrow' ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="section-foot">
			<p class="section-foot__note"><?php esc_html_e( 'Katrs darbs top pēc pasūtījuma. Aplūkojiet paveiktos darbus pa kategorijām.', 'berggranit' ); ?></p>
			<a class="button button--outline" href="<?php echo esc_url( $works_archive ? $works_archive : '#' ); ?>">
				<span><?php esc_html_e( 'Visi darbi', 'berggranit' ); ?></span>
				<?php berggranit_the_icon( 'arrow' ); ?>
			</a>
		</div>
	</div>
</section>
