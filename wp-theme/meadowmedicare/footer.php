<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="footer lp-footer">
	<div class="uk-container-alt">
		<div class="footer-row">
			<a href="<?php dd_url( 'link_url' ); ?>" uk-scroll title="Back to top"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" width="1109" height="339" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			<div class="footer-call">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="fc-title"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="fc-name"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				<p class="fc-links"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					<span class="sep" aria-hidden="true">|</span> <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
			</div>
		</div>
	</div>
</div>

<div class="site-bottom">
	<div class="uk-container-alt">
		<?php the_sub_field( 'text_3' ); ?>
		<p><?php dd_text( 'text_4' ); ?> <span data-current-year><?php dd_text( 'text_5' ); ?></span> &nbsp;<?php dd_text( 'text_6' ); ?> <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" target="_blank" rel="noopener" class="site-credit"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></p>
	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
