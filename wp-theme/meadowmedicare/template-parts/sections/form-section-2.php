<?php
/**
 * Section: Form Section 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-muted uk-position-relative form-section" >
	<div class="deco-shape" style="position: absolute; bottom: 0; right: 0; height:20%; width: 80%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M410.26,-5.42 C285.55,31.08 353.83,130.75 231.37,151.47 L500.00,150.00 L500.00,0.00 Z" style="stroke: none; fill: rgb(53, 186, 242)"></path></svg>
	</div>
	<div>
		<div id="appointment" class="form-block uk-width-2-3@m uk-align-center form-alt">
			<div class="uk-text-center uk-margin-large-bottom">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-primary uk-margin-remove-bottom"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-margin-small-top"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<div class="line-4"></div>
			</div>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="lp-form" novalidate>
<?php dd_form_fields( 'thank-you-v3' ); ?>
				<div class="uk-child-width-1-2@m" uk-grid>
					<div>
						<label class="uk-hidden" for="f-first">First Name</label>
						<input id="f-first" name="first_name" type="text" class="input-line2" placeholder="First Name*" autocomplete="given-name" required />
					</div>
					<div>
						<label class="uk-hidden" for="f-last">Last Name</label>
						<input id="f-last" name="last_name" type="text" class="input-line2" placeholder="Last Name*" autocomplete="family-name" required />
					</div>
					<div>
						<label class="uk-hidden" for="f-email">Email Address</label>
						<input id="f-email" name="email" type="email" class="input-line2" placeholder="Email Address*" autocomplete="email" required />
					</div>
					<div>
						<label class="uk-hidden" for="f-phone">Phone Number</label>
						<input id="f-phone" name="phone" type="tel" class="input-line2" placeholder="Phone Number*" autocomplete="tel" required />
					</div>
					<div class="uk-width-1-1">
						<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center form-req"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					</div>
					<div class="uk-width-1-1">
						<div class="uk-text-center">
							<button type="submit" class="btn-v3 uk-button uk-button-primary">Schedule</button>
						</div>
						<p class="lp-status" role="status" hidden></p>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
