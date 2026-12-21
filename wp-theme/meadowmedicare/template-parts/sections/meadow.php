<?php
/**
 * Section: Meadow
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="process" class="uk-section uk-section-default uk-position-relative">
	<div class="deco-shape" style="position: absolute; bottom: 0; left: 0; height: 40%; width: 100%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M0,0 C175,0 183.96,153.45 250,150 L0.00,150.00 L0,0 Z" style="stroke: none; fill: #2B96CC;"></path></svg></div>

	<div class="uk-container uk-position-relative">
		<div class="uk-text-center uk-padding">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-small-bottom" style="color: #35BAF2"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			<?php if ( get_sub_field( 'heading_2' ) ) : ?><h4 class="uk-margin-small-top" style="color: #72849c"><?php dd_text( 'heading_2' ); ?></h4><?php endif; ?>
			<div class="line-4"></div>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-padding uk-margin-remove-top intro-text"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			<?php if ( get_sub_field( 'heading_3' ) ) : ?><h3 class="uk-text-center uk-margin-remove-top" style="color: #35BAF2; text-transform:inherit"><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?>
			<br  />
			<div class="uk-grid-match uk-child-width-1-3@m uk-text-center steps-grid" uk-grid>
				<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
					<div class="uk-card uk-card-border uk-card-body uk-text-left step-card">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h4 class="step-head"><?php dd_text( 'heading' ); ?></h4><?php endif; ?>
						<?php the_sub_field( 'text' ); ?>
					</div>
				</div>
				<?php endwhile; ?>
			</div>
			<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		</div>

	</div>
</div>
