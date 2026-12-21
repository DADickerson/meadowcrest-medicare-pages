<?php
/**
 * Section: Call
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="contact" class="uk-section uk-section-default uk-position-relative call-section" style="background:url('<?php dd_image( 'background_image' ); ?>') top right no-repeat; background-size:60%; padding-bottom:200px;">

	<div class="deco-shape" style="position: absolute; bottom: 0; right: 0; height:20%; width: 80%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M410.26,-5.42 C285.55,31.08 353.83,130.75 231.37,151.47 L500.00,150.00 L500.00,0.00 Z" style="stroke: none; fill: rgb(53, 186, 242)"></path></svg></div>

	<div class="uk-container-alt uk-position-relative">

		<div class="uk-flex-middle uk-grid-large uk-padding" uk-grid>


			<div  class="uk-width-3-5@m">
				<div class="text-max">
					<div>
						<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-remove-bottom" style="color: #35BAF2"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
						<h2 class="uk-margin-small-top" style="color: #72849c"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="phone-link"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h2>
						<div class="line-5"></div>
						<?php the_sub_field( 'text' ); ?>
					</div>
				</div>

			</div>
			<div class="uk-width-2-5@m">
				<div class="photo-border2">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="482" height="528" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>				</div>
			</div>

		</div>


		<div id="appointment" class="form-block uk-width-2-3@m uk-align-center">
			<div class="uk-text-center uk-margin-large-bottom">
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h1 class="uk-text-primary uk-margin-remove-bottom"><?php dd_text( 'heading_2' ); ?></h1><?php endif; ?>
				<?php if ( get_sub_field( 'heading_3' ) ) : ?><h3 class="uk-margin-small-top"><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?>
				<div class="line-4"></div>
			</div>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="lp-form" novalidate>
<?php dd_form_fields(); ?>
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
						<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-center form-req"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
					</div>
					<div class="uk-width-1-1">
						<div class="uk-text-center">
							<button type="submit" class="btn uk-button uk-button-primary">Schedule</button>
						</div>
						<p class="lp-status" role="status" hidden></p>
					</div>
				</div>
			</form>
		</div>


	</div>
</div>
