<?php
/**
 * Section: Video Block
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-position-relative" style="background:#F6F8FA;">
	<div class="uk-container">
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h4 class="uk-text-center uk-margin-small" style="color: #72849c"><?php dd_text( 'heading' ); ?></h4><?php endif; ?>
			<i><?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-center" style="color: #35BAF2"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?></i>
			<div class="line-3"></div>
				<div class="video-frame">
					<video controls preload="metadata" playsinline>
						<source src="<?php dd_url( 'video_url' ); ?>" type="video/mp4">
					</video>
				</div>
			<?php the_sub_field( 'text' ); ?>
		</div>
	</div>
</div>
