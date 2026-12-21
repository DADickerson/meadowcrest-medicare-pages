<?php
/**
 * Section: Carrie
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-position-relative quote-section" style="background:url('<?php dd_image( 'background_image' ); ?>') center right no-repeat; background-size:80%;">
	<div style="background:rgb(40, 149, 204); height:100%; width:36.5%;" class="uk-position-absolute uk-position-top-left quote-panel">
		<div style="height:100%; overflow: hidden; position:absolute; top:0; left:calc(100% - 50px); width:100%; text-align:right;"><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M208.08,0.00 C127.82,65.63 139.10,109.03 200.80,150.00 L0.00,150.00 L0.00,0.00 Z" style="stroke: none; fill: rgb(40, 149, 204);"></path></svg></div>
		<div style="height:100%; overflow: hidden; position:absolute; top:0; left:calc(100% - 0px); width:100%; text-align:right; opacity:.5"><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M208.08,0.00 C127.82,65.63 139.10,109.03 200.80,150.00 L0.00,150.00 L0.00,0.00 Z" style="stroke: none; fill: rgb(40, 149, 204);"></path></svg></div>
		<div style="background:url('<?php dd_image( 'background_image_2' ); ?>') top center no-repeat; background-size:80%; width:100%; height:100%; position:absolute; top:0; left:0;"></div>
	</div>

	<div class="uk-container-alt uk-position-relative">

		<div class="uk-flex-middle uk-grid-large" uk-grid>

			<div class="uk-width-2-5@m">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-light uk-text-center uk-margin-remove-bottom"><?php dd_text( 'text' ); ?></p><?php endif; ?>

				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-light uk-text-center uk-margin-remove-top w800"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>

				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-width-3-5 uk-align-center" width="684" height="109" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>

				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-light uk-text-center"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>

				<p class="uk-text-center"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn uk-button"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
		</div>

	</div>
</div>
