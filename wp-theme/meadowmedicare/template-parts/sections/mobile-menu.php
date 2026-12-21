<?php
/**
 * Section: Mobile Menu
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="mobile-menu" class="mobile-menu" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="Close menu"></button>
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="mm-logo" width="220"><?php endif; ?>
		<ul class="uk-nav uk-nav-default">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
		</ul>
	</div>
</div>
