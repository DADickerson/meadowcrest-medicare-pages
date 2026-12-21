<?php
/**
 * Section: Footer
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="footer lp-footer">
	<div class="uk-container-alt">
		<div class="footer-row">
			<a href="<?php dd_url( 'link_url' ); ?>" uk-scroll title="Back to top"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" width="1109" height="339" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			<div class="footer-call">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="fc-title"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<p class="fc-links"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
		</div>
	</div>
</div>
