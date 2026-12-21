<?php
/**
 * Section: Hero 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-small uk-section-default uk-position-relative lp-hero lp-hero-right lp-hero-light" style="background:url(<?php dd_image( 'background_image' ); ?>) center right no-repeat; background-size:cover;">

	<div style="background:rgb(255, 255, 255); height:100%; width:45%;" class="hero-bg uk-position-z-index uk-position-absolute uk-position-top-left lp-hero-panel">
		<div style="height:100%; overflow: hidden; position:absolute; top:0; left:calc(80% - 50px); z-index:-1; width:120%; text-align:right; opacity:.5"><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 76%;"><path d="M110.04,-1.47 C-2.25,83.39 -1.69,85.37 131.49,150.50 L-3.38,150.50 L-3.38,-0.48 Z" style="stroke: none; fill: rgba(213, 182, 128, .75);"></path></svg></div>
		<div style="height:100%; overflow: hidden; position:absolute; top:0; left:calc(80% - 50px); z-index:-1; width:100%; text-align:right;"><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M208.08,0.00 C127.82,65.63 139.10,109.03 200.80,150.00 L0.00,150.00 L0.00,0.00 Z" style="stroke: none; fill: rgb(255, 255, 255);"></path></svg></div>
		<div style="background:url('<?php dd_image( 'background_image_2' ); ?>') center center no-repeat; background-size: 100%; width:100%; height:100%; position:absolute; top:0; left:0;opacity:.3;"></div>
	</div>

	<div class="uk-container-alt uk-position-relative uk-position-z-index">
		<div class="uk-flex-middle uk-grid-large" uk-grid>

			<div class="uk-width-1-2@m">
				<div>
					<?php if ( get_sub_field( 'heading' ) ) : ?><h3 style="color: #455d90"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
					<div class="line"></div>
					<div class="uk-text-large uk-margin-small-top" style="color: #455d90">
						<ul class="blue-list">
							<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
							<?php endwhile; ?>
						</ul>
					</div>

					<?php if ( get_sub_field( 'text' ) ) : ?><p  style="color: #455d90"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				</div>
			</div>
		</div>
	</div>
</div>
