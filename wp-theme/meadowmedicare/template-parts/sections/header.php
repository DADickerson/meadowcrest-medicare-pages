<?php
/**
 * Section: Header
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="header uk-background-default" uk-sticky="show-on-up: false">
	<div class="uk-container-alt">
		<div class="header-bar">
			<a href="<?php dd_url( 'link_url' ); ?>" class="header-logo" title="Home"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" width="578" height="176" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			<nav class="header-nav uk-visible@m" aria-label="Main">
				<ul class="nav">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</nav>
			<button class="menu-toggle uk-hidden@m" type="button" uk-toggle="target: #mobile-menu" aria-label="Open menu"><span uk-icon="icon: menu; ratio: 1.3"></span></button>
		</div>
	</div>
</div>
