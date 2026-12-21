<?php
/**
 * Section: Meadow 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="process" class="uk-section uk-section-muted uk-position-relative">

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
			<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="<?php dd_attr( 'css_class' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		</div>

	</div>
</div>
