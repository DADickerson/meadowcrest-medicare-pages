<?php
/**
 * Section: Section Dark
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-xsmall uk-padding uk-flex-middle uk-grid-large uk-padding" style="<?php dd_attr( 'style' ); ?>" uk-grid>
	<div class="uk-width-1-1@m">
		<div>
			<?php if ( get_sub_field( 'heading' ) ) : ?><h4 class="uk-margin-remove uk-text-center" style="color: #ffffff; font-size:1.5em;"><?php dd_text( 'heading' ); ?>
			</h4><?php endif; ?>
		</div>
	</div>
</div>
