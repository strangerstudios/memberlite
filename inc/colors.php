<?php
/**
 * Memberlite Colors and Color Scheme Definitions
 *
 * @package Memberlite
 *
 * @since 7.0
 */

/**
 * Get the canonical mapping of Memberlite color setting keys to WordPress preset and theme-specific slugs.
 *
 * This is the single source of truth for how Memberlite's color setting keys
 * (theme_mod keys) map to the:
 * - slugs used in the editor color palette (--wp--preset--color--{slug} CSS custom properties
 * - theme-specific CSS variable names (--memberlite--color--{css_var})
 * - human-readable labels for use in the customizer UI.
 *
 * Note: Some slugs don't match the setting key pattern due to legacy naming in
 * the editor color palette that we must continue to support.
 *
 * @since 7.0
 * @return array Associative array keyed by setting key, each value containing 'slug', 'label'.
 */
function memberlite_get_color_preset_map(): array {
	return array(
		'color_primary' => array(
			'slug'    => 'color-primary',
			'css_var' => 'primary',
			'label'   => __( 'Primary', 'memberlite' ),
		),
		'color_secondary' => array(
			'slug'    => 'color-secondary',
			'css_var' => 'secondary',
			'label'   => __( 'Secondary', 'memberlite' ),
		),
		'color_action' => array(
			'slug'    => 'color-action',
			'css_var' => 'action',
			'label'   => __( 'Action', 'memberlite' ),
		),
		'bgcolor_site_navigation' => array(
			'slug'    => 'site-navigation-background',
			'css_var' => 'site-navigation-background',
			'label'   => __( 'Site Navigation Background', 'memberlite' ),
		),
		'color_site_navigation' => array(
			'slug'    => 'site-navigation-link',
			'css_var' => 'site-navigation',
			'label'   => __( 'Site Navigation', 'memberlite' ),
		),
		'color_button' => array(
			'slug'    => 'buttons',
			'css_var' => 'button',
			'label'   => __( 'Buttons', 'memberlite' ),
		),
		'color_borders' => array(
			'slug'    => 'borders',
			'css_var' => 'borders',
			'label'   => __( 'Borders', 'memberlite' ),
		),
		'color_text' => array(
			'slug'    => 'body-text',
			'css_var' => 'text',
			'label'   => __( 'Text', 'memberlite' ),
		),
		'background_color' => array(
			'slug'    => 'base',
			'css_var' => 'site-background',
			'label'   => __( 'Site Background', 'memberlite' ),
		),
		'color_link' => array(
			'slug'    => 'memberlite-links',
			'css_var' => 'link',
			'label'   => __( 'Links', 'memberlite' ),
		),
		'color_meta_link' => array(
			'slug'    => 'meta-link',
			'css_var' => 'meta-link',
			'label'   => __( 'Meta Links', 'memberlite' ),
		),
		'header_textcolor' => array(
			'slug'    => 'header-textcolor',
			'css_var' => 'header-text',
			'label'   => __( 'Header Text', 'memberlite' ),
		),
		'bgcolor_header' => array(
			'slug'    => 'bgcolor-header',
			'css_var' => 'header-background',
			'label'   => __( 'Header Background', 'memberlite' ),
		),
		'bgcolor_page_masthead' => array(
			'slug'    => 'page-masthead-bg',
			'css_var' => 'page-masthead-background',
			'label'   => __( 'Page Masthead Background', 'memberlite' ),
		),
		'color_page_masthead' => array(
			'slug'    => 'page-masthead-text',
			'css_var' => 'page-masthead',
			'label'   => __( 'Page Masthead', 'memberlite' ),
		),
		'bgcolor_footer_widgets' => array(
			'slug'    => 'footer-widgets-bg',
			'css_var' => 'footer-widgets-background',
			'label'   => __( 'Footer Widgets Background', 'memberlite' ),
		),
		'color_footer_widgets' => array(
			'slug'    => 'footer-widgets-text',
			'css_var' => 'footer-widgets',
			'label'   => __( 'Footer Widgets', 'memberlite' ),
		),
	);
}

/**
 * Get the 17 color setting keys used by the theme.
 *
 * @since 7.0
 * @return array List of color setting keys.
 */
function memberlite_get_color_setting_keys(): array {
	return array_keys( memberlite_get_color_preset_map() );
}

/**
 * Get color preset slugs keyed by setting key.
 *
 * Builds a simplified version of the preset map for JS localization.
 *
 * @since 7.0
 * @return array Associative array of setting_key => slug.
 */
function memberlite_get_color_preset_slugs(): array {
	$preset_map   = memberlite_get_color_preset_map();
	$preset_slugs = array();
	foreach ( $preset_map as $key => $entry ) {
		$preset_slugs[ $key ] = $entry['slug'];
	}
	return $preset_slugs;
}

/**
 * Get color CSS variable suffixes keyed by setting key.
 *
 * Used to localize the css_var values to JS so the customizer
 * live preview can build --memberlite-color-{css_var} dynamically.
 *
 * @since 7.0
 * @return array Associative array of setting_key => css_var.
 */
function memberlite_get_color_css_vars(): array {
	$preset_map = memberlite_get_color_preset_map();
	$css_vars   = array();
	foreach ( $preset_map as $key => $entry ) {
		$css_vars[ $key ] = $entry['css_var'];
	}
	return $css_vars;
}

/**
 * Default color scheme (2026)
 *
 * Clean, professional look with navy primary.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_default_colors(): array {
	return array(
		'header_textcolor'        => '011935',
		'background_color'        => 'ffffff',
		'bgcolor_header'          => 'ffffff',
		'bgcolor_site_navigation' => 'ffffff',
		'color_site_navigation'   => '222222',
		'color_text'              => '222222',
		'color_link'              => '011935',
		'color_meta_link'         => '011935',
		'color_primary'           => '011935',
		'color_secondary'         => '00a59d',
		'color_action'            => 'bb5b02',
		'color_button'            => '3c4b5a',
		'bgcolor_page_masthead'   => '011935',
		'color_page_masthead'     => 'ffffff',
		'bgcolor_footer_widgets'  => 'f9fafb',
		'color_footer_widgets'    => '222222',
		'color_borders'           => 'e0e0e0',
	);
}

/**
 * Evergreen color scheme
 *
 * Rich forest greens with a vibrant pink accent.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_evergreen_colors(): array {
	return array(
		'header_textcolor'        => '174b49',
		'background_color'        => 'f9fafb',
		'bgcolor_header'          => 'f9fafb',
		'bgcolor_site_navigation' => 'f9fafb',
		'color_site_navigation'   => '0f0f0f',
		'color_text'              => '0f0f0f',
		'color_link'              => '174b49',
		'color_meta_link'         => '174b49',
		'color_primary'           => '174b49',
		'color_secondary'         => '2e7061',
		'color_action'            => 'c9265a',
		'color_button'            => '174b49',
		'bgcolor_page_masthead'   => '174b49',
		'color_page_masthead'     => 'ffffff',
		'bgcolor_footer_widgets'  => '174b49',
		'color_footer_widgets'    => 'ffffff',
		'color_borders'           => 'e0e0e0',
	);
}

/**
 * Seaside Linen color scheme
 *
 * Soft linen background with deep blue, teal, and rust accents.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_seaside_linen_colors(): array {
	return array(
		'header_textcolor'        => '1f3a4a',
		'background_color'        => 'edeae6',
		'bgcolor_header'          => 'edeae6',
		'bgcolor_site_navigation' => 'edeae6',
		'color_site_navigation'   => '25292b',
		'color_text'              => '25292b',
		'color_link'              => '1f3a4a',
		'color_meta_link'         => '1f3a4a',
		'color_primary'           => '1f3a4a',
		'color_secondary'         => '07646b',
		'color_action'            => 'b5451f',
		'color_button'            => '1f3a4a',
		'bgcolor_page_masthead'   => '1f3a4a',
		'color_page_masthead'     => 'ffffff',
		'bgcolor_footer_widgets'  => 'edeae6',
		'color_footer_widgets'    => '25292b',
		'color_borders'           => 'cccab8',
	);
}

/**
 * Deep Harbor color scheme
 *
 * Cool blue tones with sage green accent.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_deep_harbor_colors(): array {
	return array(
		'header_textcolor'        => '2a2f36',
		'background_color'        => 'f7f9fc',
		'bgcolor_header'          => 'f7f9fc',
		'bgcolor_site_navigation' => 'f7f9fc',
		'color_site_navigation'   => '2a2f36',
		'color_text'              => '2a2f36',
		'color_link'              => '1f3a5f',
		'color_meta_link'         => '2b5784',
		'color_primary'           => '1f3a5f',
		'color_secondary'         => '2b5784',
		'color_action'            => '455f51',
		'color_button'            => '1f3a5f',
		'bgcolor_page_masthead'   => '1f3a5f',
		'color_page_masthead'     => 'f7f9fc',
		'bgcolor_footer_widgets'  => 'f7f9fc',
		'color_footer_widgets'    => '2a2f36',
		'color_borders'           => 'e0e0e0',
	);
}

/**
 * Midnight Violet color scheme
 *
 * Dark mode with purple and sky blue accents.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_midnight_violet_colors(): array {
	return array(
		'header_textcolor'        => 'f2f2f3',
		'background_color'        => '0b0b0d',
		'bgcolor_header'          => '0b0b0d',
		'bgcolor_site_navigation' => '1c1d21',
		'color_site_navigation'   => 'f2f2f3',
		'color_text'              => 'f2f2f3',
		'color_link'              => 'a483ff',
		'color_meta_link'         => '9a9aa0',
		'color_primary'           => 'a483ff',
		'color_secondary'         => '9a9aa0',
		'color_action'            => '9becff',
		'color_button'            => 'a483ff',
		'bgcolor_page_masthead'   => '1c1d21',
		'color_page_masthead'     => 'f2f2f3',
		'bgcolor_footer_widgets'  => '1c1d21',
		'color_footer_widgets'    => 'f2f2f3',
		'color_borders'           => '434347',
	);
}

/**
 * Cocoa Ash color scheme
 *
 * Warm browns with orange and olive green accents.
 *
 * @since 7.0.1
 * @return array 17-color associative array.
 */
function memberlite_get_cocoa_ash_colors(): array {
	return array(
		'header_textcolor'        => 'ffffff',
		'background_color'        => '1f1b18',
		'bgcolor_header'          => '1f1b18',
		'bgcolor_site_navigation' => '45403c',
		'color_site_navigation'   => 'ffffff',
		'color_text'              => 'ffffff',
		'color_link'              => 'ffffff',
		'color_meta_link'         => 'ddd7cf',
		'color_primary'           => 'ffa951',
		'color_secondary'         => '5a5653',
		'color_action'            => '9aab78',
		'color_button'            => 'ffa951',
		'bgcolor_page_masthead'   => 'cfc9c1',
		'color_page_masthead'     => '1f1b18',
		'bgcolor_footer_widgets'  => '2e2623',
		'color_footer_widgets'    => 'ffffff',
		'color_borders'           => '635c56',
	);
}

/**
 * Gotham color scheme
 *
 * Dark blues with peach and powder blue accents.
 *
 * @since 7.0.1
 * @return array 17-color associative array.
 */
function memberlite_get_gotham_colors(): array {
	return array(
		'header_textcolor'        => 'ffffff',
		'background_color'        => '191b1f',
		'bgcolor_header'          => '191b1f',
		'bgcolor_site_navigation' => '292b31',
		'color_site_navigation'   => 'ffffff',
		'color_text'              => 'ffffff',
		'color_link'              => 'e9d5cd',
		'color_meta_link'         => 'ffffff',
		'color_primary'           => 'dbc9c1',
		'color_secondary'         => '69666f',
		'color_action'            => 'a8daff',
		'color_button'            => 'e7b39e',
		'bgcolor_page_masthead'   => 'e9d5cd',
		'color_page_masthead'     => '191b1f',
		'bgcolor_footer_widgets'  => 'c3b2ad',
		'color_footer_widgets'    => '191b1f',
		'color_borders'           => '40444d',
	);
}

/**
 * Soft Spruce color scheme
 *
 * Clean grays and greens with a burnt amber accent.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_soft_spruce_colors(): array {
	return array(
		'header_textcolor'        => '2b2e2d',
		'background_color'        => 'ffffff',
		'bgcolor_header'          => 'ffffff',
		'bgcolor_site_navigation' => 'f5f7f6',
		'color_site_navigation'   => '2b2e2d',
		'color_text'              => '2b2e2d',
		'color_link'              => '0b603a',
		'color_meta_link'         => '555858',
		'color_primary'           => '0b603a',
		'color_secondary'         => '555858',
		'color_action'            => 'c77212',
		'color_button'            => '0b603a',
		'bgcolor_page_masthead'   => 'f5f7f6',
		'color_page_masthead'     => '2b2e2d',
		'bgcolor_footer_widgets'  => 'f5f7f6',
		'color_footer_widgets'    => '2b2e2d',
		'color_borders'           => 'e3e6e4',
	);
}

/**
 * Iron Ember color scheme
 *
 * Dark charcoal with rust orange accent.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_iron_ember_colors(): array {
	return array(
		'header_textcolor'        => '1f252b',
		'background_color'        => 'f6f7f6',
		'bgcolor_header'          => 'f6f7f6',
		'bgcolor_site_navigation' => 'e9ecea',
		'color_site_navigation'   => '1f252b',
		'color_text'              => '1f252b',
		'color_link'              => '1f252b',
		'color_meta_link'         => '4a5a6a',
		'color_primary'           => '1f252b',
		'color_secondary'         => '4a5a6a',
		'color_action'            => 'c84f1a',
		'color_button'            => '1f252b',
		'bgcolor_page_masthead'   => '1f252b',
		'color_page_masthead'     => 'ffffff',
		'bgcolor_footer_widgets'  => '1f252b',
		'color_footer_widgets'    => 'ffffff',
		'color_borders'           => 'e0e0e0',
	);
}

/**
 * Slate Harbor color scheme
 *
 * Deep navy with teal and sage green accents.
 *
 * @since 7.0
 * @return array 17-color associative array.
 */
function memberlite_get_slate_harbor_colors(): array {
	return array(
		'header_textcolor'        => '0b1233',
		'background_color'        => 'ffffff',
		'bgcolor_header'          => 'ffffff',
		'bgcolor_site_navigation' => 'eef2f6',
		'color_site_navigation'   => '0b1233',
		'color_text'              => '111827',
		'color_link'              => '0b1233',
		'color_meta_link'         => '0f6e7a',
		'color_primary'           => '0b1233',
		'color_secondary'         => '0f6e7a',
		'color_action'            => '5a7d6d',
		'color_button'            => '0b1233',
		'bgcolor_page_masthead'   => '0b1233',
		'color_page_masthead'     => 'ffffff',
		'bgcolor_footer_widgets'  => '0b1233',
		'color_footer_widgets'    => 'ffffff',
		'color_borders'           => 'e4e9f0',
	);
}

/**
 * Neon Indigo color scheme
 *
 * Deep indigo dark mode with neon cyan and magenta accents.
 *
 * @since 8.0
 * @return array 17-color associative array.
 */
function memberlite_get_neon_indigo_colors(): array {
	return array(
		'header_textcolor'        => 'f5f5ff',
		'background_color'        => '0b0b2e',
		'bgcolor_header'          => '0b0b2e',
		'bgcolor_site_navigation' => '14143f',
		'color_site_navigation'   => 'f5f5ff',
		'color_text'              => 'f5f5ff',
		'color_link'              => '3ee9e0',
		'color_meta_link'         => 'ff3fa4',
		'color_primary'           => '3ee9e0',
		'color_secondary'         => '6f5fa8',
		'color_action'            => 'ff3fa4',
		'color_button'            => '3ee9e0',
		'bgcolor_page_masthead'   => '14143f',
		'color_page_masthead'     => 'f5f5ff',
		'bgcolor_footer_widgets'  => '14143f',
		'color_footer_widgets'    => 'f5f5ff',
		'color_borders'           => '2e2e5c',
	);
}

/**
 * Cobalt Current color scheme
 *
 * Deep navy dark mode with cobalt blue, lime green buttons, and an amber accent.
 *
 * @since 8.0
 * @return array 17-color associative array.
 */
function memberlite_get_cobalt_current_colors(): array {
	return array(
		'header_textcolor'        => 'ffffff',
		'background_color'        => '0a1628',
		'bgcolor_header'          => '0a1628',
		'bgcolor_site_navigation' => '101f36',
		'color_site_navigation'   => 'ffffff',
		'color_text'              => 'e7edf5',
		'color_link'              => '8ab4f8',
		'color_meta_link'         => '9fb3c8',
		'color_primary'           => '2faffb',
		'color_secondary'         => '7c94ad',
		'color_action'            => 'f5a623',
		'color_button'            => '7ed321',
		'bgcolor_page_masthead'   => '060d18',
		'color_page_masthead'     => 'ffffff',
		'bgcolor_footer_widgets'  => '0a1628',
		'color_footer_widgets'    => 'ffffff',
		'color_borders'           => '24344a',
	);
}

/**
 * Rosewood color scheme
 *
 * Soft blush pink and rosewood tones on a white site background.
 *
 * @since 8.0
 * @return array 17-color associative array.
 */
function memberlite_get_rosewood_colors(): array {
	return array(
		'header_textcolor'        => '4d4a47',
		'background_color'        => 'ffffff',
		'bgcolor_header'          => 'ffffff',
		'bgcolor_site_navigation' => 'ffffff',
		'color_site_navigation'   => '4d4a47',
		'color_text'              => '4d4a47',
		'color_link'              => '8d5d5d',
		'color_meta_link'         => '82695f',
		'color_primary'           => '9c5555',
		'color_secondary'         => '82695f',
		'color_action'            => 'a63f62',
		'color_button'            => '8d5d5d',
		'bgcolor_page_masthead'   => '8d5d5d',
		'color_page_masthead'     => 'ffffff',
		'bgcolor_footer_widgets'  => 'fcf2f0',
		'color_footer_widgets'    => '534f4d',
		'color_borders'           => 'ecd9d3',
	);
}

/**
 * Get all available color schemes.
 *
 * Each scheme contains a label and the full 17-color associative array.
 * The 'custom' scheme is a special case handled separately in the customizer.
 *
 * @since 7.0
 * @return array Associative array of color schemes.
 */
function memberlite_get_color_schemes(): array {
	$schemes = array(
		'default'         => array(
			'label'  => __( 'Default', 'memberlite' ),
			'colors' => memberlite_get_default_colors(),
		),
		'evergreen'       => array(
			'label'  => __( 'Evergreen', 'memberlite' ),
			'colors' => memberlite_get_evergreen_colors(),
		),
		'seaside_linen'   => array(
			'label'  => __( 'Seaside Linen', 'memberlite' ),
			'colors' => memberlite_get_seaside_linen_colors(),
		),
		'deep_harbor'     => array(
			'label'  => __( 'Deep Harbor', 'memberlite' ),
			'colors' => memberlite_get_deep_harbor_colors(),
		),
		'midnight_violet' => array(
			'label'  => __( 'Midnight Violet', 'memberlite' ),
			'colors' => memberlite_get_midnight_violet_colors(),
		),
		'cocoa_ash'       => array(
			'label'  => __( 'Cocoa Ash', 'memberlite' ),
			'colors' => memberlite_get_cocoa_ash_colors(),
		),
		'gotham'          => array(
			'label'  => __( 'Gotham', 'memberlite' ),
			'colors' => memberlite_get_gotham_colors(),
		),
		'soft_spruce'     => array(
			'label'  => __( 'Soft Spruce', 'memberlite' ),
			'colors' => memberlite_get_soft_spruce_colors(),
		),
		'iron_ember'      => array(
			'label'  => __( 'Iron Ember', 'memberlite' ),
			'colors' => memberlite_get_iron_ember_colors(),
		),
		'slate_harbor'    => array(
			'label'  => __( 'Slate Harbor', 'memberlite' ),
			'colors' => memberlite_get_slate_harbor_colors(),
		),
		'neon_indigo'     => array(
			'label'  => __( 'Neon Indigo', 'memberlite' ),
			'colors' => memberlite_get_neon_indigo_colors(),
		),
		'cobalt_current'  => array(
			'label'  => __( 'Cobalt Current', 'memberlite' ),
			'colors' => memberlite_get_cobalt_current_colors(),
		),
		'rosewood'        => array(
			'label'  => __( 'Rosewood', 'memberlite' ),
			'colors' => memberlite_get_rosewood_colors(),
		),
	);

	/**
	 * Filter Memberlite color schemes.
	 *
	 * @since 7.0
	 *
	 * @param array $schemes Associative array of color schemes.
	 */
	return apply_filters( 'memberlite_color_schemes', $schemes );
}

/**
 * Get color scheme choices for the customizer dropdown.
 *
 * Returns scheme keys and labels, plus 'custom' option.
 *
 * @since 7.0
 *
 * @return array Associative array of scheme_key => label.
 */
function memberlite_get_color_scheme_choices(): array {
	$schemes = memberlite_get_color_schemes();
	$choices = array();

	foreach ( $schemes as $key => $scheme ) {
		$choices[ $key ] = $scheme['label'];
	}

	// Add custom option at the end
	$choices['custom'] = __( 'Custom', 'memberlite' );

	return $choices;
}

/**
 * Get colors for a specific scheme by key.
 *
 * @since 7.0
 * @param string $scheme_key The scheme key (e.g., 'default', 'evergreen').
 * @return array|null The 17-color array or null if not found.
 */
function memberlite_get_scheme_colors( string $scheme_key ): ?array {
	$schemes = memberlite_get_color_schemes();

	if ( isset( $schemes[ $scheme_key ] ) ) {
		return $schemes[ $scheme_key ]['colors'];
	}

	return null;
}

/**
 * Get all active colors from theme_mods.
 *
 * Returns the 17 color values currently saved in theme_mods,
 * falling back to defaults for any missing values.
 *
 * @since 7.0
 * @return array Associative array of all 17 color values.
 */
function memberlite_get_active_colors(): array {
	global $memberlite_defaults;

	$color_keys = memberlite_get_color_setting_keys();
	$colors     = array();

	foreach ( $color_keys as $key ) {
		$value          = get_theme_mod( $key, '' );
		$colors[ $key ] = ! empty( $value ) ? $value : ( $memberlite_defaults[ $key ] ?? '' );
	}

	return $colors;
}

/**
 * Adjust color brightness for hover states.
 *
 * Adjusts the brightness of a hex color by a percentage.
 * Negative percentages darken, positive percentages lighten.
 *
 * @since 7.0
 * @param string $hex_color Hex color (with or without #).
 * @param float  $percent   Percentage to adjust (-100 to 100). Negative darkens, positive lightens.
 * @return string Adjusted hex color with # prefix.
 */
function memberlite_adjust_color_brightness( string $hex_color, float $percent = -15 ): string {
	$hex = ltrim( $hex_color, '#' );

	// Expand shorthand.
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );

	// Adjust each channel.
	$r = max( 0, min( 255, $r + ( $r * $percent / 100 ) ) );
	$g = max( 0, min( 255, $g + ( $g * $percent / 100 ) ) );
	$b = max( 0, min( 255, $b + ( $b * $percent / 100 ) ) );

	return '#' . str_pad( dechex( (int) round( $r ) ), 2, '0', STR_PAD_LEFT )
		. str_pad( dechex( (int) round( $g ) ), 2, '0', STR_PAD_LEFT )
		. str_pad( dechex( (int) round( $b ) ), 2, '0', STR_PAD_LEFT );
}

/**
 * Determine whether a hex color is "dark" based on WCAG relative luminance.
 *
 * Uses the sRGB linearization and luminance formula from WCAG 2.0.
 * A luminance of 0.179 is the threshold — colors at or below this
 * value are considered dark.
 *
 * @since 7.0
 * @param string $hex_color Hex color value (with or without leading '#').
 * @return bool True if the color is dark, false if light.
 */
function memberlite_is_dark_color( string $hex_color ): bool {
	$hex = ltrim( $hex_color, '#' );

	// Expand shorthand (e.g. "fff" → "ffffff").
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	$r = hexdec( substr( $hex, 0, 2 ) ) / 255;
	$g = hexdec( substr( $hex, 2, 2 ) ) / 255;
	$b = hexdec( substr( $hex, 4, 2 ) ) / 255;

	// sRGB to linear.
	$r = ( $r <= 0.03928 ) ? $r / 12.92 : pow( ( $r + 0.055 ) / 1.055, 2.4 );
	$g = ( $g <= 0.03928 ) ? $g / 12.92 : pow( ( $g + 0.055 ) / 1.055, 2.4 );
	$b = ( $b <= 0.03928 ) ? $b / 12.92 : pow( ( $b + 0.055 ) / 1.055, 2.4 );

	$luminance = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;

	return $luminance <= 0.179;
}

/**
 * Filter theme.json data to build the editor color palette from the active colors.
 *
 * Adds the generated Buttons Hover color and a static White entry, and keeps
 * palette colors added by a child theme or other filters unless Memberlite
 * defines the same slug.
 *
 * @since 8.0
 *
 * @param WP_Theme_JSON $theme_json Theme JSON object.
 * @return WP_Theme_JSON Theme JSON object.
 */
function memberlite_filter_theme_json_colors( $theme_json ) {
	$active_colors = memberlite_get_active_colors();
	$preset_map = memberlite_get_color_preset_map();

	// Make sure every color is a color and prepend a # in front of it.
	foreach ( $active_colors as $key => $color ) {
		if ( sanitize_hex_color_no_hash( $color ) === NULL ) {
			unset( $active_colors[ $key ] );
			continue;
		}
		$active_colors[ $key ] = '#' . $color;
	}

	// Build the color palette from the canonical preset map.
	$color_scheme = array();
	foreach ( $preset_map as $setting_key => $preset ) {
		if ( ! isset( $active_colors[ $setting_key ] ) ) {
			continue;
		}

		$color_scheme[] = array(
			'slug'  => $preset['slug'],
			'color' => $active_colors[ $setting_key ],
			'name'  => $preset['label'],
		);
	}

	// Generate button hover color based on whether the color scheme is light or dark.
	if ( isset( $active_colors['color_button'] ) && isset( $active_colors['background_color'] ) ) {
		$button_color = $active_colors['color_button'];
		$site_bg_color = $active_colors['background_color'];

		// Check if the site background is dark (dark scheme) or light (light scheme)
		$is_dark_scheme = memberlite_is_dark_color( $site_bg_color );

		// Dark schemes: lighten buttons on hover
		// Light schemes: darken buttons on hover
		$hover_adjustment = $is_dark_scheme ? 20 : -50;
		$button_hover = memberlite_adjust_color_brightness( '#' . $button_color, $hover_adjustment );

		$color_scheme[] = array(
			'slug'  => 'buttons-hover',
			'color' => $button_hover,
			'name'  => __( 'Buttons Hover', 'memberlite' ),
		);
	}

	// Static palette entry.
	$color_scheme[] = array(
		'slug' => 'white',
		'color' => '#ffffff',
		'name' => __( 'White', 'memberlite' )
	);

	// Reindex the array to ensure sequential keys.
	$color_palette = array_values( $color_scheme );

	// Merge with existing theme.json data.
	$theme_json_data = $theme_json->get_data();

	// Update the color palette.
	if ( ! isset( $theme_json_data['settings'] ) ) {
		$theme_json_data['settings'] = array();
	}
	if ( ! isset( $theme_json_data['settings']['color'] ) ) {
		$theme_json_data['settings']['color'] = array();
	}

	// Keep palette colors added by a child theme or other filters, unless Memberlite defines the same slug.
	$memberlite_slugs = wp_list_pluck( $color_palette, 'slug' );
	$other_colors     = array_filter(
		$theme_json_data['settings']['color']['palette']['theme'] ?? array(),
		static function( $entry ) use ( $memberlite_slugs ) {
			return is_array( $entry ) && ! empty( $entry['slug'] ) && ! in_array( $entry['slug'], $memberlite_slugs, true );
		}
	);

	$theme_json_data['settings']['color']['palette'] = array_merge( $color_palette, array_values( $other_colors ) );

	// Update the theme.json object.
	return $theme_json->update_with( $theme_json_data );
}
add_filter( 'wp_theme_json_data_theme', 'memberlite_filter_theme_json_colors' );

/**
 * Build hover and active styles for Button and Search block buttons that use a palette background color.
 *
 * Core prints palette background classes with !important, so the theme.json button
 * :hover and :active styles never reach them. Each palette color gets its own rule
 * that mixes the shade from the button's own color.
 *
 * Only the theme and custom palettes are included. The default palette is disabled,
 * so its color variables aren't printed and a rule for them would resolve to nothing.
 *
 * @since 8.0.1
 *
 * @return string CSS rules, or an empty string if there are no palette colors.
 */
function memberlite_get_button_palette_state_css(): string {
	$palettes = wp_get_global_settings( array( 'color', 'palette' ) );
	if ( empty( $palettes ) || ! is_array( $palettes ) ) {
		return '';
	}

	$slugs = array();
	foreach ( array( 'theme', 'custom' ) as $origin ) {
		if ( empty( $palettes[ $origin ] ) || ! is_array( $palettes[ $origin ] ) ) {
			continue;
		}
		foreach ( $palettes[ $origin ] as $entry ) {
			if ( is_array( $entry ) && ! empty( $entry['slug'] ) ) {
				$slugs[] = _wp_to_kebab_case( $entry['slug'] );
			}
		}
	}

	$css = '';
	foreach ( array_unique( $slugs ) as $slug ) {
		$selectors = array(
			'.wp-block-button__link.has-' . $slug . '-background-color',
			'.wp-block-search__button.has-' . $slug . '-background-color',
		);
		$color     = 'var(--wp--preset--color--' . $slug . ')';

		$hover  = array();
		$active = array();
		foreach ( $selectors as $selector ) {
			$hover[]  = $selector . ':hover';
			$hover[]  = $selector . ':focus-visible';
			$active[] = $selector . ':active';
		}

		$css .= implode( ',', $hover ) . '{background-color:color-mix(in oklab, ' . $color . ', var(--wp--custom--button--shade) var(--wp--custom--button--hover-mix)) !important;}';
		$css .= implode( ',', $active ) . '{background-color:color-mix(in oklab, ' . $color . ', var(--wp--custom--button--shade) var(--wp--custom--button--active-mix)) !important;}';
	}

	return $css;
}

/**
 * Add the palette Button block hover styles to the frontend.
 *
 * @since 8.0.1
 */
function memberlite_enqueue_button_palette_state_css() {
	$css = memberlite_get_button_palette_state_css();
	if ( ! empty( $css ) ) {
		wp_add_inline_style( 'memberlite_style', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'memberlite_enqueue_button_palette_state_css', 20 );

/**
 * Add the palette Button block hover styles and the site color scheme to the block editor.
 *
 * The color scheme lets light-dark() in the button tokens lighten on dark schemes
 * in the editor the same way it does on the frontend.
 *
 * @since 8.0.1
 *
 * @param array $settings Block editor settings.
 * @return array Block editor settings.
 */
function memberlite_editor_button_state_css( $settings ) {
	$active_colors = memberlite_get_active_colors();
	$css           = '';

	if ( ! empty( $active_colors['background_color'] ) && null !== sanitize_hex_color_no_hash( $active_colors['background_color'] ) ) {
		$css .= ':root{color-scheme:' . ( memberlite_is_dark_color( $active_colors['background_color'] ) ? 'dark' : 'light' ) . ';}';
	}

	$css .= memberlite_get_button_palette_state_css();

	if ( ! empty( $css ) ) {
		$settings['styles'][] = array( 'css' => $css );
	}

	return $settings;
}
add_filter( 'block_editor_settings_all', 'memberlite_editor_button_state_css' );

/**
 * Get the renamed color preset slugs, mapped to their new slugs.
 *
 * The old slugs generated colliding classes: the text class for page-masthead-background
 * and the background class for page-masthead were both has-page-masthead-background-color
 * (the same for footer-widgets). Listed in their original palette order.
 *
 * @since TBD
 *
 * @return array Associative array of old slug => new slug.
 */
function memberlite_get_legacy_color_slugs(): array {
	return array(
		'page-masthead-background'  => 'page-masthead-bg',
		'page-masthead'             => 'page-masthead-text',
		'footer-widgets-background' => 'footer-widgets-bg',
		'footer-widgets'            => 'footer-widgets-text',
	);
}

/**
 * Build CSS that keeps content saved with the renamed color slugs looking the same.
 *
 * Adds the old --wp--preset--color--{slug} variables as aliases of the new ones, and
 * reproduces the old has-{slug}-color, has-{slug}-background-color and
 * has-{slug}-border-color rules, including the class collision.
 *
 * Must print after the global styles. Core's rules are equal specificity and !important,
 * so source order decides which color wins. Each rule skips elements that also have a
 * class for a palette color that used to print after it, so those still win as before.
 *
 * @since TBD
 *
 * @return string CSS rules.
 */
function memberlite_get_legacy_color_css(): string {
	$legacy_slugs = memberlite_get_legacy_color_slugs();

	// Palette colors whose classes printed after the old slugs. Core prints each class once, at its first slug.
	$later_slugs = array();
	$seen_slugs  = array();
	$palettes    = wp_get_global_settings( array( 'color', 'palette' ) );
	if ( is_array( $palettes ) ) {
		$last_new_slug = end( $legacy_slugs );
		$after_last    = false;
		foreach ( array( 'default', 'theme', 'custom' ) as $origin ) {
			if ( empty( $palettes[ $origin ] ) || ! is_array( $palettes[ $origin ] ) ) {
				continue;
			}
			foreach ( $palettes[ $origin ] as $entry ) {
				if ( ! is_array( $entry ) || empty( $entry['slug'] ) ) {
					continue;
				}
				$slug = _wp_to_kebab_case( $entry['slug'] );
				if ( isset( $seen_slugs[ $slug ] ) ) {
					continue;
				}
				$seen_slugs[ $slug ] = true;

				if ( $last_new_slug === $slug ) {
					$after_last = true;
				} elseif ( $after_last && ! isset( $legacy_slugs[ $slug ] ) ) {
					$later_slugs[] = $slug;
				}
			}
		}
	}

	$aliases = array();
	foreach ( $legacy_slugs as $old_slug => $new_slug ) {
		$aliases[] = '--wp--preset--color--' . $old_slug . ':var(--wp--preset--color--' . $new_slug . ');';
	}
	$css = ':root{' . implode( '', $aliases ) . '}';

	$properties = array(
		'color'            => 'color',
		'background-color' => 'background-color',
		'border-color'     => 'border-color',
	);
	foreach ( $properties as $class_suffix => $property ) {
		$not = '';
		foreach ( $later_slugs as $slug ) {
			$not .= ':not(.has-' . $slug . '-' . $class_suffix . ')';
		}
		// Zero specificity, so the rules match core's and don't override theme rules that already won.
		if ( ! empty( $not ) ) {
			$not = ':where(' . $not . ')';
		}
		foreach ( array_keys( $legacy_slugs ) as $old_slug ) {
			$css .= '.has-' . $old_slug . '-' . $class_suffix . $not . '{' . $property . ':var(--wp--preset--color--' . $old_slug . ') !important;}';
		}
	}

	return $css;
}

/**
 * Add the legacy color slug CSS to the frontend.
 *
 * @since TBD
 */
function memberlite_enqueue_legacy_color_css() {
	wp_add_inline_style( 'memberlite_style', memberlite_get_legacy_color_css() );
}
add_action( 'wp_enqueue_scripts', 'memberlite_enqueue_legacy_color_css', 20 );

/**
 * Add the legacy color slug CSS to the block editor.
 *
 * @since TBD
 *
 * @param array $settings Block editor settings.
 * @return array Block editor settings.
 */
function memberlite_editor_legacy_color_css( $settings ) {
	$settings['styles'][] = array( 'css' => memberlite_get_legacy_color_css() );

	return $settings;
}
add_filter( 'block_editor_settings_all', 'memberlite_editor_legacy_color_css' );
