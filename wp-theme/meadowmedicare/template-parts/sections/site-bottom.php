<?php
/**
 * Section: Site Bottom
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="site-bottom">
	<div class="uk-container-alt">
		<?php the_sub_field( 'text' ); ?>
		<p><?php dd_text( 'text_2' ); ?> <span data-current-year><?php dd_text( 'text_3' ); ?></span> &nbsp;<?php dd_text( 'text_4' ); ?> <?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" target="_blank" rel="noopener" class="site-credit"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	</div>
</div>
