<?php
/**
 * Site header.
 *
 * @package Berggranit
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Pāriet uz saturu', 'berggranit' ); ?></a>

<header class="site-header" data-header>
	<div class="site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="brand__mark"><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'BERGGRANIT' ); ?></span>
				<span class="brand__sub"><?php esc_html_e( 'Akmeņkaļu darbnīca', 'berggranit' ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Galvenā izvēlne', 'berggranit' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'primary-nav__list',
				'depth'          => 2,
				'fallback_cb'    => 'berggranit_nav_fallback',
			) );
			?>
		</nav>

		<div class="header-actions">
			<a class="header-phone" href="<?php echo esc_url( berggranit_tel_href( berggranit_opt( 'contact_phone_1' ) ) ); ?>">
				<span class="header-phone__label"><?php esc_html_e( 'Zvanīt', 'berggranit' ); ?></span>
				<span class="header-phone__number"><?php echo esc_html( berggranit_opt( 'contact_phone_1' ) ); ?></span>
			</a>

			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu">
				<span class="menu-toggle__label"><?php esc_html_e( 'Izvēlne', 'berggranit' ); ?></span>
				<span class="menu-toggle__lines" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<div class="mobile-menu" id="mobile-menu" aria-hidden="true">
	<div class="mobile-menu__head">
		<span class="mobile-menu__title"><?php esc_html_e( 'Izvēlne', 'berggranit' ); ?></span>
		<button class="mobile-menu__close" type="button" aria-label="<?php esc_attr_e( 'Aizvērt izvēlni', 'berggranit' ); ?>">
			<?php berggranit_the_icon( 'close' ); ?>
		</button>
	</div>

	<nav class="mobile-nav" aria-label="<?php esc_attr_e( 'Mobilā izvēlne', 'berggranit' ); ?>">
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'mobile-nav__list',
			'depth'          => 2,
			'walker'         => new Berggranit_Mobile_Walker(),
			'fallback_cb'    => 'berggranit_nav_fallback',
		) );
		?>
	</nav>

	<div class="mobile-menu__foot">
		<p class="eyebrow"><?php esc_html_e( 'Kontakti', 'berggranit' ); ?></p>
		<?php berggranit_phones(); ?>
		<a class="contact-link" href="mailto:<?php echo esc_attr( antispambot( berggranit_opt( 'contact_email' ) ) ); ?>">
			<?php berggranit_the_icon( 'mail' ); ?>
			<span><?php echo esc_html( antispambot( berggranit_opt( 'contact_email' ) ) ); ?></span>
		</a>
	</div>
</div>
