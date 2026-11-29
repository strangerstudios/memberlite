<?php
/**
 * Masthead — default variation.
 * Version: 7.0
 *
 * Handles all contexts: single posts (with byline), singular pages, and archives.
 *
 * @version 7.0
 *
 * @package Memberlite
 */
?>

<?php do_action( 'memberlite_before_masthead' ); ?>

<?php
// Check _memberlite_banner_show meta to determine if the masthead should display.
// $args are passed from the header.php file via get_template_part()
$should_render_masthead    = $args['should_render_masthead'];
$banner_image_url          = memberlite_get_masthead_banner_image_url();
$is_page_masthead_centered = is_singular() && ! is_singular( 'post' ) && get_post_meta( memberlite_get_banner_post_id(), '_memberlite_banner_text_alignment', true ) === 'centered';
$masthead_classes          = $is_page_masthead_centered ? 'masthead text-center': 'masthead';

if ( $should_render_masthead ) { ?>

	<?php do_action( 'memberlite_before_masthead_outer' ); ?>

	<div class="<?php echo esc_attr( $masthead_classes ); ?>">
		<?php if ( $banner_image_url ) { ?>
			<img class="banner-image" src="<?php echo esc_url( $banner_image_url ); ?>" alt="" aria-hidden="true" />
			<div class="masthead-banner">
		<?php } ?>
		<div class="row">
			<div class="medium-<?php echo esc_attr( memberlite_getColumnsRatio( 'masthead' ) ); ?> columns">

				<?php do_action( 'memberlite_before_masthead_inner' ); ?>

				<?php memberlite_get_breadcrumbs(); ?>

				<?php if ( is_singular( 'post' ) ) : ?>

					<div class="masthead-post-byline">
						<?php
							$author_avatar_allowed_html = array(
								'div' => array(
									'class' => array(),
								),
								'img' => array(
									'alt'     => array(),
									'class'   => array(),
									'height'  => array(),
									'loading' => array(),
									'src'     => array(),
									'title'   => array(),
									'width'   => array(),
								),
								'noscript' => array(),
							);
							$author_avatar = memberlite_get_author_avatar( $post->post_author );
							echo empty( $author_avatar ) ? '' : wp_kses( $author_avatar, $author_avatar_allowed_html );
						?>
						<div class="entry-header-content">
							<?php the_title( '<h1 class="entry-title" id="page-title">', '</h1>' ); ?>
							<?php
							$memberlite_get_entry_meta_before = memberlite_get_entry_meta( $post, 'before' );
							if ( ! empty( $memberlite_get_entry_meta_before ) ) {
								?>
								<p class="entry-meta">
									<?php echo Memberlite_Customize::sanitize_text_with_links( $memberlite_get_entry_meta_before ); // WPCS: xss ok. ?>
								</p><!-- .entry-meta -->
								<?php
							}
							?>
						</div> <!-- .entry-header-content -->
					</div>

				<?php else : ?>

					<?php
					$memberlite_banner_post_id = memberlite_get_banner_post_id();
					$memberlite_masthead_title = '';
					if ( empty( $memberlite_banner_post_id ) || ! get_post_meta( $memberlite_banner_post_id, '_memberlite_banner_hide_title', true ) ) {
						$memberlite_masthead_title = memberlite_get_page_title() . memberlite_get_page_description();
						if ( ! empty( $memberlite_banner_post_id ) && 'centered' === get_post_meta( $memberlite_banner_post_id, '_memberlite_banner_text_alignment', true ) ) {
							$memberlite_masthead_title = '<div class="memberlite_elements-masthead-centered">' . $memberlite_masthead_title . '</div>';
						}
					}

					/**
					 * Filters the masthead title area.
					 *
					 * @since 8.0 Receives the default title and description markup instead of an empty string.
					 *
					 * @param string $memberlite_masthead_title Page title and description HTML, or '' when the page hides its title.
					 */
					echo wp_kses_post( apply_filters( 'memberlite_masthead_content', $memberlite_masthead_title ) );
					?>

				<?php endif; ?>

				<?php do_action( 'memberlite_after_masthead_inner' ); ?>

			</div><!--.columns-->
		</div><!-- .row -->
		<?php if ( $banner_image_url ) { ?>
			</div><!--.masthead-banner-->
		<?php } ?>
	</div><!-- .masthead -->

	<?php do_action( 'memberlite_after_masthead_outer' ); ?>

<?php } // End if(). ?>

<?php do_action( 'memberlite_after_masthead' ); ?>
