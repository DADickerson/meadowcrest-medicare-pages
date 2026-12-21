<?php
/**
 * Section: Body 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="benefits" class="uk-section uk-section-default uk-position-relative">
	<div class="uk-container-alt">

		<div class="uk-flex-middle uk-grid-large" uk-grid>

			<div class="uk-width-expand@m">
				<div class="photo-border">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="873" height="1335" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
			<div class="uk-width-2-3@m">
				<div>
					<div class="uk-text-center">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-center uk-margin-remove-bottom" style="color: #35BAF2"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-center uk-margin-remove-top" style="color: #707070"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
					<div class="line-2"></div>

					<div class="uk-flex-center uk-flex-middle uk-child-width-1-3@m uk-child-width-1-2 uk-margin-top uk-margin-small-bottom uk-container image benefit-grid" uk-grid>
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-margin-top"><strong><?php if ( get_sub_field( 'text' ) ) : ?><p style="font-size: 65px"><?php dd_text( 'text' ); ?></p><?php endif; ?></strong><?php the_sub_field( 'text_2' ); ?></div>
						<?php endwhile; ?>
						<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?><?php the_sub_field( 'text' ); ?></div>
						<?php endwhile; ?>
						<div class="uk-margin-remove-top"><?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" width="74" height="55" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?><?php the_sub_field( 'text' ); ?></div>
						</div>
					</div>

						<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-center" style="color: #35BAF2"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
							<p class="uk-text-center"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
					</div>
				</div>

		</div>

	</div>
</div>
