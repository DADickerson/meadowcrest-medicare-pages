<?php
/**
 * Section: Hero 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-small uk-section-default uk-position-relative lp-hero lp-hero-left" style="background:url('<?php dd_image( 'background_image' ); ?>') center left no-repeat; background-size:cover;">

	<div style="background:rgb(40, 149, 204); height:100%; width:45%;" class="uk-position-z-index uk-position-absolute uk-position-top-right lp-hero-panel lp-panel-right">
		<div style="height:100%; overflow: hidden; position:absolute; top:0; left:calc(80% - 50px); z-index:-1; width:100%; text-align:right;"><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M208.08,0.00 C127.82,65.63 139.10,109.03 200.80,150.00 L0.00,150.00 L0.00,0.00 Z" style="stroke: none; fill: rgb(40, 149, 204);"></path></svg></div>
		<div style="height:100%; overflow: hidden; position:absolute; top:0; left:calc(80% - 0px); z-index:-1; width:100%; text-align:right; opacity:.5"><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M208.08,0.00 C127.82,65.63 139.10,109.03 200.80,150.00 L0.00,150.00 L0.00,0.00 Z" style="stroke: none; fill: rgb(40, 149, 204);"></path></svg></div>
		<div style="background:url('<?php dd_image( 'background_image_2' ); ?>') center center no-repeat; background-size: 100%; width:100%; height:100%; position:absolute; top:0; left:0;"></div>
	</div>

	<div class="uk-container-alt uk-position-relative uk-position-z-index">
		<div class="uk-flex-middle uk-grid-large" uk-grid>

			<div class="uk-width-2-5@m uk-margin-auto-left lp-hero-copy-right">
				<div>
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-light"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<div class="line"></div>
					<div class="uk-text-light uk-text-large uk-margin-small-top">
						<ul class="green-list">
							<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
							<?php endwhile; ?>
						</ul>
					</div>

					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-light"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn uk-button"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				</div>
			</div>
		</div>
	</div>
</div>
