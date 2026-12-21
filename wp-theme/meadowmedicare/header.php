<?php
/**
 * Page head and site header. Edit the header under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! dd_hide( 'header' ) ) :
	ob_start();
	while ( have_rows( 'header', 'option' ) ) :
		the_row();
		?>
<div class="header uk-background-default" uk-sticky="show-on-up: false">
	<div class="uk-container-alt">
		<div class="header-bar">
			<a href="<?php dd_url( 'link_url' ); ?>" class="header-logo" title="Home"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" width="578" height="176" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			<nav class="header-nav uk-visible@m" aria-label="Main">
				<ul class="nav" uk-scrollspy-nav="closest: li; scroll: true; offset: 100">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</nav>
			<button class="menu-toggle uk-hidden@m" type="button" uk-toggle="target: #mobile-menu" aria-label="Open menu"><span uk-icon="icon: menu; ratio: 1.3"></span></button>
		</div>
	</div>
</div>

<div id="mobile-menu" class="mobile-menu" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="Close menu"></button>
		<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" class="mm-logo" width="220"><?php endif; ?>
		<ul class="uk-nav uk-nav-default">
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
		</ul>
	</div>
</div>


		<?php
	endwhile;
	echo dd_mark_current( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
endif;
?>
