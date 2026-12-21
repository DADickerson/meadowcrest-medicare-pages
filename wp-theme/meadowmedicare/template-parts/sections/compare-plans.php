<?php
/**
 * Section: Compare Plans
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-text-contrast uk-position-relative compare" style="background:#35BAF2 url('<?php dd_image( 'background_image' ); ?>') top left no-repeat; background-size:40%;">
	<div class="compare-curve" style="position: absolute; top: 0; right: 0; height: 100%; width: 80%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M410.26,-5.42 C285.55,31.08 353.83,130.75 231.37,151.47 L500.00,150.00 L500.00,0.00 Z" style="stroke: none; fill: #F6F8FA;"></path></svg></div>

	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-small-bottom"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-margin-small-top"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>

		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="lp-form guide-form" data-ok="Thanks! The comparison guide will be emailed to you." novalidate>
<?php dd_form_fields(); ?>
			<div class="uk-flex-middle uk-grid-small" uk-grid>
				<div class="uk-width-1-1 uk-width-auto@s">
					<label class="uk-hidden" for="g-email">Email address</label>
					<input id="g-email" name="email" type="email" class="input-line" placeholder="* Email Address" autocomplete="email" required />
				</div>
				<div class="uk-width-1-1 uk-width-auto@s">
					<button type="submit" class="uk-button uk-button-primary btn">Get the Guide</button>
				</div>
			</div>
			<p class="lp-status" role="status" hidden></p>
		</form>
	</div>
</div>
