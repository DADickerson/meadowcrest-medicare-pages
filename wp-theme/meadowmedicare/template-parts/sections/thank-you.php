<?php
/**
 * Section: Thank You
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-position-relative thanks-section">
	<div style="position: absolute; bottom: 0; left: 0; height: 40%; width: 100%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M322.23,152.47 C475.17,152.47 406.88,11.35 525.40,-2.45 L500.00,150.00 L268.62,151.48 Z" style="stroke: none; fill: #35BAF2;"></path></svg></div>

	<div class="uk-container uk-position-relative">
		<div class="uk-text-center uk-padding">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-small-bottom" style="color: #35BAF2"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			<?php if ( get_sub_field( 'heading_2' ) ) : ?><h4 class="uk-margin-small-top" style="color: #72849c"><?php dd_text( 'heading_2' ); ?></h4><?php endif; ?>
			<div class="line-4"></div>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-padding uk-margin-remove-top intro-text"><?php dd_text( 'text' ); ?></p><?php endif; ?>

			<?php the_sub_field( 'text_2' ); ?>
		</div>

	</div>
</div>
