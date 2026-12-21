<?php
/**
 * Section: Body 2 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="benefits" class="uk-section uk-section-default uk-position-relative">
	<div class="uk-container-alt">

		<div class="deco-shape" style="position: absolute; top: 0; right: 0; height:60%; width: 100%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M281.60,-0.48 C33.29,36.02 182.28,77.47 21.44,141.62 L-7.34,142.60 L-3.38,-0.48 Z" style="stroke: none; fill: rgb(69, 93, 144)"></path></svg>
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
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-center uk-margin-remove-bottom why" style="color: #35BAF2"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-center uk-margin-remove-top why" style="color: #707070"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
					<div class="line-2"></div>

					<div class="uk-flex-center uk-flex-middle uk-child-width-1-3 uk-margin-top uk-margin-small-bottom uk-container image benefit-grid three" uk-grid>
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-margin-top"><strong><?php if ( get_sub_field( 'text' ) ) : ?><p style="font-size: 65px"><?php dd_text( 'text' ); ?></p><?php endif; ?></strong><?php the_sub_field( 'text_2' ); ?></div>
						<?php endwhile; ?>
					</div>

						<?php if ( get_sub_field( 'text' ) ) : ?><p style="color: #455d90"><?php dd_text( 'text' ); ?></p><?php endif; ?>
							<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
					</div>
				</div>

			</div>

		</div>

	</div>
</div>
