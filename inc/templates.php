<?php
/**
 * Starter template catalog for Memberlite > Templates.
 *
 * Reads the public template list from the PMPro kit host (new.pmpro.site), the same list
 * the free demo builder and PMPro hosting use. This file only browses: it never downloads
 * or installs a template. Importing is left to Paid Memberships Pro, which can add an
 * Import button to each template card through the `memberlite_template_actions` action.
 *
 * @package Memberlite
 * @since TBD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of the template catalog (a JSON list of templates).
 *
 * @since TBD
 *
 * @return string
 */
function memberlite_templates_catalog_url() {
	/**
	 * Filter the template catalog URL. Screenshots are read from the same folder.
	 *
	 * @since TBD
	 *
	 * @param string $url Catalog URL.
	 */
	return apply_filters( 'memberlite_templates_catalog_url', 'https://new.pmpro.site/kits/templates/index.json' );
}

/**
 * Transient key for the cached catalog, unique to the catalog URL.
 *
 * @since TBD
 *
 * @return string
 */
function memberlite_templates_cache_key() {
	return 'memberlite_templates_' . md5( memberlite_templates_catalog_url() );
}

/**
 * Get the template catalog, cached for 12 hours.
 *
 * @since TBD
 *
 * @return array|WP_Error List of templates sorted by catalog order, or an error if the catalog could not be loaded.
 */
function memberlite_get_templates() {
	$cache_key = memberlite_templates_cache_key();
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return ! empty( $cached['error'] ) ? new WP_Error( 'memberlite_templates_unavailable', $cached['error'] ) : $cached['templates'];
	}

	$templates = memberlite_fetch_templates();
	if ( is_wp_error( $templates ) ) {
		// Remember the failure briefly so a down catalog doesn't slow every page load.
		set_transient( $cache_key, array( 'error' => $templates->get_error_message() ), 15 * MINUTE_IN_SECONDS );
		return $templates;
	}

	set_transient( $cache_key, array( 'templates' => $templates ), 12 * HOUR_IN_SECONDS );
	return $templates;
}

/**
 * Fetch and clean the template catalog.
 *
 * @since TBD
 *
 * @return array|WP_Error
 */
function memberlite_fetch_templates() {
	$url      = memberlite_templates_catalog_url();
	$response = wp_safe_remote_get(
		$url,
		array(
			'timeout'             => 10,
			'limit_response_size' => MB_IN_BYTES,
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}
	if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		/* translators: %d: HTTP status code. */
		return new WP_Error( 'memberlite_templates_http', sprintf( __( 'The template library returned HTTP %d.', 'memberlite' ), (int) wp_remote_retrieve_response_code( $response ) ) );
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) ) {
		return new WP_Error( 'memberlite_templates_json', __( 'The template library sent a response Memberlite could not read.', 'memberlite' ) );
	}

	$image_base = trailingslashit( dirname( $url ) );
	$templates  = array();
	foreach ( $data as $row ) {
		$template = memberlite_clean_template( $row, $image_base );
		if ( $template ) {
			$templates[ $template['slug'] ] = $template;
		}
	}

	if ( empty( $templates ) ) {
		return new WP_Error( 'memberlite_templates_empty', __( 'The template library is empty.', 'memberlite' ) );
	}

	$templates = array_values( $templates );
	usort(
		$templates,
		function ( $a, $b ) {
			return array( $a['order'], $a['name'] ) <=> array( $b['order'], $b['name'] );
		}
	);

	return $templates;
}

/**
 * Keep only the fields the Templates screen uses, sanitized.
 *
 * @since TBD
 *
 * @param mixed  $row        One catalog entry.
 * @param string $image_base Folder the screenshots are served from.
 * @return array|false
 */
function memberlite_clean_template( $row, $image_base ) {
	if ( ! is_array( $row ) || empty( $row['slug'] ) || empty( $row['name'] ) || ! is_string( $row['slug'] ) ) {
		return false;
	}

	$slug = sanitize_title( $row['slug'] );
	if ( $slug !== $row['slug'] ) {
		return false;
	}

	$keys = function ( $list ) {
		return is_array( $list ) ? array_values( array_filter( array_map( 'sanitize_key', array_filter( $list, 'is_string' ) ) ) ) : array();
	};

	// Only offer https preview links.
	$preview = isset( $row['url'] ) && is_string( $row['url'] ) ? esc_url_raw( $row['url'], array( 'https' ) ) : '';

	return array(
		'slug'        => $slug,
		'version'     => isset( $row['version'] ) ? absint( $row['version'] ) : 0,
		'name'        => sanitize_text_field( $row['name'] ),
		'description' => isset( $row['description'] ) && is_string( $row['description'] ) ? sanitize_text_field( $row['description'] ) : '',
		'hub'         => isset( $row['hub'] ) && is_string( $row['hub'] ) ? sanitize_key( $row['hub'] ) : '',
		'features'    => $keys( $row['features'] ?? array() ),
		'addons'      => $keys( $row['addons'] ?? array() ),
		'order'       => isset( $row['order'] ) ? (int) $row['order'] : PHP_INT_MAX,
		'preview_url' => $preview,
		'image_url'   => $image_base . rawurlencode( $slug ) . '.jpg',
	);
}

/**
 * Human-readable names for the use-case hubs templates are grouped by.
 *
 * @since TBD
 *
 * @param string $hub Hub key from the catalog.
 * @return string
 */
function memberlite_template_hub_label( $hub ) {
	$labels = array(
		'associations-nonprofits' => __( 'Associations & Nonprofits', 'memberlite' ),
		'blog-news'               => __( 'Blog & News', 'memberlite' ),
		'communities'             => __( 'Communities', 'memberlite' ),
		'courses-coaching'        => __( 'Courses & Coaching', 'memberlite' ),
		'member-directories'      => __( 'Member Directories', 'memberlite' ),
		'paid-newsletters'        => __( 'Paid Newsletters', 'memberlite' ),
		'podcasting'              => __( 'Podcasting', 'memberlite' ),
		'private-videos'          => __( 'Private Videos', 'memberlite' ),
	);

	return $labels[ $hub ] ?? ucwords( str_replace( '-', ' ', $hub ) );
}

/**
 * Link to try a template as a free demo site on new.pmpro.site.
 *
 * @since TBD
 *
 * @param array $template Template from memberlite_get_templates().
 * @return string
 */
function memberlite_template_demo_url( $template ) {
	$url = add_query_arg(
		array(
			'template'     => $template['slug'],
			'utm_source'   => 'plugin',
			'utm_medium'   => 'memberlite-admin-templates',
			'utm_campaign' => 'starter-templates',
		),
		'https://new.pmpro.site/'
	);

	/**
	 * Filter the "Try it free" demo link for a template.
	 *
	 * @since TBD
	 *
	 * @param string $url      Demo URL.
	 * @param array  $template Template data.
	 */
	return apply_filters( 'memberlite_template_demo_url', $url, $template );
}

/**
 * URL that clears the cached catalog and returns to Memberlite > Templates.
 *
 * @since TBD
 *
 * @return string
 */
function memberlite_templates_refresh_url() {
	return wp_nonce_url( admin_url( 'admin-post.php?action=memberlite_refresh_templates' ), 'memberlite_refresh_templates' );
}

/**
 * Clear the cached catalog (Memberlite > Templates > Refresh List).
 *
 * @since TBD
 */
function memberlite_refresh_templates() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do that.', 'memberlite' ) );
	}
	check_admin_referer( 'memberlite_refresh_templates' );

	delete_transient( memberlite_templates_cache_key() );

	wp_safe_redirect( admin_url( 'admin.php?page=memberlite-templates' ) );
	exit;
}
add_action( 'admin_post_memberlite_refresh_templates', 'memberlite_refresh_templates' );
