<?php
/**
 * Template helpers.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The workshop's work categories.
 *
 * Slugs mirror the live site so existing links keep working.
 *
 * @return array<string,array<string,string>>
 */
function berggranit_default_terms() {
	return array(
		'kapu-pieminekli' => array(
			'name'        => 'Kapu pieminekļi',
			'description' => 'Pieminekļi no granīta — no lakoniskas formas līdz izteiksmīgam dabīgajam akmenim.',
			'image'       => 'work-kapu-pieminekli.jpg',
		),
		'granita-apmales' => array(
			'name'        => 'Granīta apmales',
			'description' => 'Kapu vietu apmales un segums, kas saglabā kārtību gadu desmitiem.',
			'image'       => 'work-granita-apmales.jpg',
		),
		'publiskie-pieminekli' => array(
			'name'        => 'Publiskie pieminekļi',
			'description' => 'Piemiņas zīmes, pieminekļi un vides objekti pilsētām, pagastiem un organizācijām.',
			'image'       => 'work-publiskie-pieminekli.jpg',
		),
		'akmens-solini' => array(
			'name'        => 'Akmens soliņi',
			'description' => 'Soli no masīva akmens — dārzam, piemiņas vietai vai publiskai telpai.',
			'image'       => 'work-akmens-solini.jpg',
		),
		'kapa-vietas-labiekartosana' => array(
			'name'        => 'Labiekārtošana',
			'description' => 'Kapu vietas iekārtojums: apmales, segums, soli un kopējais kompozīcijas risinājums.',
			'image'       => 'work-kapa-labiekartosana.jpg',
		),
		'majai-un-setai' => array(
			'name'        => 'Mājai un sētai',
			'description' => 'Akmens galdi, soli, pakāpieni un citi darbi mājai un dārzam.',
			'image'       => 'work-majai-un-setai.jpg',
		),
		'pieminekli-dzivniekiem' => array(
			'name'        => 'Pieminekļi dzīvniekiem',
			'description' => 'Piemiņas zīmes mīļotiem dzīvniekiem — diskrēti un personīgi.',
			'image'       => 'work-pieminekli-dzivniekiem.jpg',
		),
		'citi-darbi' => array(
			'name'        => 'Citi darbi',
			'description' => 'Interjera objekti, dekoratīvi priekšmeti un individuāli akmens darbi.',
			'image'       => 'work-citi-darbi.jpg',
		),
	);
}

/**
 * The four workshop steps.
 *
 * @return array<int,array<string,string>>
 */
function berggranit_process_steps() {
	return array(
		array(
			'title' => 'Saruna un metiens',
			'text'  => 'Ieklausāmies vēlmēs, izvēlamies akmeni un izstrādājam skiču metienu. Forma un uzraksts tiek saskaņoti pirms pirmā grieziena.',
		),
		array(
			'title' => 'Mērījumi un izgatavošana',
			'text'  => 'Precīzi mērījumi, griešana, slīpēšana un montāža darbnīcā. Strādājam ar granītu un citiem dabīgajiem akmeņiem.',
		),
		array(
			'title' => 'Gravējums un apdare',
			'text'  => 'Teksts, ornamenti un fotogrāfijas — ar roku vai datorgravējumā, atkarībā no idejas un akmens rakstura.',
		),
		array(
			'title' => 'Uzstādīšana',
			'text'  => 'Piegāde, montāža un labiekārtošana vietā. Pārbaudām, lai darbs stāvētu taisni un kalpotu gadu desmitiem.',
		),
	);
}

/**
 * Stone finishes shown in the material section.
 *
 * @return array<int,array<string,string>>
 */
function berggranit_finishes() {
	return array(
		array(
			'name' => 'Pulēts',
			'text' => 'Spogulmirdzums un dziļa krāsa. Raksts atklājas pilnībā.',
		),
		array(
			'name' => 'Slīpēts',
			'text' => 'Matēts, vienmērīgs un taktils. Maigs pret gaismu.',
		),
		array(
			'name' => 'Kalters',
			'text' => 'Dabīgs, rupjš, izteiksmīgs. Akmens paliek akmens.',
		),
	);
}

/**
 * Locate a theme image asset.
 *
 * @param string $file File name.
 * @return string
 */
function berggranit_asset( $file ) {
	return BERGGRANIT_URI . '/assets/img/' . ltrim( $file, '/' );
}

/**
 * Inline SVG icon.
 *
 * @param string $name Icon name.
 * @return string
 */
function berggranit_icon( $name ) {
	$icons = array(
		'arrow'     => '<svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M6 18 18 6M8 6h10v10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'arrow-down'=> '<svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M12 4v16m0 0-6-6m6 6 6-6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'phone'     => '<svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A19.5 19.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg>',
		'mail'      => '<svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1" stroke="currentColor" stroke-width="1.3"/><path d="m3.5 6 8.5 7 8.5-7" stroke="currentColor" stroke-width="1.3"/></svg>',
		'close'     => '<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M5 5l14 14M19 5 5 19" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>',
		'chevron-l' => '<svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M15 4 7 12l8 8" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'chevron-r' => '<svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m9 4 8 8-8 8" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Echo an inline icon.
 *
 * @param string $name Icon name.
 */
function berggranit_the_icon( $name ) {
	echo berggranit_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Permalink of a page by slug, with a hash fallback.
 *
 * @param string $slug Page slug.
 * @param string $fallback Fallback URL fragment.
 * @return string
 */
function berggranit_page_url( $slug, $fallback = '#' ) {
	$page = get_page_by_path( $slug );

	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return $fallback;
}

/**
 * Work category image URL with a shipped fallback.
 *
 * @param WP_Term $term Term object.
 * @return string
 */
function berggranit_term_image_url( $term ) {
	$attachment_id = (int) get_term_meta( $term->term_id, 'berggranit_image_id', true );

	if ( $attachment_id ) {
		$url = wp_get_attachment_image_url( $attachment_id, 'berggranit-card' );

		if ( $url ) {
			return $url;
		}
	}

	$defaults = berggranit_default_terms();

	if ( isset( $defaults[ $term->slug ]['image'] ) ) {
		return berggranit_asset( $defaults[ $term->slug ]['image'] );
	}

	return berggranit_asset( 'work-citi-darbi.jpg' );
}

/**
 * Featured image of a work, falling back to its category image.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function berggranit_work_image_url( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, 'berggranit-wide' );

		if ( $url ) {
			return $url;
		}
	}

	$terms = get_the_terms( $post_id, 'darbu-kategorija' );

	if ( $terms && ! is_wp_error( $terms ) ) {
		return berggranit_term_image_url( $terms[0] );
	}

	return berggranit_asset( 'work-citi-darbi.jpg' );
}

/**
 * Alt text for a work image.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function berggranit_work_image_alt( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$alt     = get_post_meta( get_post_thumbnail_id( $post_id ), '_wp_attachment_image_alt', true );

	if ( $alt ) {
		return $alt;
	}

	return get_the_title( $post_id );
}

/**
 * All work categories in the intended order.
 *
 * @param array<string,mixed> $args Extra get_terms args.
 * @return WP_Term[]
 */
function berggranit_get_terms( $args = array() ) {
	$terms = get_terms( array_merge( array(
		'taxonomy'   => 'darbu-kategorija',
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	), $args ) );

	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Term for the front-page tile that leads to the process page.
 *
 * @return array<string,string>
 */
function berggranit_process_tile() {
	return array(
		'title' => 'Darba process',
		'url'   => berggranit_page_url( 'darba-process', '#process' ),
		'image' => berggranit_asset( 'work-process.jpg' ),
		'meta'  => 'No metiena līdz uzstādīšanai',
	);
}

/**
 * Shared section heading.
 *
 * @param string $index Section number.
 * @param string $label Section label.
 * @param string $title Heading.
 * @param string $lede  Optional lede.
 */
function berggranit_section_head( $index, $label, $title, $lede = '' ) {
	?>
	<header class="section-head">
		<p class="section-head__label"><span><?php echo esc_html( $index ); ?></span><?php echo esc_html( $label ); ?></p>
		<div class="section-head__body">
			<h2 class="section-head__title"><?php echo wp_kses( $title, array( 'em' => array(), 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
			<?php if ( $lede ) : ?>
				<p class="section-head__lede"><?php echo esc_html( $lede ); ?></p>
			<?php endif; ?>
		</div>
	</header>
	<?php
}

/**
 * Navigation fallback when no menu is assigned.
 */
function berggranit_nav_fallback() {
	$links = array(
		array( 'label' => 'Darbi', 'url' => berggranit_page_url( 'darbi', get_post_type_archive_link( 'darbs' ) ) ),
		array( 'label' => 'Darbnīca', 'url' => berggranit_page_url( 'darbnica', '#darbnica' ) ),
		array( 'label' => 'Process', 'url' => berggranit_page_url( 'darba-process', '#process' ) ),
		array( 'label' => 'Kontakti', 'url' => berggranit_page_url( 'kontakti', '#kontakti' ) ),
	);

	echo '<ul class="primary-nav__list">';
	printf(
		'<li class="menu-item"><a href="%s">%s</a></li>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Sākums', 'berggranit' )
	);
	foreach ( $links as $link ) {
		printf(
			'<li class="menu-item"><a href="%s">%s</a></li>',
			esc_url( $link['url'] ),
			esc_html( $link['label'] )
		);
	}
	echo '</ul>';
}

/**
 * The workshop's contact phone links.
 *
 * @param bool $icons Whether to print icons.
 */
function berggranit_phones( $icons = true ) {
	$contacts = berggranit_contact_details();

	foreach ( array( 'phone_1', 'phone_2' ) as $key ) {
		if ( empty( $contacts[ $key ] ) ) {
			continue;
		}
		printf(
			'<a class="contact-link" href="%s">%s<span>%s</span></a>',
			esc_url( berggranit_tel_href( $contacts[ $key ] ) ),
			$icons ? berggranit_icon( 'phone' ) : '', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html( $contacts[ $key ] )
		);
	}
}

/**
 * A work's meta rows.
 *
 * @param int $post_id Post ID.
 * @return array<string,string>
 */
function berggranit_work_meta( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	$rows = array(
		'Materiāls' => get_post_meta( $post_id, '_berggranit_material', true ),
		'Izmēri'    => get_post_meta( $post_id, '_berggranit_dimensions', true ),
		'Gads'      => get_post_meta( $post_id, '_berggranit_year', true ),
		'Vieta'     => get_post_meta( $post_id, '_berggranit_location', true ),
	);

	return array_filter( $rows );
}
