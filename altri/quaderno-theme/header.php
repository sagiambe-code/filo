<?php
/**
 * Intestazione del sito.
 *
 * @package Quaderno
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light dark">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Vai al contenuto', 'quaderno' ); ?></a>

<div class="accent-bar" aria-hidden="true"></div>

<header class="site-header">
	<div class="wrap">
		<div class="site-header__inner">
			<div class="site-brand etichetta">
				<?php if ( is_front_page() ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>

				<?php $quaderno_description = get_bloginfo( 'description', 'display' ); ?>
				<?php if ( $quaderno_description ) : ?>
					<span class="site-tagline"><span class="etichetta__campo"><?php esc_html_e( 'Materia', 'quaderno' ); ?></span> <span class="etichetta__riga"><span class="etichetta__scritto"><?php echo esc_html( $quaderno_description ); ?></span></span></span>
				<?php endif; ?>
			</div>

			<div class="site-header__right">
				<button class="nav-toggle" aria-expanded="false" aria-controls="primary-menu">
					<?php esc_html_e( 'Menu', 'quaderno' ); ?>
				</button>

				<nav class="main-nav" aria-label="<?php esc_attr_e( 'Menu principale', 'quaderno' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_id'        => 'primary-menu',
							'container'      => '',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>

				<button class="bulb" type="button" aria-label="<?php esc_attr_e( 'Spegni la luce', 'quaderno' ); ?>" title="<?php esc_attr_e( 'Spegni la luce', 'quaderno' ); ?>"
					data-label-off="<?php esc_attr_e( 'Spegni la luce', 'quaderno' ); ?>" data-label-on="<?php esc_attr_e( 'Accendi la luce', 'quaderno' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path class="rays" d="M12 1.6v1.6M4.4 4.6l1.1 1.1M19.6 4.6l-1.1 1.1M1.8 11.5h1.6M20.6 11.5h1.6" stroke-width="1.5" stroke-linecap="round"/>
						<path class="glass" d="M12 5.2a5.6 5.6 0 0 0-3.4 10.05c.6.46.95 1.1.95 1.8v.55h4.9v-.55c0-.7.35-1.34.95-1.8A5.6 5.6 0 0 0 12 5.2z" stroke-width="1.5" stroke-linejoin="round"/>
						<path class="base" d="M9.6 20h4.8M10.4 22.2h3.2" stroke-width="1.5" stroke-linecap="round"/>
					</svg>
				</button>
			</div>
		</div>
	</div>
</header>

<main id="main">
