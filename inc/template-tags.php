<?php
/**
 * Custom template tags for this theme.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Memberlite
 */

if ( ! function_exists( 'memberlite_the_custom_logo' ) ) :
	/**
	 * Displays the optional custom logo.
	 */
	function memberlite_the_custom_logo() {
		if ( function_exists( 'the_custom_logo' ) ) {
			the_custom_logo();
		}
	}
endif;

/**
 * Returns the site title based on whether we're on the front page.
 *
 * @since 7.0
 * @since 8.0.1 Use an h1 on the front page and a span elsewhere, filterable via memberlite_site_title_tag.
 * @return string The HTML for the site title
 */
if ( ! function_exists( 'memberlite_output_site_title' ) ) {
	function memberlite_output_site_title(): string {
		$site_url      = esc_url( home_url( '/' ) );
		$site_name     = esc_html( get_bloginfo( 'name' ) );
		$is_front_page = is_front_page();
		$default_tag   = $is_front_page ? 'h1' : 'span';

		/**
		 * Filters the HTML tag used to wrap the site title in the theme header.
		 *
		 * Return 'span' to keep the site title out of the heading outline, for example
		 * on a front page whose content opens with its own h1.
		 *
		 * @since 8.0.1
		 *
		 * @param string $tag           The HTML tag: h1-h6, p, span, or div. Default 'h1' on the front page, 'span' elsewhere.
		 * @param bool   $is_front_page Whether the current page is the front page.
		 */
		$tag = apply_filters( 'memberlite_site_title_tag', $default_tag, $is_front_page );
		if ( ! in_array( $tag, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span', 'div' ), true ) ) {
			$tag = $default_tag;
		}

		if ( $is_front_page ) {
			return '<' . $tag . ' class="site-title">' . $site_name . '</' . $tag . '>';
		}

		return '<' . $tag . ' class="site-title"><a href="' . $site_url . '" rel="home">' . $site_name . '</a></' . $tag . '>';
	}
}

/**
 * Returns true if there is content to show in the header right area (meta login, widgets, or action content).
 *
 * @since 7.0
 * @return bool Whether to show the header right area.
 */
if ( ! function_exists( 'memberlite_should_show_header_right' ) ) {
	function memberlite_should_show_header_right(): bool {
		$meta_login  = get_theme_mod( 'meta_login', false );
		$has_content = has_action( 'memberlite_after_member_info' ) || ! empty( $meta_login ) || is_active_sidebar( 'sidebar-3' );

		return apply_filters( 'memberlite_show_header_right', $has_content );
	}
}

/**
 * Returns true if the meta login content is active.
 *
 * @since 7.0
 * @return bool The value of the meta login setting.
 */
if ( ! function_exists( 'memberlite_is_meta_login_active' ) ) {
	function memberlite_is_meta_login_active(): bool {
		return get_theme_mod( 'meta_login', false );
	}
}

if ( ! function_exists( 'memberlite_paging_nav' ) ) :
	/**
	 * Display navigation to next/previous set of posts when applicable.
	 */
	function memberlite_paging_nav() {
		// Don't print empty markup if there's only one page.
		if ( $GLOBALS['wp_query']->max_num_pages < 2 ) {
			return;
		}
		?>
		<nav class="navigation paging-navigation" aria-label="<?php esc_attr_e( 'Posts', 'memberlite' ); ?>">
			<h2 class="screen-reader-text"><?php esc_html_e( 'Posts navigation', 'memberlite' ); ?></h2>
			<div class="nav-links">

				<?php if ( get_next_posts_link() ) : ?>
				<div class="nav-previous"><?php next_posts_link( esc_html__( 'Older posts', 'memberlite' ) ); ?></div>
				<?php endif; ?>

				<?php if ( get_previous_posts_link() ) : ?>
				<div class="nav-next"><?php previous_posts_link( esc_html__( 'Newer posts', 'memberlite' ) ); ?></div>
				<?php endif; ?>

			</div><!-- .nav-links -->
		</nav><!-- .navigation -->
	<?php
	}
endif;

if ( ! function_exists( 'memberlite_post_nav' ) ) :
	/**
	 * Display navigation to next/previous post when applicable.
	 */
	function memberlite_post_nav() {
		// Return early if this post is set to hide the navigation.
		if ( get_post_meta( get_the_ID(), '_memberlite_hide_page_nav', true ) ) {
			return;
		}

		$previous = ( is_attachment() ) ? get_post( get_post()->post_parent ) : get_adjacent_post( false, '', true );
		$next     = get_adjacent_post( false, '', false );

		if ( ! $next && ! $previous ) {
			return;
		} ?>
		<nav class="navigation post-navigation" aria-label="<?php esc_attr_e( 'Posts', 'memberlite' ); ?>">
			<h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'memberlite' ); ?></h2>
			<div class="nav-links">
				<?php
				/* translators: Hidden accessibility text. */
				previous_post_link( '<div class="nav-previous">%link</div>', '<span class="screen-reader-text">' . esc_html__( 'Previous post:', 'memberlite' ) . ' </span>%title' );
				/* translators: Hidden accessibility text. */
				next_post_link( '<div class="nav-next">%link</div>', '<span class="screen-reader-text">' . esc_html__( 'Next post:', 'memberlite' ) . ' </span>%title' );
				?>
			</div><!-- .nav-links -->
		</nav><!-- .navigation -->
		<?php
	}
endif;

if ( ! function_exists( 'memberlite_page_nav' ) ) :
	/**
	 * Display navigation to next/previous page when applicable.
	 */
	function memberlite_page_nav() {
		global $post;

		// Return early if the global theme setting is disabled.
		if ( ! (bool) get_theme_mod( 'memberlite_page_nav', 1 ) ) {
			return;
		}

		$post_type_object = get_post_type_object( get_post_type( $post ) );
		if ( empty( $post_type_object ) ) {
			return;
		}

		// Return early if this page is set to hide the navigation.
		if ( get_post_meta( $post->ID, '_memberlite_hide_page_nav', true ) ) {
			return;
		}

		// check if subpage
		if ( ! empty( $post->post_parent ) ) {
			$post_ancestors = get_post_ancestors( $post );
			$child_of       = end( $post_ancestors );
		} else {
			$child_of = $post->ID;
		}

		if ( empty( $child_of ) ) {
			return;
		}

		// build array of page ids for navigation
		$allpages = get_pages( 'child_of=' . $child_of . '&sort_column=menu_order&sort_order=asc' );

		$pages   = array();
		$pages[] = $child_of;
		foreach ( $allpages as $page ) {
			$pages[] += $page->ID;
		}

		// figure out prev and next page IDs
		$current = array_search( $post->ID, $pages );

		$previousID = ! empty( $pages[ $current - 1 ] ) ? $pages[ $current - 1 ] : false;
		$nextID     = ! empty( $pages[ $current + 1 ] ) ? $pages[ $current + 1 ] : false;

		if ( empty( $nextID ) && empty( $previousID ) ) {
			return;
		}

		?>
		<nav class="navigation page-navigation" aria-label="<?php esc_attr_e( 'Pages', 'memberlite' ); ?>">
			<h2 class="screen-reader-text"><?php esc_html_e( 'Page navigation', 'memberlite' ); ?></h2>
			<div class="nav-links">
				<?php
				if ( ! empty( $previousID ) && ( $previousID != $post->ID ) ) {
					/* translators: Hidden accessibility text. */
					echo '<div class="nav-previous"><a href="' . esc_url( get_permalink( $previousID ) ) . '" rel="prev"><span class="screen-reader-text">' . esc_html__( 'Previous page:', 'memberlite' ) . ' </span>' . esc_html( get_the_title( $previousID ) ) . '</a></div>';
				}

				if ( ! empty( $nextID ) && ( $nextID != $post->ID ) ) {
					/* translators: Hidden accessibility text. */
					echo '<div class="nav-next"><a href="' . esc_url( get_permalink( $nextID ) ) . '" rel="next"><span class="screen-reader-text">' . esc_html__( 'Next page:', 'memberlite' ) . ' </span>' . esc_html( get_the_title( $nextID ) ) . '</a></div>';
				}
				?>
			</div><!-- .nav-links -->
		</nav><!-- .navigation -->
		<?php
	}
endif;

/**
 * Prints HTML with meta information based on theme setting Post Entry Meta (before or after) in customizer.
 */
function memberlite_get_entry_meta( $post = null, $location = 'before' ) {
	global $memberlite_defaults;

	if ( empty( $post ) ) {
		global $post;
	}

	$meta = get_theme_mod( 'posts_entry_meta_' . $location, $memberlite_defaults[ 'posts_entry_meta_' . $location ] );
	$meta = apply_filters( 'memberlite_get_entry_meta', $meta, $post, $location );
	$meta = memberlite_parse_tags( $meta, $post );

	return $meta;
}


/**
 * Function to return the author avatar for display on posts.
 *
 */
function memberlite_get_author_avatar( $author_id ) {
	/**
	 * Filter to hide avatars in the post entry header.
	 *
	 * @param $memberlite_show_author_avatar mixed Show avatars in the header for specific post types or hide everywhere.
	 *
	 * @return $memberlite_show_author_avatar mixed The post types or a bool value to show avatars.
	 */
	$memberlite_show_author_avatar = apply_filters( 'memberlite_show_author_avatar', array( 'post' ) );

	// Bail if false.
	if ( empty( $memberlite_show_author_avatar ) ) {
		return;
	}

	// Show avatars if always set or for a specific post type.
	if ( ! empty( $memberlite_show_author_avatar ) ) {
		if ( is_array( $memberlite_show_author_avatar ) && ! in_array( get_post_type(), $memberlite_show_author_avatar ) ) {
			// Set to false if this post_type should not show avatars.
			$memberlite_show_author_avatar = false;
		}
	}

	// The return variable
	$memberlite_author_avatar = '';

	// If we get here, we know it is either true or set for this post type.
	if ( ! empty( $memberlite_show_author_avatar ) ) :
		$memberlite_avatar_size = apply_filters( 'memberlite_avatar_size', 80 );
		$memberlite_author_avatar = '<div class="post_author_avatar">' . get_avatar( $author_id, $memberlite_avatar_size, '', get_the_author_meta( 'display_name', $author_id ) ) . '</div>';
	endif;

	return $memberlite_author_avatar;
}

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function memberlite_categorized_blog() {
	if ( false === ( $all_the_cool_cats = get_transient( 'memberlite_categories' ) ) ) {
		// Create an array of all the categories that are attached to posts.
		$all_the_cool_cats = get_categories(
			array(
				'fields'     => 'ids',
				'hide_empty' => 1,

				// We only need to know if there is more than one category.
				'number'     => 2,
			)
		);

		// Count the number of categories that are attached to the posts.
		$all_the_cool_cats = count( $all_the_cool_cats );

		set_transient( 'memberlite_categories', $all_the_cool_cats );
	}

	if ( $all_the_cool_cats > 1 ) {
		// This blog has more than 1 category so memberlite_categorized_blog should return true.
		return true;
	} else {
		// This blog has only 1 category so memberlite_categorized_blog should return false.
		return false;
	}
}

/**
 * Flush out the transients used in memberlite_categorized_blog.
 */
function memberlite_category_transient_flusher() {
	// Like, beat it. Dig?
	delete_transient( 'memberlite_categories' );
}
add_action( 'edit_category', 'memberlite_category_transient_flusher' );
add_action( 'save_post', 'memberlite_category_transient_flusher' );
