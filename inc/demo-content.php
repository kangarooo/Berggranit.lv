<?php
/**
 * One-click starter content.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the setup screen under Appearance.
 */
function berggranit_demo_menu() {
	add_theme_page(
		__( 'Berggranit uzstādīšana', 'berggranit' ),
		__( 'Berggranit uzstādīšana', 'berggranit' ),
		'manage_options',
		'berggranit-demo',
		'berggranit_demo_screen'
	);
}
add_action( 'admin_menu', 'berggranit_demo_menu' );

/**
 * Render the setup screen.
 */
function berggranit_demo_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$done = isset( $_GET['bg_setup'] ) && 'done' === $_GET['bg_setup']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap bg-demo">
		<h1><?php esc_html_e( 'Berggranit uzstādīšana', 'berggranit' ); ?></h1>
		<p><?php esc_html_e( 'Šis palīgs izveido sākumlapu, darbnīcas lapas, izvēlni un astoņas darbu kategorijas ar attēliem. Neko esošu tas nedzēš.', 'berggranit' ); ?></p>

		<?php if ( $done ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Gatavs. Sākumlapa un izvēlne ir izveidotas — pārbaudiet vietni.', 'berggranit' ); ?></p></div>
		<?php endif; ?>

		<div class="card">
			<h2><?php esc_html_e( 'Kas tiks izveidots', 'berggranit' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'Statiska sākumlapa ar šīs tēmas dizainu', 'berggranit' ); ?></li>
				<li><?php esc_html_e( 'Lapas: Sākums, Darbnīca, Darba process, Kontakti', 'berggranit' ); ?></li>
				<li><?php esc_html_e( 'Astoņas darbu kategorijas ar attēliem un aprakstiem', 'berggranit' ); ?></li>
				<li><?php esc_html_e( 'Galvenā izvēlne ar kategoriju apakšizvēlni', 'berggranit' ); ?></li>
			</ul>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="berggranit_setup">
				<?php wp_nonce_field( 'berggranit_setup', 'berggranit_setup_nonce' ); ?>
				<?php submit_button( __( 'Izveidot sākuma saturu', 'berggranit' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card">
			<h2><?php esc_html_e( 'Tālākie soļi', 'berggranit' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'Pievienojiet darbus sadaļā “Darbi” — katram izvēlieties kategoriju un attēlu.', 'berggranit' ); ?></li>
				<li><?php esc_html_e( 'Aizstājiet sākuma ekrāna un ievada attēlus sadaļā “Berggranit iestatījumi”.', 'berggranit' ); ?></li>
				<li><?php esc_html_e( 'Pārbaudiet kontaktinformāciju un e-pastu, uz kuru sūtīt pieprasījumus.', 'berggranit' ); ?></li>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * Handle setup submission.
 */
function berggranit_handle_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Nepietiek tiesību.', 'berggranit' ) );
	}

	check_admin_referer( 'berggranit_setup', 'berggranit_setup_nonce' );

	berggranit_seed_default_terms();
	berggranit_import_term_images();

	$pages = array(
		'sakums' => array(
			'title'   => 'Sākums',
			'content' => '',
		),
		'darbnica' => array(
			'title'   => 'Darbnīca',
			'content' => berggranit_page_content( 'darbnica' ),
		),
		'darba-process' => array(
			'title'   => 'Darba process',
			'content' => berggranit_page_content( 'darba-process' ),
		),
		'kontakti' => array(
			'title'   => 'Kontakti',
			'content' => berggranit_page_content( 'kontakti' ),
			'template'=> 'template-contact.php',
		),
	);

	$page_ids = array();

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );

		if ( $existing instanceof WP_Post ) {
			$page_ids[ $slug ] = $existing->ID;
			continue;
		}

		$page_id = wp_insert_post( array(
			'post_title'   => $page['title'],
			'post_name'    => $slug,
			'post_content' => $page['content'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$page_ids[ $slug ] = $page_id;

			if ( ! empty( $page['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $page['template'] );
			}
		}
	}

	if ( ! empty( $page_ids['sakums'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['sakums'] );
	}

	berggranit_create_menu( $page_ids );

	if ( 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Akmeņkaļu darbnīca kopš 1975. gada' );
	}

	wp_safe_redirect( add_query_arg( 'bg_setup', 'done', admin_url( 'themes.php?page=berggranit-demo' ) ) );
	exit;
}
add_action( 'admin_post_berggranit_setup', 'berggranit_handle_setup' );

/**
 * Import shipped category images into the media library.
 */
function berggranit_import_term_images() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	foreach ( berggranit_default_terms() as $slug => $term_data ) {
		$term = get_term_by( 'slug', $slug, 'darbu-kategorija' );

		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		$existing = (int) get_term_meta( $term->term_id, 'berggranit_image_id', true );

		if ( $existing && wp_attachment_is_image( $existing ) ) {
			continue;
		}

		$source = BERGGRANIT_DIR . '/assets/img/' . $term_data['image'];

		if ( ! file_exists( $source ) ) {
			continue;
		}

		$tmp = wp_tempnam( $term_data['image'] );

		if ( ! $tmp || ! copy( $source, $tmp ) ) {
			continue;
		}

		$attachment_id = media_handle_sideload( array(
			'name'     => $slug . '.jpg',
			'tmp_name' => $tmp,
		), 0 );

		if ( is_wp_error( $attachment_id ) ) {
			@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			continue;
		}

		update_term_meta( $term->term_id, 'berggranit_image_id', $attachment_id );
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $term_data['name'] );
	}
}

/**
 * Create the primary menu once.
 *
 * @param array<string,int> $page_ids Page IDs by slug.
 */
function berggranit_create_menu( $page_ids ) {
	$menu_name = 'Galvenā izvēlne';
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu->term_id;
	}

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	$items = wp_get_nav_menu_items( $menu_id );

	if ( $items ) {
		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		return;
	}

	$home_id = wp_update_nav_menu_item( $menu_id, 0, array(
		'menu-item-title'     => 'Sākums',
		'menu-item-object-id' => ! empty( $page_ids['sakums'] ) ? $page_ids['sakums'] : 0,
		'menu-item-object'    => 'page',
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
	) );

	$works_id = wp_update_nav_menu_item( $menu_id, 0, array(
		'menu-item-title'  => 'Darbi',
		'menu-item-url'    => get_post_type_archive_link( 'darbs' ),
		'menu-item-type'   => 'custom',
		'menu-item-status' => 'publish',
	) );

	if ( ! is_wp_error( $works_id ) ) {
		foreach ( berggranit_get_terms() as $term ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => $term->name,
				'menu-item-object-id' => $term->term_id,
				'menu-item-object'    => 'darbu-kategorija',
				'menu-item-type'      => 'taxonomy',
				'menu-item-parent-id' => $works_id,
				'menu-item-status'    => 'publish',
			) );
		}
	}

	$after_works = array(
		'darbnica'      => 'Darbnīca',
		'darba-process' => 'Process',
		'kontakti'      => 'Kontakti',
	);

	foreach ( $after_works as $slug => $label ) {
		if ( empty( $page_ids[ $slug ] ) ) {
			continue;
		}

		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => $label,
			'menu-item-object-id' => $page_ids[ $slug ],
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		) );
	}

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	$locations['footer']  = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Starter body copy for the setup pages.
 *
 * @param string $key Page key.
 * @return string
 */
function berggranit_page_content( $key ) {
	$content = array(
		'darbnica' => '
<p class="lede">V. Berga akmeņkaļa meistardarbnīca “BERGGRANIT” ir viena no vecākajām un pieredzējušākajām akmens apstrādes darbnīcām Latvijā.</p>
<p>Brāļu Bergu meistardarbnīcā akmens kļūst par mākslu un stāstu. Kopš 1975. gada, jau trešajā paaudzē, granīts tiek pārvērsts pieminekļos, kapu apmalēs, interjera objektos, akmens galdos un solos.</p>
<h2>Roku darbs, kas paliek</h2>
<p>Katrs mūsu veiktais darbs ir unikāls un augstvērtīgs meistaru roku darbs. To rada precizitāte, materiāla izpratne un mīlestība pret amatu — nevis steiga.</p>
<p>Strādājam ar granītu un citiem dabīgajiem akmeņiem. Izvēlamies materiālu kopā ar klientu, izstrādājam metienu un saskaņojam katru detaļu pirms darba sākuma.</p>
<h2>Ko darām</h2>
<ul>
<li>Kapu pieminekļi un pieminekļu ansambļi</li>
<li>Granīta apmales un kapu vietu labiekārtošana</li>
<li>Publiskie pieminekļi un piemiņas zīmes</li>
<li>Akmens soli, galdi un interjera objekti</li>
<li>Pieminekļi dzīvniekiem</li>
</ul>
<blockquote><p>Katrs darbs tiek radīts, lai kalpotu.</p></blockquote>
<p>Lai sāktu, pastāstiet par vietu un ideju — mēs ieteiksim piemērotāko materiālu, formu un nākamo soli.</p>
',
		'darba-process' => '
<p class="lede">Viens ceļš, četri soļi. Jūs zināt, kas notiek ar akmeni katrā no tiem.</p>
<h2>1. Saruna un metiens</h2>
<p>Ieklausāmies vēlmēs, izvēlamies akmeni un izstrādājam skiču metienu. Forma un uzraksts tiek saskaņoti pirms pirmā grieziena.</p>
<h2>2. Mērījumi un izgatavošana</h2>
<p>Precīzi mērījumi, griešana, slīpēšana un montāža darbnīcā. Strādājam ar granītu un citiem dabīgajiem akmeņiem.</p>
<h2>3. Gravējums un apdare</h2>
<p>Teksts, ornamenti un fotogrāfijas — ar roku vai datorgravējumā, atkarībā no idejas un akmens rakstura.</p>
<h2>4. Uzstādīšana</h2>
<p>Piegāde, montāža un labiekārtošana vietā. Pārbaudām, lai darbs stāvētu taisni un kalpotu gadu desmitiem.</p>
<p>Ja nepieciešams, palīdzam arī ar vecā pieminekļa demontāžu un vietas sagatavošanu.</p>
',
		'kontakti' => '
<p class="lede">Pastāstiet par vietu, ideju un laiku. Atbildēsim ar ieteikumu un nākamo soli.</p>
<p>Zvaniet darba dienās vai rakstiet — jo vairāk detaļu, jo precīzāk varam palīdzēt. Ja ir fotogrāfijas vai skiču metieni, pievienojiet tos ziņai.</p>
',
	);

	return isset( $content[ $key ] ) ? $content[ $key ] : '';
}
