<?php
/**
 * Default copy and contact details.
 *
 * Every default can be overridden in Appearance → Customize.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default theme strings.
 *
 * @return array<string,string>
 */
function berggranit_defaults() {
	return array(
		'hero_eyebrow'    => 'V. Berga akmeņkaļa meistardarbnīca · kopš 1975',
		'hero_title_1'    => 'Akmens,',
		'hero_title_2'    => 'kas paliek.',
		'hero_lede'       => 'Granīta pieminekļi, apmales un labiekārtošana. Roku darbs trīs paaudzēs — no metiena līdz uzstādīšanai.',
		'hero_cta_label'  => 'Aplūkot darbus',
		'hero_cta_url'    => '#darbi',
		'hero_cta2_label' => 'Sazināties',
		'hero_cta2_url'   => '#kontakti',

		'intro_heading'   => 'Trīs paaudzes pie viena akmens.',
		'intro_text'      => 'V. Berga akmeņkaļa meistardarbnīca “BERGGRANIT” ir viena no vecākajām akmens apstrādes darbnīcām Latvijā. Kopš 1975. gada, jau trešajā paaudzē, granīts tiek pārvērsts pieminekļos, kapu apmalēs, interjera objektos un akmens galdos.',
		'intro_text_2'    => 'Katrs darbs top darbnīcā — no akmens izvēles un metiena līdz gravējumam un uzstādīšanai. Tāpēc tas ir unikāls, precīzs un veidots, lai kalpotu.',
		'intro_link_label'=> 'Par darbnīcu',

		'works_heading'   => 'Deviņi darbu virzieni.',
		'works_lede'      => 'No pieminekļa līdz akmens galdam — katrs darbs sākas ar sarunu un beidzas ar uzstādīšanu.',

		'process_heading' => 'No pirmās sarunas līdz uzstādīšanai.',
		'process_lede'    => 'Viens ceļš, četri soļi. Jūs zināt, kas notiek ar akmeni katrā no tiem.',

		'material_heading'=> 'Granīts ir lēmums uz gadu desmitiem.',
		'material_text'   => 'Strādājam ar Latvijas un ārzemju granītu. Katrs akmens atšķiras pēc krāsas, graudainības un rakstura — tāpēc materiālu izvēlamies kopā ar jums, nevis pēc kataloga.',

		'quote_text'      => 'Katrs darbs tiek radīts, lai kalpotu.',
		'quote_author'    => 'V. Berga akmeņkaļa meistardarbnīca',

		'contact_heading' => 'Parunāsim par jūsu akmeni.',
		'contact_text'    => 'Pastāstiet par vietu, ideju un laiku. Atbildēsim ar ieteikumu un nākamo soli.',
		'contact_note'    => 'Nosūtot ziņu, piekrītat, ka izmantosim jūsu datus atbildes sniegšanai.',

		'contact_phone_1' => '+371 29 37 9119',
		'contact_phone_2' => '+371 26 123 484',
		'contact_email'   => 'berggranit@gmail.com',
		'contact_place'   => 'Latvija',

		'footer_note'     => 'Akmeņkaļu darbnīca BERGGRANIT. Visas tiesības aizsargātas.',
		'seo_description' => 'V. Berga akmeņkaļa meistardarbnīca BERGGRANIT — granīta pieminekļi, kapu apmales, publiskie pieminekļi, akmens soliņi un labiekārtošana. Roku darbs trīs paaudzēs kopš 1975. gada.',
	);
}

/**
 * Read a theme option with its shipped default.
 *
 * @param string $key Option key.
 * @return string
 */
function berggranit_opt( $key ) {
	$defaults = berggranit_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return (string) get_theme_mod( $key, $default );
}

/**
 * Contact details, used in templates and structured data.
 *
 * @return array<string,string>
 */
function berggranit_contact_details() {
	return array(
		'phone_1' => berggranit_opt( 'contact_phone_1' ),
		'phone_2' => berggranit_opt( 'contact_phone_2' ),
		'email'   => berggranit_opt( 'contact_email' ),
		'place'   => berggranit_opt( 'contact_place' ),
	);
}

/**
 * Digits-only telephone for tel: links.
 *
 * @param string $phone Phone number.
 * @return string
 */
function berggranit_tel_href( $phone ) {
	$digits = preg_replace( '/[^0-9+]/', '', (string) $phone );

	return 'tel:' . $digits;
}
