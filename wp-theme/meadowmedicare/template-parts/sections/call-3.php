<?php
/**
 * Section: Call 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="contact" class="uk-section uk-section-default uk-position-relative call-section" style="background:url('<?php dd_image( 'background_image' ); ?>') top right no-repeat; background-size:60%; padding-bottom:200px;">

	<div class="deco-shape" style="position: absolute; top: 0; left: 0; height:40%; width: 80%; overflow: hidden;" ><svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100%; width: 100%;"><path d="M0.00,146.55 C172.12,174.18 110.61,-30.09 288.37,-0.48 L498.87,-4.43 L0.00,0.00 Z" style="stroke: none; fill: rgb(246, 248, 250)"></path></svg>
	</div>

	<div>
		<div class="uk-container-alt uk-position-relative">

			<div class="uk-flex-middle uk-grid-large uk-padding" uk-grid>


				<div  class="uk-width-3-5@m">
					<div class="text-max">
						<div>
							<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove-bottom" style="color: #35BAF2"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
							<h2 class="uk-margin-small-top" style="color: #72849c"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="phone-link"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h2>
							<div class="line-5"></div>
							<?php the_sub_field( 'text' ); ?>
								<p><?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
						</div>
					</div>

				</div>
				<div class="uk-width-2-5@m uk-flex-first">
					<div class="photo-border2">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="900" height="848" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>
