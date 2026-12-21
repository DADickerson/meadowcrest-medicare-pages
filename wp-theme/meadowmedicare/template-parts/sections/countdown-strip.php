<?php
/**
 * Section: Countdown Strip
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-xsmall uk-padding uk-flex-middle uk-grid-large uk-padding countdown-strip" style="background-color:#515B69" uk-grid>
	<div class="uk-width-3-5@m">
		<div>
			<?php if ( get_sub_field( 'heading' ) ) : ?><h4 class="uk-margin-remove" style="color: #35BAF2; font-size:1.5em;" data-deadline-text><?php dd_text( 'heading' ); ?>
			</h4><?php endif; ?>
		</div>
	</div>
	<div class="uk-width-expand@m countdown-col">
		<div class="countdown-box" style="background:#333; border-radius:15px; padding:15px 40px; display:inline-block;">
			<div class="uk-flex-middle uk-flex-center uk-grid-small uk-child-width-auto uk-margin-remove" uk-grid>
				<div>
					<span style="font-size:3em; color:#fff; text-transform: uppercase; font-weight: 800; line-height:1em;"><span data-deadline-days>--</span> <span data-deadline-unit><?php dd_text( 'text' ); ?></span></span>
				</div>
				<div>
					<span style="font-size:1.5em; color:#D5B680; text-transform:uppercase; font-weight:800; line-height: .875em;" data-deadline-label><?php dd_text( 'text_2' ); ?></span>
				</div>
			</div>
		</div>
	</div>
</div>
