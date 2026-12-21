<?php
/**
 * Section: Body 2 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="benefits" class="uk-section uk-section-default uk-position-relative">
	<div class="uk-container-alt">

		<div class="deco-shape" style="position: absolute; top: 0; left: 0; height: 65%; width: 100%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M0.00,141.62 C180.02,148.52 50.79,44.91 260.72,-2.45 L293.45,-59.70 L0.00,0.00 Z" style="stroke: none; fill: #2B96CC;"></path></svg>
		</div>

		<div class="uk-flex-middle uk-grid-large" uk-grid>

			<div class="uk-width-expand@m">
				<div class="photo-border">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="900" height="949" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
			<div class="uk-width-2-3@m">
				<div>
					<div class="uk-text-center">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-center uk-margin-remove-bottom" style="color: #35BAF2"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-center uk-margin-remove-top" style="color: #707070"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
					<div class="line-2"></div>

					<div class="uk-flex-center uk-flex-middle uk-child-width-1-3 uk-margin-top uk-margin-small-bottom uk-container image benefit-grid three" uk-grid>
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-margin-top"><strong><?php if ( get_sub_field( 'text' ) ) : ?><p style="font-size: 65px"><?php dd_text( 'text' ); ?></p><?php endif; ?></strong><?php the_sub_field( 'text_2' ); ?></div>
						<?php endwhile; ?>
					</div>

						<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center" style="color: #35BAF2"><?php dd_text( 'text' ); ?></p><?php endif; ?>
							<p class="uk-text-center"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
					</div>
				</div>

			</div>

		</div>

	</div>
</div>
