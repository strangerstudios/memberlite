<?php
/**
 * Memberlite Theme Customizer
 *
 * @package Memberlite
 */

/**
 * Memberlite Theme Customizer Class
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
class Memberlite_Customize {
	/**
	 * Sets and gets customizer settings and controls for Memberlite
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function register( WP_Customize_Manager $wp_customize ) {
		// Panels & Sections
		self::set_customizer_panels_sections( $wp_customize );

		// General Settings
		self::set_general_settings( $wp_customize );

		// Typography Settings
		self::set_typography_settings( $wp_customize );

		// Color Settings
		self::set_customizer_color_settings( $wp_customize );

		// Breadcrumb Settings
		self::set_customizer_breadcrumb_settings( $wp_customize );

		// Header Settings
		self::set_customizer_header_settings( $wp_customize );

		// Footer Settings
		self::set_customizer_footer_settings( $wp_customize );

		// Posts & Archives
		self::set_customizer_post_settings( $wp_customize );

		// Pages
		self::set_customizer_page_settings( $wp_customize );

		$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
		$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

		$wp_customize->selective_refresh->add_partial(
			'blogname', array(
				'selector'        => '.site-title a',
				'render_callback' => array( 'Memberlite_Customize', 'bloginfo_name' ),
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription', array(
				'selector'        => '.site-description',
				'render_callback' => array( 'Memberlite_Customize', 'bloginfo_description' ),
			)
		);

		$wp_customize->get_setting( 'header_textcolor' )->transport        = 'postMessage';
		$wp_customize->get_setting( 'background_color' )->transport        = 'postMessage';
		$wp_customize->get_setting( 'posts_entry_meta_before' )->transport = 'postMessage';
		$wp_customize->get_setting( 'posts_entry_meta_after' )->transport  = 'postMessage';
		$wp_customize->get_setting( 'delimiter' )->transport               = 'postMessage';

		// Rename the label to "Site Title and Tagline Color".
		$wp_customize->get_control( 'header_textcolor' )->label = __( 'Site Title and Tagline Color', 'memberlite' );

		// Rename the label to "Site Background Color".
		$wp_customize->get_control( 'background_color' )->label = __( 'Site Background Color', 'memberlite' );
	}

	/**
	 * Sets panels and sections in customizer
	 *
	 * @since 6.1.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function set_customizer_panels_sections( WP_Customize_Manager $wp_customize ) {
		/* Site Identity --------------------------------- */
		$wp_customize->get_section( 'title_tagline' )->priority = 0;

		/* General Settings ----------------------------- */

		$wp_customize->add_section(
			'memberlite_general_options',
			array(
				'title' => __( 'General', 'memberlite' ),
				'priority'    => 2,
			)
		);

		/* Typography ------------------------------------ */
		$wp_customize->add_section(
			'memberlite_typography_options',
			array(
				'title' => __( 'Typography', 'memberlite' ),
				'priority'    => 3,
			)
		);

		/* Breadcrumbs ----------------------------------- */
		$wp_customize->add_section(
			'memberlite_breadcrumbs_options',
			array(
				'title' => __( 'Breadcrumbs', 'memberlite' ),
				'priority'    => 4,
			)
		);

		/* Colors ---------------------------------------- */
		$wp_customize->get_section( 'colors' )->priority = 3;

		/* Header ---------------------------------------- */
		$wp_customize->add_section(
			'memberlite_header_options',
			array(
				'title'       => __( 'Header', 'memberlite' ),
				'priority' => 5,
			)
		);

		/* Header Image ---------------------------------- */
		// Core's control text says the image is cropped "for a perfect fit"; it is scaled to cover instead.
		$header_image_section = $wp_customize->get_section( 'header_image' );
		if ( $header_image_section ) {
			$header_image_section->description = __( 'Your header image is scaled to cover the header area and centered, so it does not need to match the suggested size exactly. A wide image around an 8:1 ratio works best &mdash; taller images are cropped at the top and bottom, and narrower ones are cropped at the sides.', 'memberlite' );
		}

		/* Footer ---------------------------------------- */
		$wp_customize->add_section(
			'memberlite_footer_options',
			array(
				'title' => __( 'Footer', 'memberlite' ),
				'priority' => 6,
			)
		);

		/* Posts & Archives ------------------------------ */
		$wp_customize->add_section(
			'memberlite_post_archive_options',
			array(
				'title' => __( 'Posts & Archives', 'memberlite' ),
				'priority' => 7,
			)
		);

		/* Pages ----------------------------------------- */
		$wp_customize->add_section(
			'memberlite_page_options',
			array(
				'title' => __( 'Pages', 'memberlite' ),
				'priority' => 8,
			)
		);

		/* CPT Archives ---------------------------------- */
		$cpt_archive_settings = memberlite_get_customizer_cpts();
		if ( ! empty( $cpt_archive_settings ) ) {
			$wp_customize->add_panel(
				'memberlite_cpt_archive_panel',
				array(
					'title'    => __( 'Other Post Types', 'memberlite' ),
					'priority' => 9,
				)
			);

			$cpt_priority = 1;
			foreach ( $cpt_archive_settings as $post_type ) {
				$wp_customize->add_section(
					'memberlite_' . $post_type . '_archive_options',
					array(
						/* translators: %s: plural label for the post type, e.g. "Courses" */
						'title'    => sprintf( __( '%s Layout', 'memberlite' ), get_post_type_object( $post_type )->label ),
						'panel'    => 'memberlite_cpt_archive_panel',
						'priority' => $cpt_priority++,
					)
				);
			}
		}

	}

	public static function set_general_settings( WP_Customize_Manager $wp_customize ) {
		// GENERAL: Back to Top Heading ==========
		self::add_memberlite_heading( $wp_customize, 'memberlite_back_to_top_heading', __( 'Back to Top', 'memberlite' ), 'memberlite_general_options' );

		// GENERAL: Back to Top Link =============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_back_to_top', __( 'Show Back to Top Link', 'memberlite' ), 'memberlite_general_options', array(
			'type'              => 'checkbox',
			'default'           => true,
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
		) );

		// GENERAL: Back to Top Style =============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_back_to_top_style', __( 'Back to Top Style', 'memberlite' ), 'memberlite_general_options', array(
			'type'            => 'radio',
			'default'         => 'default',
			'choices'         => array(
				'default'  => __( 'Default (inline link in footer)', 'memberlite' ),
				'floating' => __( 'Floating button (fixed position)', 'memberlite' ),
			),
			'description' => __( 'The inline link is only available if your site is using the default footer. Footer variations can be set in the "Footer" panel.', 'memberlite' ),
			'active_callback' => function() {
				return (bool) get_theme_mod( 'memberlite_back_to_top', true );
			},
		) );

		// GENERAL: Button Style Heading ==========
		self::add_memberlite_heading( $wp_customize, 'memberlite_button_style_heading', __( 'Buttons', 'memberlite' ), 'memberlite_general_options' );

		// GENERAL: Button Style ==================
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_button_style', __( 'Button Style', 'memberlite' ), 'memberlite_general_options', array(
			'type'    => 'radio',
			'default' => 'default',
			'choices' => array(
				'default' => __( 'Default', 'memberlite' ),
				'sharp'   => __( 'Sharp', 'memberlite' ),
				'pill'    => __( 'Pill', 'memberlite' ),
			),
			'description' => __( 'Applies to buttons site-wide. Border radius or padding customized on an individual button block in the editor will override this setting for that button.', 'memberlite' ),
		) );

		// GENERAL: PMPro Button Style Override =====
		if ( defined( 'PMPRO_VERSION' ) ) {
			$pmpro_style_variation = get_option( 'pmpro_style_variation', 'variation_1' );
			// Only add setting if the variation_1/default style variation is selected under Memberships > Settings > Design.
			if ( $pmpro_style_variation === 'variation_1' ) {
				self::add_memberlite_setting_control( $wp_customize, 'memberlite_pmpro_button_style_override', __( 'Override PMPro Button Style', 'memberlite' ), 'memberlite_general_options', array(
					'type'              => 'checkbox',
					'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
					'description'       => __( 'By default, PMPro buttons use their own border radius. Check this box to have PMPro buttons match the Button Style chosen above instead. Does not apply to High Contrast or Minimal style variations.', 'memberlite' ),
				) );
			}
		}

		// GENERAL: Motion Heading ================
		self::add_memberlite_heading( $wp_customize, 'memberlite_motion_heading', __( 'Motion', 'memberlite' ), 'memberlite_general_options' );

		// GENERAL: Motion ========================
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_motion', __( 'Add Subtle Motion', 'memberlite' ), 'memberlite_general_options', array(
			'type'              => 'checkbox',
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
			'description'       => __( 'Buttons, menus and accordions respond with short animations, and pages fade from one to the next. Uncheck to turn off all theme motion. Visitors who turn off motion on their device won\'t see it either way.', 'memberlite' ),
		) );
	}

	/**
	 * Sets typography-related customizer settings
	 *
	 * @since 6.1.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function set_typography_settings( WP_Customize_Manager $wp_customize ) {
		// TYPOGRAPHY: Heading Font =============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_header_font', __( 'Heading Font', 'memberlite' ), 'memberlite_typography_options', array(
			'type'        => 'select',
			'choices'     => self::get_all_fonts(),
			'description' => __( 'Default font used for headings across the site (h1, h2, h3, etc.).', 'memberlite' ),
		) );

		// TYPOGRAPHY: Body Font ================
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_body_font', __( 'Content Font', 'memberlite' ), 'memberlite_typography_options', array(
			'type'        => 'select',
			'choices'     => self::get_all_fonts(),
			'description' => __( 'Default font used for body text across the site (paragraphs, lists, etc.).', 'memberlite' ),
		) );
	}

	/**
	 * Sets color-related customizer settings
	 *
	 * @param WP_Customize_Manager $wp_customize
	 *
	 * @return void
	 */
	public static function set_customizer_color_settings( WP_Customize_Manager $wp_customize ) {
		// COLORS: Color Scheme =================
		self::add_memberlite_setting_control(
			$wp_customize,
			'memberlite_color_scheme',
			__( 'Color Scheme', 'memberlite' ),
			'colors',
			array(
				'type'              => 'select',
				'transport'         => 'postMessage',
				'description'       => __( 'Choose a color scheme preset. Individual colors below will update to match. Customize any color to switch to "Custom" scheme.', 'memberlite' ),
				'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_color_scheme' ),
				'choices'           => memberlite_get_color_scheme_choices(),
				'priority'          => 1,
			)
		);

		// COLORS: PMPro Override ===============
		if ( defined( 'PMPRO_VERSION' ) ) {
			self::add_memberlite_setting_control( $wp_customize, 'memberlite_pmpro_color_override', __( 'Override PMPro Colors', 'memberlite' ), 'colors', array(
				'type'              => 'checkbox',
				'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
				'description'       => __( 'By default, PMPro will use colors from its own settings. Check this box to have PMPro use the colors you have chosen here instead.', 'memberlite' ),
				'priority'          => 2,
			) );
		}

		// COLORS: Header Colors ================
		self::add_memberlite_heading( $wp_customize, 'memberlite_header_colors', __( 'Default Header Colors', 'memberlite' ), 'colors' );

		self::add_memberlite_notice_control( $wp_customize, 'memberlite_header_colors_notice', __( 'These colors apply to the default header. Some header variations may not use every color. Colors changed directly in the block editor override these settings.', 'memberlite' ), 'colors' );

		self::add_memberlite_link_control( $wp_customize, 'memberlite_manage_headers_link_colors', __( 'Edit Header Variations', 'memberlite' ), 'colors', admin_url( 'edit.php?post_type=memberlite_header' ) );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_bgcolor_header', __( 'Header Background Color', 'memberlite' ), 'bgcolor_header' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_bgcolor_site_navigation', __( 'Primary Navigation Background Color', 'memberlite' ), 'bgcolor_site_navigation' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_site_navigation', __( 'Primary Navigation Link Color', 'memberlite' ), 'color_site_navigation' );

		// COLORS: Footer Colors ================
		self::add_memberlite_heading( $wp_customize, 'memberlite_footer_colors', __( 'Default Footer Colors', 'memberlite' ), 'colors' );

		self::add_memberlite_notice_control( $wp_customize, 'memberlite_footer_colors_notice', __( 'These colors apply to the default footer. Some footer variations may not use every color. Colors changed directly in the block editor override these settings.', 'memberlite' ), 'colors' );

		self::add_memberlite_link_control( $wp_customize, 'memberlite_manage_footers_link_colors', __( 'Edit Footer Variations', 'memberlite' ), 'colors', admin_url( 'edit.php?post_type=memberlite_footer' ) );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_bgcolor_footer_widgets', __( 'Footer Widgets Background Color', 'memberlite' ), 'bgcolor_footer_widgets' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_footer_widgets', __( 'Footer Widgets Text Color', 'memberlite' ), 'color_footer_widgets' );

		// COLORS: Masthead Colors ==============
		self::add_memberlite_heading( $wp_customize, 'memberlite_masthead_colors', __( 'Masthead Colors', 'memberlite' ), 'colors' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_bgcolor_page_masthead', __( 'Page Masthead Background Color', 'memberlite' ), 'bgcolor_page_masthead' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_page_masthead', __( 'Page Masthead Text Color', 'memberlite' ), 'color_page_masthead' );

		// COLORS: Site Colors ==================
		self::add_memberlite_heading( $wp_customize, 'memberlite_body_colors', __( 'Site Colors', 'memberlite' ), 'colors' );

		// Move core controls down in the Colors section
		$header_textcolor_control = $wp_customize->get_control( 'header_textcolor' );
		if ( $header_textcolor_control ) {
			$header_textcolor_control->priority = 11;
		}

		$background_color_control = $wp_customize->get_control( 'background_color' );
		if ( $background_color_control ) {
			$background_color_control->priority = 12;
		}

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_text', __( 'Default Text Color', 'memberlite' ), 'color_text' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_link', __( 'Default Link Color', 'memberlite' ), 'color_link' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_meta_link', __( 'Post Meta Link Color', 'memberlite' ), 'color_meta_link' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_primary', __( 'Primary Color', 'memberlite' ), 'color_primary' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_secondary', __( 'Secondary Color', 'memberlite' ), 'color_secondary' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_action', __( 'Action Color', 'memberlite' ), 'color_action', array(
			'description' => __( 'Used as an accent color for CTAs and decorations.', 'memberlite' ),
		) );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_button', __( 'Default Button Color', 'memberlite' ), 'color_button' );

		self::add_memberlite_color_control( $wp_customize, 'memberlite_color_borders', __( 'Border Color', 'memberlite' ), 'color_borders' );
	}


	/**
	 * Sets breadcrumb-related customizer settings
	 *
	 * @since 6.1.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function set_customizer_breadcrumb_settings( WP_Customize_Manager $wp_customize ) {
		// BREADCRUMBS: Breadcrumb Locations ====
		$memberlite_breadcrumbs = array(
			'page_breadcrumbs'       => array(
				'label' => __( 'Breadcrumbs on Pages', 'memberlite' ),
			),
			'post_breadcrumbs'       => array(
				'label'       => __( 'Breadcrumbs on Posts', 'memberlite' ),
				'description' => __( 'Also used for single custom post type items, unless the post type has its own settings in its Customizer section.', 'memberlite' ),
			),
			'archive_breadcrumbs'    => array(
				'label'       => __( 'Breadcrumbs on Archives', 'memberlite' ),
				'description' => __( 'Also used for custom post type archives, unless the post type has its own settings in its Customizer section.', 'memberlite' ),
			),
			'attachment_breadcrumbs' => array(
				'label' => __( 'Breadcrumbs on Attachments', 'memberlite' ),
			),
			'search_breadcrumbs'     => array(
				'label' => __( 'Breadcrumbs on Search Results', 'memberlite' ),
			),
			'profile_breadcrumbs'    => array(
				'label' => __( 'Breadcrumbs on Profiles', 'memberlite' ),
			),
		);

		foreach ( $memberlite_breadcrumbs as $breadcrumb_slug => $memberlite_breadcrumb ) {
			self::add_memberlite_setting_control(
				$wp_customize,
				$breadcrumb_slug,
				$memberlite_breadcrumb['label'],
				'memberlite_breadcrumbs_options',
				array(
					'type'              => 'checkbox',
					'default'           => false,
					'description'       => $memberlite_breadcrumb['description'] ?? '',
					'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
				)
			);
		};

		// BREADCRUMBS: Breadcrumb Delimiter ====
		self::add_memberlite_setting_control( $wp_customize, 'delimiter', __( 'Breadcrumb Delimiter', 'memberlite' ), 'memberlite_breadcrumbs_options', array(
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );
	}

	/**
	 * Sets header-related customizer settings
	 *
	 * @since 6.1.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function set_customizer_header_settings( WP_Customize_Manager $wp_customize ) {
		// HEADER: Variation Settings Heading ===
		self::add_memberlite_heading( $wp_customize, 'memberlite_pattern_header_heading', __( 'Variation Settings', 'memberlite' ), 'memberlite_header_options' );

		// HEADER: Edit Header Variations link ==========
		self::add_memberlite_link_control( $wp_customize, 'memberlite_manage_headers_link', __( 'Edit Header Variations', 'memberlite' ), 'memberlite_header_options', admin_url( 'edit.php?post_type=memberlite_header' ) );

		// HEADER: Header CPT choices ===================
		$header_cpt_posts = memberlite_get_header_variations();

		// Global: always include the Default header option alongside any CPT headers.
		$header_options = array_merge(
			array( '0' => __( '— Default —', 'memberlite' ) ),
			$header_cpt_posts
		);

		// HEADER: Default Header ===============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_default_header_slug', __( 'Global Header', 'memberlite' ), 'memberlite_header_options', array(
			'type'              => 'select',
			'sanitize_callback' => 'sanitize_key',
			'choices'           => $header_options,
			'default'           => '0',
			'description'       => __( 'Choose which header variation to display across the site.', 'memberlite' ),
		) );

		// HEADER: Default Header Settings Heading ======
		self::add_memberlite_heading( $wp_customize, 'memberlite_default_header_heading', __( 'Default Header Settings', 'memberlite' ), 'memberlite_header_options', array(
			'active_callback' => 'memberlite_is_default_header_active',
		) );

		// HEADER: Columns Ratio ================
		self::add_memberlite_setting_control( $wp_customize, 'columns_ratio_header', __( 'Columns Ratio', 'memberlite' ), 'memberlite_header_options', array(
			'type'            => 'select',
			'transport'       => 'refresh',
			'description'     => __( 'Controls how the left and right sections of your header are sized. For example, "4-8" makes the left side narrower and the right side wider.', 'memberlite' ),
			'choices'         => memberlite_get_header_columns_ratio_choices(),
			'active_callback' => 'memberlite_is_default_header_active',
		) );

		// HEADER: Other Settings Heading =======
		self::add_memberlite_heading( $wp_customize, 'memberlite_header_heading', __( 'Other Settings', 'memberlite' ), 'memberlite_header_options', array(
			'active_callback' => 'memberlite_is_default_header_active',
		) );

		// HEADER: Show Login/Member Info =======
		self::add_memberlite_setting_control( $wp_customize, 'meta_login', __( 'Show Login/Member Info in Header', 'memberlite' ), 'memberlite_header_options', array(
			'type'              => 'checkbox',
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
			'active_callback'   => 'memberlite_is_default_header_active',
		) );

		// HEADER: Show search form =============
		self::add_memberlite_setting_control( $wp_customize, 'nav_menu_search', __( 'Show Search Form After Main Nav', 'memberlite' ), 'memberlite_header_options', array(
			'type'              => 'checkbox',
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
			'active_callback'   => 'memberlite_is_default_header_active',
		) );

		// HEADER: Enable sticky header =========
		self::add_memberlite_setting_control( $wp_customize, 'sticky_nav', __( 'Enable Sticky Header', 'memberlite' ), 'memberlite_header_options', array(
			'type'              => 'checkbox',
			'description'       => __( 'On scroll, the header menu will stick to the top of the screen.', 'memberlite' ),
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
			'active_callback'   => 'memberlite_is_default_header_active',
		) );
	}

	/**
	 * Sets footer-related customizer settings
	 *
	 * @since 6.1.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function set_customizer_footer_settings( WP_Customize_Manager $wp_customize ) {
		// FOOTER: Pattern Footer Heading ========
		self::add_memberlite_heading( $wp_customize, 'memberlite_pattern_footer_heading', __( 'Variation Settings', 'memberlite' ), 'memberlite_footer_options' );

		// FOOTER: Edit Footer Variations link ========
		self::add_memberlite_link_control( $wp_customize, 'memberlite_manage_footers_link', __( 'Edit Footer Variations', 'memberlite' ), 'memberlite_footer_options', admin_url( 'edit.php?post_type=memberlite_footer' ) );

		// FOOTER: Footer CPT choices ===================
		$footer_cpt_posts = memberlite_get_footer_variations();

		// Global: always include the Default footer option alongside any CPT footers.
		$footer_global_options = array_merge(
			array( '0' => __( '— Default —', 'memberlite' ) ),
			$footer_cpt_posts
		);

		// Location-specific controls inherit from the global setting or pick a specific CPT footer.
		$footer_choices_context = array_merge(
			array( 'memberlite-global-footer' => __( '— Use Global Footer —', 'memberlite' ) ),
			$footer_cpt_posts
		);

		// FOOTER: Variations, Global ===============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_global_footer_slug', __( 'Global Footer', 'memberlite' ), 'memberlite_footer_options', array(
			'type'              => 'select',
			'sanitize_callback' => 'sanitize_key',
			'choices'           => $footer_global_options,
			'default'           => '0',
			'description'       => __( 'Choose which footer variation to display across the site.', 'memberlite' ),
		) );

		// FOOTER: Variations, Blog & Archives ===============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_archives_footer_slug', __( 'Blog & Archives Footer', 'memberlite' ), 'memberlite_footer_options', array(
			'type'              => 'select',
			'sanitize_callback' => 'sanitize_key',
			'choices'           => $footer_choices_context,
			'default'           => 'memberlite-global-footer',
			'description'       => __( 'Choose which footer variation to display on your blog and post archives. Includes custom post types.', 'memberlite' ),
		) );

		// FOOTER: Variations, Single Post ===============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_post_footer_slug', __( 'Single Post Footer', 'memberlite' ), 'memberlite_footer_options', array(
			'type'              => 'select',
			'sanitize_callback' => 'sanitize_key',
			'choices'           => $footer_choices_context,
			'default'           => 'memberlite-global-footer',
			'description'       => __( 'Choose which footer variation to display on the single post view. Includes custom post types.', 'memberlite' ),
		) );

		// FOOTER: Variations, Pages ===============
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_page_footer_slug', __( 'Pages Footer', 'memberlite' ), 'memberlite_footer_options', array(
			'type'              => 'select',
			'sanitize_callback' => 'sanitize_key',
			'choices'           => $footer_choices_context,
			'default'           => 'memberlite-global-footer',
			'description'       => __( 'Choose which footer variation to display on your pages.', 'memberlite' ),
		) );

		// FOOTER: Default Footer Heading ========
		self::add_memberlite_heading( $wp_customize, 'memberlite_default_footer_heading', __( 'Default Footer Settings', 'memberlite' ), 'memberlite_footer_options', array(
			'active_callback' => 'memberlite_is_default_footer_active',
		) );

		// FOOTER: Copyright Text ===============
		self::add_memberlite_setting_control( $wp_customize, 'copyright_textbox', __( 'Copyright Text', 'memberlite' ), 'memberlite_footer_options', array(
			'transport'         => 'postMessage',
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_text_with_links' ),
			'sanitize_js_callback' => array( 'Memberlite_Customize', 'sanitize_js_text_with_links' ),
			'active_callback'   => 'memberlite_is_default_footer_active',
		) );
	}

	/**
	 * Sets post, page, and archive related customizer settings
	 *
	 * @since 6.1.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function set_customizer_post_settings( WP_Customize_Manager $wp_customize ) {
		global $memberlite_defaults;

		// POST: Layout Heading ===============
		self::add_memberlite_heading( $wp_customize, 'memberlite_layout_post_archive_heading', __( 'Layout', 'memberlite' ), 'memberlite_post_archive_options' );

		// POST: Single Post Layout + Columns Ratio
		self::add_memberlite_layout_controls( $wp_customize, 'post', __( 'Default Single Post Layout', 'memberlite' ), 'memberlite_post_archive_options', array(
			'description' => __( 'Used on single posts unless a post picks its own layout in the editor.', 'memberlite' ),
			'ratio_label' => __( 'Single Post Columns Ratio', 'memberlite' ),
		) );

		// POST: Blog & Archive Layout + Columns Ratio
		self::add_memberlite_layout_controls( $wp_customize, 'archive', __( 'Default Blog & Archive Layout', 'memberlite' ), 'memberlite_post_archive_options', array(
			'description' => __( 'Used on the blog, category, tag, date and author pages.', 'memberlite' ),
			'ratio_label' => __( 'Blog & Archive Columns Ratio', 'memberlite' ),
		) );

		// POST: Search Results Layout + Columns Ratio
		self::add_memberlite_layout_controls( $wp_customize, 'search', __( 'Search Results Layout', 'memberlite' ), 'memberlite_post_archive_options', array(
			'ratio_label' => __( 'Search Results Columns Ratio', 'memberlite' ),
		) );

		// POST: Content Heading ================
		self::add_memberlite_heading( $wp_customize, 'memberlite_content_post_archive_heading', __( 'Content', 'memberlite' ), 'memberlite_post_archive_options' );

		// POST: Content Archives ===============
		self::add_memberlite_setting_control( $wp_customize, 'content_archives', __( 'Archive Display', 'memberlite' ), 'memberlite_post_archive_options', array(
			'type'        => 'radio',
			'description' => __( 'Choose how posts are displayed on your blog and archive pages.', 'memberlite' ),
			'choices'     => self::get_archive_display_choices(),
		) );

		// POST: Author Block ===================
		self::add_memberlite_setting_control( $wp_customize, 'author_block', __( 'Show Author Block on Posts', 'memberlite' ), 'memberlite_post_archive_options', array(
			'type'              => 'checkbox',
			'description'       => __( 'Also used for custom post types, unless the post type has its own settings in its Customizer section.', 'memberlite' ),
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
		) );

		// POST: Banner & Thumbnail Options =====
		$memberlite_loop_images_choices = array(
			'show_none'      => __( 'Do Not Show Featured Images', 'memberlite' ),
			'show_banner'    => __( 'Show Banner Only', 'memberlite' ),
			'show_thumbnail' => __( 'Show Thumbnail Only', 'memberlite' ),
			'show_block'     => __( 'Show Block Image In Excerpt', 'memberlite' ),
		);

		if ( class_exists( 'MemberliteMultiPostThumbnails' ) ) {
			$memberlite_loop_images_choices['show_both'] = __( 'Show Banner and Thumbnail', 'memberlite' );
		}

		self::add_memberlite_setting_control( $wp_customize, 'memberlite_loop_images', __( 'Featured Images', 'memberlite' ), 'memberlite_post_archive_options', array(
			'type'      => 'select',
			'transport' => 'refresh',
			'choices'   => $memberlite_loop_images_choices,
		) );

		// POST: Post Meta Before ===============
		self::add_memberlite_setting_control( $wp_customize, 'posts_entry_meta_before', __( 'Post Entry Meta (before)', 'memberlite' ), 'memberlite_post_archive_options', array(
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		// POST: Post Meta After ================
		self::add_memberlite_setting_control( $wp_customize, 'posts_entry_meta_after', __( 'Post Entry Meta (after)', 'memberlite' ), 'memberlite_post_archive_options', array(
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		// POST: Navigation Settings Heading ====
		self::add_memberlite_heading( $wp_customize, 'memberlite_navigation_post_archive_heading', __( 'Navigation Settings', 'memberlite' ), 'memberlite_post_archive_options' );

		// POST: (prev/next links) Post Nav =====
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_post_nav', __( 'Show Prev/Next on Single Posts', 'memberlite' ), 'memberlite_post_archive_options', array(
			'type'              => 'checkbox',
			'default'           => true,
			'description'       => __( 'Also used for custom post types, unless the post type has its own settings in its Customizer section.', 'memberlite' ),
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
		) );

		// CPT: Layout and archive display settings
		$cpt_archive_settings = memberlite_get_customizer_cpts();
		if ( ! empty( $cpt_archive_settings ) ) {
			foreach ( $cpt_archive_settings as $post_type ) {
				$section       = 'memberlite_' . $post_type . '_archive_options';
				$post_type_obj = get_post_type_object( $post_type );
				$singular      = $post_type_obj->labels->singular_name;
				$plural        = $post_type_obj->labels->name;
				$inherit_id    = 'inherit_posts_archives_' . $post_type;
				$is_inherited  = function() use ( $inherit_id ) {
					return (bool) get_theme_mod( $inherit_id, true );
				};

				// Inherit from Posts & Archives ==
				self::add_memberlite_setting_control( $wp_customize, $inherit_id, __( 'Inherit from Posts & Archives', 'memberlite' ), $section, array(
					'type'              => 'checkbox',
					'default'           => true,
					'description'       => __( 'When checked, this post type uses the layout, breadcrumb, author block and prev/next settings from Posts & Archives and Breadcrumbs. Uncheck to control it separately.', 'memberlite' ),
					'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
				) );

				self::add_memberlite_layout_controls( $wp_customize, 'cpt_' . $post_type, sprintf(
					/* translators: %s: singular label for the post type, e.g. "Course" */
					__( 'Default Single %s Layout', 'memberlite' ),
					$singular
				), $section, array(
					'description' => __( 'Used on single items unless an item picks its own layout in the editor.', 'memberlite' ),
					/* translators: %s: singular label for the post type, e.g. "Course" */
					'ratio_label' => sprintf( __( 'Single %s Columns Ratio', 'memberlite' ), $singular ),
					'inherit'     => $inherit_id,
				) );

				if ( memberlite_cpt_has_archive_views( $post_type ) ) {
					self::add_memberlite_layout_controls( $wp_customize, 'cpt_' . $post_type . '_archive', sprintf(
						/* translators: %s: singular label for the post type, e.g. "Course" */
						__( 'Default %s Archive Layout', 'memberlite' ),
						$singular
					), $section, array(
						'description' => __( 'Used on the archive page and its category and tag pages.', 'memberlite' ),
						/* translators: %s: singular label for the post type, e.g. "Course" */
						'ratio_label' => sprintf( __( '%s Archive Columns Ratio', 'memberlite' ), $singular ),
						'inherit'     => $inherit_id,
					) );
				}

				if ( $post_type_obj->has_archive ) {
					self::add_memberlite_setting_control( $wp_customize, 'content_archives_' . $post_type, __( 'Archive Display', 'memberlite' ), $section, array(
						'type'        => 'radio',
						'default'     => $memberlite_defaults['content_archives'],
						'description' => __( 'Choose how posts are displayed on archive pages.', 'memberlite' ),
						'choices'     => self::get_archive_display_choices(),
						'active_callback' => function() use ( $is_inherited ) {
							return ! $is_inherited();
						},
					) );
				}

				// Breadcrumbs, author block and prev/next start from the Posts & Archives values.
				$display_controls = array(
					'post_breadcrumbs'    => sprintf(
						/* translators: %s: plural label for the post type, e.g. "Courses" */
						__( 'Breadcrumbs on Single %s', 'memberlite' ),
						$plural
					),
					'archive_breadcrumbs' => memberlite_cpt_has_archive_views( $post_type ) ? sprintf(
						/* translators: %s: singular label for the post type, e.g. "Course" */
						__( 'Breadcrumbs on %s Archives', 'memberlite' ),
						$singular
					) : '',
					'author_block'        => sprintf(
						/* translators: %s: plural label for the post type, e.g. "Courses" */
						__( 'Show Author Block on %s', 'memberlite' ),
						$plural
					),
					'memberlite_post_nav' => sprintf(
						/* translators: %s: plural label for the post type, e.g. "Courses" */
						__( 'Show Prev/Next on Single %s', 'memberlite' ),
						$plural
					),
				);
				$display_settings = memberlite_get_cpt_display_settings();

				foreach ( $display_controls as $setting => $label ) {
					if ( '' === $label ) {
						continue;
					}
					self::add_memberlite_setting_control( $wp_customize, $setting . '_' . $post_type, $label, $section, array(
						'type'              => 'checkbox',
						'default'           => (bool) get_theme_mod( $setting, $display_settings[ $setting ] ),
						'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
						'active_callback'   => function() use ( $is_inherited ) {
							return ! $is_inherited();
						},
					) );
				}
			}
		}
	}

	/**
	 * Sets page-related customizer settings
	 *
	 * @since 6.1.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @return void
	 */
	public static function set_customizer_page_settings( WP_Customize_Manager $wp_customize ) {
		// PAGE: Layout Heading ===============
		self::add_memberlite_heading( $wp_customize, 'memberlite_layout_pages_heading', __( 'Layout', 'memberlite' ), 'memberlite_page_options' );

		// PAGE: Page Layout + Columns Ratio ====
		self::add_memberlite_layout_controls( $wp_customize, 'page', __( 'Default Page Layout', 'memberlite' ), 'memberlite_page_options', array(
			'description' => __( 'Used on every page unless it picks its own layout in the editor. Your homepage uses Contained unless you pick one for it.', 'memberlite' ),
		) );

		// PAGE: Navigation Settings Heading ====
		self::add_memberlite_heading( $wp_customize, 'memberlite_navigation_pages_heading', __( 'Navigation Settings', 'memberlite' ), 'memberlite_page_options' );

		// PAGE: (prev/next links) Page Nav =====
		self::add_memberlite_setting_control( $wp_customize, 'memberlite_page_nav', __( 'Show Prev/Next on Single Pages', 'memberlite' ), 'memberlite_page_options', array(
			'type'              => 'checkbox',
			'default'           => true,
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_checkbox' ),
		) );

	}

	/**
	 * Layout picker and Columns Ratio control IDs, passed to customizer-controls.js.
	 *
	 * @since 8.0
	 * @var array[]
	 */
	public static $layout_controls = array();

	/**
	 * Choices for the Archive Display settings.
	 *
	 * @since 8.0
	 * @return array
	 */
	public static function get_archive_display_choices(): array {
		return array(
			'content' => __( 'Show Full Post Content', 'memberlite' ),
			'excerpt' => __( 'Show Post Excerpts', 'memberlite' ),
			'grid'    => __( 'Show Posts in a Grid', 'memberlite' ),
		);
	}

	/**
	 * Helper to add a layout picker and its Columns Ratio select for a layout context.
	 *
	 * The Columns Ratio only shows when the layout has a sidebar. With 'inherit', both controls
	 * hide while that checkbox setting is checked.
	 *
	 * @since 8.0
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @param string $context Layout context, see memberlite_get_layout_contexts().
	 * @param string $label
	 * @param string $section
	 * @param array  $args {
	 *     @type string $description Picker description.
	 *     @type string $ratio_label Columns Ratio label. Default 'Columns Ratio'.
	 *     @type string $inherit     Checkbox setting ID that hides both controls when checked.
	 * }
	 *
	 * @return void
	 */
	public static function add_memberlite_layout_controls( WP_Customize_Manager $wp_customize, string $context, string $label, string $section, $args = array() ): void {
		global $memberlite_defaults;

		$contexts = memberlite_get_layout_contexts();
		if ( empty( $contexts[ $context ] ) ) {
			return;
		}

		$args = wp_parse_args( $args, array(
			'description' => '',
			'ratio_label' => __( 'Columns Ratio', 'memberlite' ),
			'inherit'     => '',
		) );

		$layout_id  = $contexts[ $context ]['setting'];
		$ratio_id   = $contexts[ $context ]['columns_ratio'];
		$default    = $contexts[ $context ]['default'];
		$inherit_id = $args['inherit'];

		$is_inherited = function() use ( $inherit_id ) {
			return $inherit_id && (bool) get_theme_mod( $inherit_id, true );
		};

		$wp_customize->add_setting(
			$layout_id,
			array(
				'default'              => $default,
				'sanitize_callback'    => array( 'Memberlite_Customize', 'sanitize_select' ),
				'sanitize_js_callback' => array( 'Memberlite_Customize', 'sanitize_js_callback' ),
				'transport'            => 'refresh',
			)
		);

		$wp_customize->add_control(
			new Memberlite_Customize_Layout_Control(
				$wp_customize,
				$layout_id,
				array(
					'label'           => $label,
					'description'     => $args['description'],
					'section'         => $section,
					'choices'         => memberlite_get_layout_choices( $context ),
					'active_callback' => function() use ( $is_inherited ) {
						return ! $is_inherited();
					},
				)
			)
		);

		self::add_memberlite_setting_control( $wp_customize, $ratio_id, $args['ratio_label'], $section, array(
			'type'            => 'select',
			'default'         => isset( $memberlite_defaults[ $ratio_id ] ) ? $memberlite_defaults[ $ratio_id ] : '8-4',
			'description'     => __( 'Sets the content-to-sidebar width ratio. For example, "8x4" makes the content 8 units wide and the sidebar 4 units wide.', 'memberlite' ),
			'choices'         => memberlite_get_columns_ratio_choices(),
			'active_callback' => function() use ( $is_inherited, $layout_id, $default ) {
				return ! $is_inherited() && memberlite_layout_has_sidebar( get_theme_mod( $layout_id, $default ) );
			},
		) );

		self::$layout_controls[] = array(
			'layout'  => $layout_id,
			'ratio'   => $ratio_id,
			'inherit' => $inherit_id,
		);
	}

	/**
	 * Helper to add headings for organizational purposes
	 *
	 * @since 6.1.1
	 *
	 * @param object $wp_customize
	 * @param string $id
	 * @param string $label
	 * @param string $section
	 *
	 * @return void
	 */
	public static function add_memberlite_heading( WP_Customize_Manager $wp_customize, string $id, string $label, string $section, $args = array() ): void {
		$control_args = array(
			'label'    => $label,
			'section'  => $section,
			'priority' => $args['priority'] ?? 10,
			'settings' => array(),
		);
		if ( ! empty( $args['active_callback'] ) ) {
			$control_args['active_callback'] = $args['active_callback'];
		}
		$wp_customize->add_control(
			new Memberlite_Customize_Header_Control(
				$wp_customize,
				$id,
				$control_args
			)
		);
	}

	/**
	 * Helper to add a link control (no setting, just a rendered anchor)
	 *
	 * @since 7.0
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @param string $id
	 * @param string $label
	 * @param string $section
	 * @param string $url
	 *
	 * @return void
	 */
	public static function add_memberlite_link_control( WP_Customize_Manager $wp_customize, string $id, string $label, string $section, string $url ): void {
		$wp_customize->add_control(
			new Memberlite_Customize_Link_Control(
				$wp_customize,
				$id,
				array(
					'label'    => $label,
					'section'  => $section,
					'url'      => $url,
					'settings' => array(),
				)
			)
		);
	}

	/**
	 * Helper to add a notice control (no setting, just a rendered paragraph for informational purposes)
	 *
	 * @since 7.1
	 *
	 * @param WP_Customize_Manager $wp_customize
	 * @param string $id
	 * @param string $description
	 * @param string $section
	 *
	 * @return void
	 */
	public static function add_memberlite_notice_control( WP_Customize_Manager $wp_customize, string $id, string $description, string $section ): void {
		$wp_customize->add_control(
			new Memberlite_Customize_Notice_Control(
				$wp_customize,
				$id,
				array(
					'description' => $description,
					'section'     => $section,
					'settings'    => array(),
				)
			)
		);
	}

	/**
	 * Helper to add setting/control pairs for colors
	 *
	 * @since 6.1.1
	 *
	 * @param object $wp_customize
	 * @param string $id
	 * @param string $label
	 * @param string $setting_id
	 * @param array $args
	 *
	 * @return void
	 */
	public static function add_memberlite_color_control( WP_Customize_Manager $wp_customize, string $id, string $label, string $setting_id, $args = array() ): void {
		global $memberlite_defaults;

		// Define default arguments
		$defaults = array(
			'default'     => isset( $memberlite_defaults[ $setting_id ] ) ? $memberlite_defaults[ $setting_id ] : '',
			'description' => '',
		);

		// Merge passed args with defaults
		$args = wp_parse_args( $args, $defaults );

		// Add Setting
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'              => $args['default'],
				'sanitize_callback'    => array( 'Memberlite_Customize', 'sanitize_hex_color_no_hash' ),
				'sanitize_js_callback' => 'maybe_hash_hex_color',
				'transport'            => 'postMessage',
			)
		);

		// Add Control
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'       => $label,
					'description' => $args['description'],
					'section'     => 'colors',
					'settings'    => $setting_id,
				)
			)
		);
	}

	/**
	 * Helper to add_setting/control pairs for customizer fields
	 *
	 * @since 6.1.1
	 *
	 * @param object $wp_customize
	 * @param string $id
	 * @param string $label
	 * @param string $section
	 * @param $args
	 *
	 * @return void
	 */
	public static function add_memberlite_setting_control( WP_Customize_Manager $wp_customize, string $id, string $label, string $section, $args = array() ): void {
		global $memberlite_defaults;

		// Define default arguments for the setting and control
		$defaults = array(
			'default'           => isset( $memberlite_defaults[ $id ] ) ? $memberlite_defaults[ $id ] : false,
			'type'              => 'text',
			'choices'           => array(),
			'sanitize_callback' => array( 'Memberlite_Customize', 'sanitize_select' ), // Default to select/text
			'transport'         => 'refresh',
			'description'       => '',
		);

		// Merge passed args with defaults
		$args = wp_parse_args( $args, $defaults );

		// 1. Add Setting
		$wp_customize->add_setting(
			$id,
			array(
				'default'              => $args['default'],
				'sanitize_callback'    => $args['sanitize_callback'],
				'sanitize_js_callback' => array( 'Memberlite_Customize', 'sanitize_js_callback' ),
				'transport'            => $args['transport'],
			)
		);

		// 2. Add Control
		$control_args = array(
			'label'       => $label,
			'section'     => $section,
			'type'        => $args['type'],
			'choices'     => $args['choices'],
			'description' => $args['description'],
		);
		if ( ! empty( $args['active_callback'] ) ) {
			$control_args['active_callback'] = $args['active_callback'];
		}
		$wp_customize->add_control( $id, $control_args );
	}

	/**
	 * Call bloginfo to echo the site name.
	 * For use in a customizer callback above.
	 *
	 * @since 3.1
	 */
	public static function bloginfo_name() {
		bloginfo( 'name' );
	}

	/**
	 * Call bloginfo to echo the site description.
	 * For use in a customizer callback above.
	 *
	 * @since 3.1
	 */
	public static function bloginfo_description() {
		bloginfo( 'description' );
	}

	/**
	 * Convert colors from customizer into CSS variables that output in the header
	 *
	 * @return void
	 */
	public static function header_output() {
		$content_width    = $GLOBALS['content_width'] . 'px';
		$header_font      = memberlite_get_font( 'header_font', true );
		$body_font        = memberlite_get_font( 'body_font', true );

		// Get active colors based on selected scheme
		$active_colors = memberlite_get_active_colors();
		$override_pmpro_colors = get_theme_mod( 'memberlite_pmpro_color_override' );
		$override_pmpro_button_style = get_theme_mod( 'memberlite_pmpro_button_style_override' );
		?>
		<!--Customizer CSS-->
		<style id="memberlite-customizer-css" type="text/css">
			:root {
				color-scheme: <?php echo memberlite_is_dark_color( $active_colors['background_color'] ) ? 'dark' : 'light'; ?>;
				--memberlite-content-width: <?php echo esc_html( $content_width ); ?>;
				--memberlite-body-font: <?php echo esc_html( $body_font ); ?>, sans-serif;
				--memberlite-header-font: <?php echo esc_html( $header_font ); ?>, sans-serif;
			<?php
			$color_map = memberlite_get_color_preset_map();
			foreach ( $color_map as $setting_key => $preset ) {
				$value = $active_colors[ $setting_key ] ?? '';
				if ( empty( $value ) || 'blank' === $value ) {
					continue;
				}
				echo "\t\t\t\t--memberlite-color-" . esc_attr( $preset['css_var'] ) . ': #' . esc_attr( $value ) . ";\n";
			}
			?>
				--memberlite-color-white: #ffffff;

			<?php if ( defined( 'PMPRO_VERSION' ) ) {
				$pmpro_style_variation = get_option( 'pmpro_style_variation', 'variation_1' );

				if ( $override_pmpro_colors ) : ?>
					/* PMPro color vars */
					<?php
					foreach ( memberlite_pmpro_get_color_override_vars() as $pmpro_var => $pmpro_value ) {
						echo esc_attr( $pmpro_var ) . ': ' . esc_attr( $pmpro_value ) . ";\n\t\t\t\t\t";
					}
					?>
				<?php endif; ?>

				<?php if ( $override_pmpro_button_style && $pmpro_style_variation === 'variation_1' ) : ?>
					/*
					* PMPro button style override — scoped to buttons only, not containers.
					* Will not apply on PMPro 3.8.3 and older. Undefined CSS variables will fail silently.
					* Does not apply when PMPro design settings are set to Minimal/High Contrast.
					*/
					--pmpro--btn--border-radius: var(--wp--custom--button--radius);
					--pmpro--btn--top-bottom-padding: var(--wp--custom--button--padding-block);
					--pmpro--btn--left-right-padding: var(--wp--custom--button--padding-inline);
				<?php endif; ?>
			<?php } //end of PMPRO_VERSION check ?>
			}
			<?php if ( defined( 'PMPRO_VERSION' ) && $override_pmpro_colors ) : ?>
			<?php echo memberlite_pmpro_get_button_color_override_css() . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded CSS. ?>
			<?php endif; ?>
		</style>
		<!--/Customizer CSS-->
		<?php
	}

	/**
	 * Localize $memberlite_defaults for use in the customizer live preview JS
	 *
	 * @return void
	 */
	public static function live_preview() {
		global $memberlite_defaults;

		wp_register_script(
			'Memberlite_Customizer',
			MEMBERLITE_URL . '/js/customizer.js',
			array( 'jquery', 'customize-preview' ),
			MEMBERLITE_VERSION,
			true
		);

		// Localize the script with new data
		wp_localize_script( 'Memberlite_Customizer', 'memberlite_defaults', $memberlite_defaults );

		// Localize the WP preset slug map so JS can build --wp--preset--color--{slug} var names.
		wp_localize_script( 'Memberlite_Customizer', 'memberlite_preset_slugs', memberlite_get_color_preset_slugs() );

		// Localize the css_var suffixes so JS can build --memberlite-color-{css_var} var names.
		wp_localize_script( 'Memberlite_Customizer', 'memberlite_css_vars', memberlite_get_color_css_vars() );

		wp_enqueue_script( 'Memberlite_Customizer' );
	}

	/**
	 * Get all available fonts from theme.json font families.
	 *
	 * Wrapper for memberlite_get_fonts() kept for backwards compatibility.
	 *
	 * @since 7.0.1
	 * @return array Associative array of slug => display name.
	 */
	public static function get_all_fonts() {
		return memberlite_get_fonts();
	}


	/**
	 * Sanitize Checkbox input values
	 *
	 * @since Memberlite 3.0
	 */
	public static function sanitize_checkbox( $input ) {
		if ( $input ) {
			$output = '1';
		} else {
			$output = false;
		}

		return $output;
	}

	/**
	 * Sanitize Text input values
	 *
	 * @since Memberlite 3.0
	 */
	public static function sanitize_js_callback( $value ) {
		$value = esc_js( $value );

		return $value;
	}

	/**
	 * Sanitize select and radio fields. Based on (https://github.com/WPTRT/code-examples/blob/master/customizer/sanitization-callbacks.php#L262-L288)
	 *
	 * Updated to use sanitize_text_field instead of sanitize_key since we have select fields with uppercase keys
	 *
	 * @param string $input Slug to sanitize.
	 * @param WP_Customize_Setting $setting Setting instance.
	 *
	 * @return string Sanitized slug if it is a valid choice; otherwise, the setting default.
	 * @since Memberlite 3.1
	 *
	 * - Sanitization: select
	 * - Control: select, radio
	 *
	 * Sanitization callback for 'select' and 'radio' type controls. This callback sanitizes `$input`
	 * as text, and then validates `$input` against the choices defined for the control.
	 *
	 * @see sanitize_text_field()        https://developer.wordpress.org/reference/functions/sanitize_text_field/
	 * @see $wp_customize->get_control() https://developer.wordpress.org/reference/classes/wp_customize_manager/get_control/
	 *
	 */
	public static function sanitize_select( $input, $setting ) {
		$input   = sanitize_text_field( $input );
		$choices = $setting->manager->get_control( $setting->id )->choices;

		// If the input is a valid key, return it; otherwise, return the default.
		return ( array_key_exists( $input, $choices ) ? $input : $setting->default );
	}

	/**
	 * Sanitize a hex color without hash and lowercase it.
	 *
	 * Wraps sanitize_hex_color_no_hash() and ensures the
	 * returned value is always lowercase.
	 *
	 * @since 7.0
	 *
	 * @param string $color Hex color value without hash.
	 * @return string|null Sanitized lowercase hex color or null.
	 */
	public static function sanitize_hex_color_no_hash( $color ) {
		$color = sanitize_hex_color_no_hash( $color );
		if ( $color ) {
			$color = strtolower( $color );
		}
		return $color;
	}

	/**
	 * Sanitization callback for color schemes.
	 *
	 * @since 7.0
	 *
	 * @param string $value Color scheme name value.
	 * @return string Color scheme name.
	 */
	public static function sanitize_color_scheme( $value ) {
		$color_schemes = memberlite_get_color_scheme_choices();

		if ( ! array_key_exists( $value, $color_schemes ) ) {
			$value = 'default';
		}

		return $value;
	}

	/**
	 * Sanitization callback text that may contain links
	 *
	 * @param string $value string to sanitize.
	 *
	 * @return string sanitized string.
	 * @since Memberlite 2.0
	 *
	 */
	public static function sanitize_text_with_links( $value ) {
		$allowed_html = array(
			'a'    => array(
				'class' => array(),
				'href'  => array(),
				'title' => array(),
			),
			'span' => array(
				'class' => array(),
			),
			'time' => array(
				'class'    => array(),
				'datetime' => array(),
			),
		);

		return wp_kses( $value, $allowed_html );
	}

	public static function sanitize_js_text_with_links( $value ) {
		$allowed_html = array(
			'a' => array(
				'class' => array(),
				'href'  => array(),
				'title' => array(),
			),
		);

		return esc_js( wp_kses( $value, $allowed_html ) );
	}

	/**
	 * Binds JS listener to make Customizer color_scheme control.
	 *
	 * Passes color scheme data as colorSchemes global.
	 *
	 * @since 7.0
	 */
	public static function customizer_controls_js() {
		wp_enqueue_script(
			'Memberlite_Customizer-controls',
			MEMBERLITE_URL . '/js/customizer-controls.js',
			array( 'customize-controls', 'iris', 'underscore', 'wp-util', 'wp-color-picker' ),
			MEMBERLITE_VERSION,
			true
		);

		// Pass color schemes to JS - convert to format JS expects
		$schemes    = memberlite_get_color_schemes();
		$js_schemes = array();

		foreach ( $schemes as $key => $scheme ) {
			$js_schemes[ $key ] = array(
				'label'  => $scheme['label'],
				'colors' => $scheme['colors'],
			);
		}

		wp_localize_script( 'Memberlite_Customizer-controls', 'colorSchemes', $js_schemes );
		wp_localize_script( 'Memberlite_Customizer-controls', 'colorSettingKeys', memberlite_get_color_setting_keys() );
		wp_localize_script( 'Memberlite_Customizer-controls', 'memberlite_preset_slugs', memberlite_get_color_preset_slugs() );
		wp_localize_script( 'Memberlite_Customizer-controls', 'memberlite_cpt_archive_slugs', memberlite_get_customizer_cpts() );
		wp_localize_script( 'Memberlite_Customizer-controls', 'memberliteLayoutControls', self::$layout_controls );

		wp_enqueue_style(
			'memberlite-customizer-css',
			get_template_directory_uri() . '/css/customizer.css',
			array(),
			MEMBERLITE_VERSION
		);
	}
}

/**
 * Custom Control for displaying a header within a Customizer Section
 *
 * @since 6.1.1
 */
if ( class_exists( 'WP_Customize_Control' ) ) {
	class Memberlite_Customize_Header_Control extends WP_Customize_Control {
		public function render_content() {
			echo '<span class="customize-control-title settings-heading">' . esc_html( $this->label ) . '</span>';
		}
	}

	class Memberlite_Customize_Link_Control extends WP_Customize_Control {
		public $type = 'memberlite_link';
		public $url  = '';

		public function render_content() {
			echo '<a href="' . esc_url( $this->url ) . '" target="_blank" class="button button-secondary">' . esc_html( $this->label ) . '</a>';
		}
	}

	/**
	 * Layout picker: a radio group with a thumbnail for each layout.
	 *
	 * @since 8.0
	 */
	class Memberlite_Customize_Layout_Control extends WP_Customize_Control {
		public $type = 'memberlite_layout';

		public function render_content() {
			if ( empty( $this->choices ) ) {
				return;
			}

			$name     = '_customize-radio-' . $this->id;
			$label_id = $name . '-label';
			?>
			<span class="customize-control-title" id="<?php echo esc_attr( $label_id ); ?>"><?php echo esc_html( $this->label ); ?></span>
			<?php if ( ! empty( $this->description ) ) { ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php } ?>
			<div class="memberlite-layout-picker" role="radiogroup" aria-labelledby="<?php echo esc_attr( $label_id ); ?>">
				<?php foreach ( $this->choices as $value => $label ) { ?>
					<label class="memberlite-layout-option">
						<input type="radio" value="<?php echo esc_attr( $value ); ?>" name="<?php echo esc_attr( $name ); ?>" <?php $this->link(); ?> <?php checked( $this->value(), $value ); ?> />
						<span class="memberlite-layout-thumb memberlite-layout-thumb-<?php echo esc_attr( $value ); ?>" aria-hidden="true">
							<span class="memberlite-layout-thumb-header"></span>
							<span class="memberlite-layout-thumb-body">
								<span class="memberlite-layout-thumb-content"></span>
								<span class="memberlite-layout-thumb-sidebar"></span>
							</span>
							<span class="memberlite-layout-thumb-footer"></span>
						</span>
						<span class="memberlite-layout-option-label"><?php echo esc_html( $label ); ?></span>
					</label>
				<?php } ?>
			</div>
			<?php
		}
	}

	class Memberlite_Customize_Notice_Control extends WP_Customize_Control {
		public $type = 'memberlite_notice';

		public function render_content() {
			echo '<p>' . esc_html( $this->description ) . '</p>';
		}
	}
}

// Setup the Theme Customizer settings and controls...
add_action( 'customize_register', array( 'Memberlite_Customize', 'register' ) );
add_action( 'customize_controls_enqueue_scripts', array( 'Memberlite_Customize', 'customizer_controls_js' ) );

// Output custom CSS to live site
add_action( 'wp_head', array( 'Memberlite_Customize', 'header_output' ) );

// Enqueue live preview javascript in Theme Customizer admin screen
add_action( 'customize_preview_init', array( 'Memberlite_Customize', 'live_preview' ) );

/**
 * When the color scheme changes, save all colors to theme_mods.
 *
 * This ensures the individual color settings are always the source of truth.
 *
 * @since 7.0
 */
add_action( 'customize_save_after', 'memberlite_save_scheme_colors' );

function memberlite_save_scheme_colors( WP_Customize_Manager $wp_customize ) {
	$scheme_setting = $wp_customize->get_setting( 'memberlite_color_scheme' );

	if ( ! $scheme_setting ) {
		return;
	}

	$scheme_key = $scheme_setting->value();

	// Don't save colors if it's custom mode
	if ( 'custom' === $scheme_key ) {
		return;
	}

	// Get the scheme colors
	$scheme_colors = memberlite_get_scheme_colors( $scheme_key );

	if ( ! $scheme_colors ) {
		return;
	}

	// Save all colors to theme_mods
	foreach ( $scheme_colors as $key => $value ) {
		// Skip header_textcolor if currently 'blank' (user chose to hide site title/tagline)
		if ( $key === 'header_textcolor' && get_theme_mod( 'header_textcolor' ) === 'blank' ) {
			continue;
		}

		$value = strtolower( ltrim( $value, '#' ) );

		set_theme_mod( $key, $value );
	}
}

/**
 * When a CPT stops inheriting from Posts & Archives, save its display settings.
 *
 * The Customizer only saves settings that changed, so any CPT display setting
 * left untouched gets the current Posts & Archives value. After that, changing
 * a Posts & Archives setting no longer affects the CPT.
 *
 * @since 8.0.1
 */
add_action( 'customize_save_after', 'memberlite_save_cpt_display_settings' );

function memberlite_save_cpt_display_settings() {
	$mods             = get_theme_mods();
	$display_settings = memberlite_get_cpt_display_settings();

	foreach ( memberlite_get_customizer_cpts() as $post_type ) {
		if ( memberlite_cpt_inherits_posts_archives( $post_type ) ) {
			continue;
		}

		foreach ( $display_settings as $setting => $default ) {
			if ( ! array_key_exists( $setting . '_' . $post_type, $mods ) ) {
				set_theme_mod( $setting . '_' . $post_type, (bool) get_theme_mod( $setting, $default ) );
			}
		}
	}
}

/**
 * Output the floating back-to-top button in wp_footer.
 * Visibility is controlled by JS (scroll position + IntersectionObserver on the footer).
 * (Turned on in Customizer > General Settings)
 *
 * @version 7.1
 * @return void
 */
function memberlite_floating_back_to_top() {
	global $memberlite_defaults;

	if ( empty( get_theme_mod( 'memberlite_back_to_top', $memberlite_defaults['memberlite_back_to_top'] ) ) ) {
		return;
	}

	if ( 'floating' !== get_theme_mod( 'memberlite_back_to_top_style', $memberlite_defaults['memberlite_back_to_top_style'] ) ) {
		return;
	}

	$label = apply_filters(
		'memberlite_back_to_top',
		'<i class="fa fa-chevron-up" aria-hidden="true"></i><span class="screen-reader-text">' . esc_html__( 'Back to Top', 'memberlite' ) . '</span>'
	);

	if ( empty( $label ) ) {
		return;
	}

	$allowed_html = array(
		'i'    => array( 'class' => array(), 'aria-hidden' => array() ),
		'span' => array( 'class' => array() ),
	);

	echo '<a class="memberlite-back-to-top floating" href="#page">' . wp_kses( $label, $allowed_html ) . '</a>';
}
add_action( 'wp_footer', 'memberlite_floating_back_to_top' );
