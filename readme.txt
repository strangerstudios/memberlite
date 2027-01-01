=== Memberlite ===
Contributors: kimannwall, strangerstudios
Requires at least: 6.4
Tested up to: 7.1.5
Requires PHP: 7.4
Stable tag: 8.0.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: one-column, two-columns, left-sidebar, right-sidebar, flexible-header, custom-background, custom-colors, custom-header, custom-menu, custom-logo, editor-style, featured-images, footer-widgets, theme-options, threaded-comments, translation-ready, e-commerce

== Description ==
=Build a Professional WordPress Membership Site=
Memberlite is the ideal theme for your membership site - packed with integration for top plugins including Paid Memberships Pro and LifterLMS. It's fully customizable with your logo, colors, fonts, and more global layout settings. Memberlite is responsive, clean and minimal.

== Copyright ==

Memberlite WordPress Theme, Copyright (C) 2018 - 2026 Stranger Studios, LLC and other contributors
Memberlite is distributed under the terms of the GNU GPL

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Memberlite WordPress Theme bundles or has used original or modified code from the following third-party resources:

Font Awesome icons Copyright Dave Gandy
License: CC BY 4.0 License
Source: https://fontawesome.com/license

Font Awesome CSS Copyright Dave Gandy
License: MIT License
Source: https://fontawesome.com/license

Paid Memberships Pro icon and templates
License: GPLv2
Source: https://www.paidmembershipspro.com/paid-memberships-pro-is-100-gpl-and-why/

bbPress icon, CSS and templates
License: GPLv2
Source: https://bbpress.org/about/gpl/

BuddyPress CSS and templates
License: GPLv2
Source: https://buddypress.org/about/gpl/

WooCommerce CSS and templates
License: GPLv3
Source: https://github.com/woocommerce/woocommerce/blob/master/license.txt

The Events Manager icon
License: GPLv3
Source: https://eventsmanagerpro.com/terms-conditions/

== Getting Started ==
Memberlite makes it easy to customize the appearance and layout of your site using the Theme Customization Screen (Appearance > Customize).

== Adding Your Logo ==
Use the Customize > Site Identity screen to add a custom logo (formatted for retina display), update your Site Title and Tagline, and toggle the display of your Site Title & Tagline.

[Explore Documentation on Custom Headers in Memberlite](https://www.paidmembershipspro.com/documentation/memberlite/site-branding/)

== Customize the Theme ==
Use Appearance > Customize to change layouts, fonts, colors, header and footer variations, the copyright message and more. Set layout and banner options for a single page or post in the block editor sidebar.

[Explore Documentation on Customizing Memberlite »](https://www.paidmembershipspro.com/documentation/memberlite/customize/)

== Using Child Themes ==
If you need to customize the theme beyond theme settings, use a child theme.

[Memberlite Child Theme Downloads »](https://www.paidmembershipspro.com/documentation/download/) | [Create a Child Theme for Memberlite »](https://www.paidmembershipspro.com/memberlite-child-theme/)

== Using an AI Agent ==
If you manage your site with an AI coding agent, such as Claude Code, Codex or Cursor, point it to `wp-content/themes/memberlite/AGENTS.md`. It explains how to customize Memberlite safely and links to `DESIGN.md`, the theme's design and customization reference. Agents that start in your site's root folder may not find it on their own, so add this line to the instructions file there (`AGENTS.md` or `CLAUDE.md`): "Before changing the Memberlite theme or its settings, read wp-content/themes/memberlite/AGENTS.md."

== Integrated Plugins ==
Memberlite is built for Paid Memberships Pro, with styles and color settings that match PMPro's frontend pages to your site. It also recognizes the PMPro Courses, Lessons, Series, and Events post types.

Memberlite includes formatting for LifterLMS, WooCommerce, bbPress, and BuddyPress when they're active.

[Install Paid Memberships Pro »](https://www.paidmembershipspro.com/documentation/download/)

== External Services ==
Memberlite connects to these services run by Stranger Studios, the makers of Memberlite and Paid Memberships Pro:

* **Theme updates:** license.paidmembershipspro.com, to check for a new Memberlite version. This runs when WordPress checks for theme updates, at most once a day. Like any WordPress request, it includes your site's URL.
* **Translations:** translate.strangerstudios.com, to download Memberlite translations, when you open the Themes, Plugins or Updates screen.
* **Starter templates:** new.pmpro.site, when you open Memberlite > Templates. Your site downloads the template list, at most once every 12 hours, and your browser loads the template screenshots from the same server. Preview opens templates.pmpro.site, and Try it free opens new.pmpro.site.

No other information about your site or its members is sent.

== Changelog ==

= 8.0.2 - 2026-11-29 =
* SECURITY: The `[memberlite_subpagelist]` and `[memberlite_recent_posts]` shortcodes only list publicly viewable post types. Before, a user who could preview a draft could use them to list items from non-public post types. #405 @kimcoleman
* FEATURE: Added a motion layer: links and buttons fade between colors, buttons press in, arrow buttons nudge, accordions, Details blocks and header submenus open and close smoothly, and same-site page changes crossfade. Turn it off with the new Add Subtle Motion setting in Appearance > Customize > General (on by default) or for one section with the `memberlite-no-motion` class. Nothing moves for visitors who prefer reduced motion. Adds motion tokens in `theme.json`, the `memberlite_has_motion` filter and an optional `memberlite-motion` in-view script for child themes. See the Motion section of `DESIGN.md`. #406 @kimcoleman
* FEATURE: Posts and custom post types have a {Type} Settings panel in the block editor (for example, Post Settings or Course Settings) to hide the masthead banner, breadcrumbs and prev/next navigation. Custom post types can also hide the title and set the masthead text alignment. Pages keep the Page Settings panel, with shorter labels: Hide Title, Hide Breadcrumbs and Hide Prev/Next Navigation. #415 @kimcoleman
* ENHANCEMENT: With Override PMPro Colors on, PMPro's buttons use the Button color instead of the Primary color, so they match the rest of the site. PMPro's outline buttons, text links and pagination also use the Button color. #404, #410 @kimcoleman
* ENHANCEMENT: The `memberlite_get_display_theme_mod()` function takes an optional `$post_type` parameter. Added `memberlite_masthead_has_title()`. #415 @kimcoleman
* ENHANCEMENT: Memberlite > Dashboard's View Theme Demo link goes to templates.pmpro.site, and the Site Branding and Customizing docs links go to the current Customize docs page. #401, #413 @kimcoleman
* ENHANCEMENT: Updated "Tested up to" to WordPress 7.1.5. @kimcoleman
* BUG FIX: Full-width blocks on phones no longer run past the screen edge in sidebar layouts. Only full-width blocks in the content column get the negative side margin now; header and footer variations and other full-width content outside `.columns` don't. Child themes that patched the footer overflow can remove that fix. #409 @kimcoleman
* BUG FIX: Wide and full-width blocks no longer cause a horizontal scrollbar in browsers that show a classic scrollbar. #408 @kimcoleman
* BUG FIX: Centered images keep their top and bottom block spacing. #407 @kimcoleman
* BUG FIX: Sidebar layouts keep the space above the content and sidebar when the masthead banner is hidden. #412 @kimcoleman
* BUG FIX: Hiding the masthead with the `memberlite_banner_show` filter also adds the `memberlite-banner-hidden` body class. #411 @kimcoleman
* BUG FIX: The member menu's Log In and Log Out links return you to the right page when the URL has more than one query parameter or non-ASCII characters, or on a subdirectory install. The `memberlite_login_redirect_to` and `memberlite_logout_redirect_to` filters now receive an unescaped URL. #414 @kimcoleman
* BUG FIX: Slanted Group blocks with a gradient preset no longer show a band of the gradient's first color above the slant. #402 @kimcoleman

= 8.0.1 - 2026-11-12 =
* FEATURE: Added seven gradient presets built from the color scheme, so they follow scheme changes. They replace core's gradients in the block editor picker; content that already uses core gradients is unaffected. #397 @kimcoleman
* FEATURE: Added background textures (Grain, Paper, Dots, Grid, Lines, Waves) with Subtle and Bold intensity, set from a new Texture panel in the Styles tab of Group, Columns, Column and Cover blocks or with `memberlite-texture-*` classes. #397 @kimcoleman
* FEATURE: Added Slant: Bottom Right and Slant: Bottom Left block styles to the Group block. #397 @kimcoleman
* FEATURE: Custom post types can set their own Breadcrumbs, Author Block and Prev/Next settings in the Customizer when "Inherit from Posts & Archives" is unchecked. #395 @kimcoleman
* ENHANCEMENT: Added `DESIGN.md`, a guide to the theme's colors, gradients, textures, block styles, typography and spacing presets for people and AI agents building with Memberlite. #397 @kimcoleman
* ENHANCEMENT: Added notes for AI coding agents (`AGENTS.md`, with a `CLAUDE.md` that imports it) and a "Customizing a Memberlite site" section in `DESIGN.md` covering layouts, header and footer variations, hooks and what changed in 8.0. A new Using an AI Agent box on Memberlite > Dashboard shows where to find them. #399 @kimcoleman
* ENHANCEMENT: Button hover, focus and active colors now come from each button's own color instead of one shared hover color, for Memberlite buttons and block buttons with a palette color. Keyboard focus shows a 2px ring, and a clicked button no longer stays dark. Removed the unused `--memberlite-hover-brightness` CSS variable. #391 @kimcoleman
* ENHANCEMENT: Recognize the PMPro Events `pmpro_event` post type, with its own Customizer section and the block editor Layout panel. #394 @kimcoleman
* ENHANCEMENT: With Override PMPro Colors on, PMPro cards use the site background color, so they match pages with an off-white background. #396 @kimcoleman
* ENHANCEMENT: Breadcrumbs on single items of a hierarchical custom post type show the item's parents. #395 @kimcoleman
* ENHANCEMENT: Moved the Banner Image panel below Page Settings in the block editor sidebar. #389 @kimcoleman
* ENHANCEMENT: Memberlite > Dashboard has new boxes for Header and Footer Variations, Block Patterns, and Import, Export and Reset, with links to the docs, and a Need Help With Your Site? box about PMPro Max. The welcome text now helps you get started instead of describing the theme. @kimcoleman
* ENHANCEMENT: The readme's Integrated Plugins section now lists the plugins Memberlite styles, without install links for third-party plugins. Removed Events Manager, which Memberlite has no styles for. @kimcoleman
* ENHANCEMENT: Removed the Recommended Plugins section from Memberlite > Dashboard. The `memberlite_plugins_recommended` and `memberlite_plugins_integrated` filters and the `memberlite_plugins_recommended_additional` and `memberlite_plugins_integrated_additional` actions no longer run and show a deprecation notice when used, and `memberlite_plugin_action_button()` is deprecated. @kimcoleman
* ENHANCEMENT: Updated "Tested up to" to WordPress 7.1.4. @kimcoleman
* BUG FIX: Memberlite > Dashboard no longer refers to the removed Customize > Memberlite Options screen. @kimcoleman
* BUG FIX: Interior pages no longer print the site title as a second `<h1>`. The site title is an `<h1>` on the front page and a `<span>` elsewhere, filterable with the new `memberlite_site_title_tag` filter. The header-04 and header-06 patterns no longer use an `<h1>` for the site title. #392 @kimcoleman
* BUG FIX: Removed `word-break: break-word` from text elements so short words, like the site title in the header, no longer break mid-word at narrow widths. Long URLs and words still wrap. #393 @kimcoleman

= 8.0 - 2026-10-28 =

Memberlite 8.0 replaces the layout page templates and the classic Memberlite Settings meta box with layout settings in the Customizer and block editor panels. Existing sites are migrated on update and keep their look, with the exceptions listed under NOTE below. Review Memberlite > Alerts after updating.

* FEATURE: Layout settings: one layout model (Right Sidebar, Left Sidebar, Narrow, Contained, Full Width) for pages, posts, archives, search results and custom post types, set in the Customizer and per item in a new Layout panel in the block editor sidebar. #368 @kimcoleman
* FEATURE: Removed the Content/Sidebar, Sidebar/Content, Narrow Width, Full Width, Fluid Width and Landing Page templates. Pages using them are moved to the matching layout on update. A child theme that ships its own copy of a template keeps it. #370 #376 @kimcoleman
* FEATURE: Removed the classic Memberlite Settings meta box. Show/hide banner, title and breadcrumbs and masthead text alignment are in the block editor's Page Settings panel. The banner description, right column, bottom banner, extra padding, page icon and landing page fields are no longer shown; saved values are kept as custom fields, and code recipes to show them again are in the docs. #338 #376 @RachelRVasquez @kimcoleman
* FEATURE: Added Memberlite > Alerts, which lists content an update changed or settings that are no longer used, with a "Learn more" link and a one-click fix where there is one. #375 #382 @kimcoleman
* FEATURE: Moved the Banner Image setting from a meta box to a Banner Image panel in the block editor sidebar on every post type. #378 @kimcoleman
* FEATURE: Starter site patterns: 20+ new block patterns with new pattern categories and site-type tags, and a design review of every pattern. #343 #355 @RachelRVasquez @kimcoleman
* FEATURE: New color schemes and a distinct, readable action color for every scheme. #327 @RachelRVasquez
* FEATURE: New block styles for several core blocks, and a Card block style for groups, columns, query loop items and the PMPro Single Level block that follows the PMPro card design. #329 #367 @RachelRVasquez @kimcoleman
* FEATURE: New Customizer setting for global button styles. #333 @RachelRVasquez
* FEATURE: New `background` and `shape` attributes for the `[fa]` shortcode, so icons can sit in a colored circle or rounded square. #331 @RachelRVasquez
* ENHANCEMENT: Block pattern text is now translatable. #356 @kimcoleman
* ENHANCEMENT: Improved accessibility of post, paging and page navigation: landmark labels and headings that match core, and hidden "Previous post:" / "Next post:" text on links. #352 @kimcoleman
* ENHANCEMENT: The block editor color palette no longer hides Memberlite colors that match another color in the current scheme, and colors added by child themes, plugins and snippets now appear in it. #339 #346 #371 @RachelRVasquez @kimcoleman
* ENHANCEMENT: The default block gap is now 30px (spacing 20) instead of 40px, so spacing in the editor matches the front end. #380 @kimcoleman
* ENHANCEMENT: Removed the divider between parent menu links and their submenu toggle. #364 @kimcoleman
* ENHANCEMENT: List markers line up with the text above them, and lists keep their indent inside groups. #362 @kimcoleman
* ENHANCEMENT: Theme update checks fall back to cached update info and back off when the license server can't be reached, and the `memberlite_get_update_info_timeout` filter now takes effect. #372 #373 @kimcoleman
* ENHANCEMENT: Per-CPT layout settings now apply to that post type's taxonomy archives. #349 @kimcoleman
* ENHANCEMENT: Updated Font Awesome from 7.2.0 to 7.3.1, adding 22 brand icons. @kimcoleman
* SECURITY: Theme package downloads from the license server now use SSL verification. Removed `memberlite_http_request_args_for_update_info()`. #381 @kimcoleman
* SECURITY: Added a nonce and capability check to dismissing the welcome notice. #377 @kimcoleman
* BUG FIX: Fixed a fatal error when theme update info couldn't be fetched. #345 @flintfromthebasement
* BUG FIX: Search results and 404 pages now use the global footer. #344 @flintfromthebasement
* BUG FIX: Restored the `memberlite_get_banner_image` and `memberlite_banner_image_src` filters dropped in 7.0. #347 @kimcoleman
* BUG FIX: Third-level sub-menus now grow to fit their items. #348 @kimcoleman
* BUG FIX: Banner, breadcrumb and sidebar settings are no longer read from an unrelated post on category, tag and author archives. #359 @kimcoleman
* BUG FIX: Restored the left sidebar layout on pages. #365 @kimcoleman
* BUG FIX: Page navigation, the edit link and comments are contained on full-width pages. #366 @kimcoleman
* BUG FIX: Fixed header background image cropping, its CSS sizing and the recommended size in the Customizer. #337 @kimcoleman
* BUG FIX: Fixed "invisible" primary color against the site background in some schemes, and text and icon contrast in patterns across color schemes. #340 #342 @RachelRVasquez
* BUG FIX: Default separators keep their spacing, and custom separator styles have the right width in the editor. #361 @kimcoleman
* BUG FIX: Image blocks keep core's figure margin. #335 @RachelRVasquez
* BUG FIX: An empty or invalid saved columns ratio falls back to the default instead of breaking the content and sidebar columns. #384 @kimcoleman
* BUG FIX: Memberlite buttons and block buttons inside PMPro cards keep their text color. #385 @kimcoleman
* BUG FIX: The document settings panel script only loads in the post editor, fixing a notice on Appearance > Widgets. #363 @kimcoleman
* BUG FIX: Removed an unsupported prop from the masthead alignment control. #369 @kimcoleman
* REFACTOR: Moved the theme.json color palette filter into `inc/colors.php`. #371 @kimcoleman
* REFACTOR: Editor styles load with `add_editor_style()`; `memberlite_enqueue_block_assets()` is deprecated. #329 @RachelRVasquez
* REFACTOR: `package-lock.json` is no longer tracked, and `AGENTS.md` is left out of release zips. #379 #383 @kimcoleman
* NOTE: Homepage layout on sites with Pages set to No Sidebar. If your homepage is a static page on the default template, it now uses the Contained layout (up to 1230px wide) instead of the narrow centered column (about 800px). To get the old look back, edit the homepage and choose Narrow in the Layout panel.
* NOTE: The Grid archive display now fits columns to the content area. On archives without a sidebar, grids show 2 columns from about 580px wide (was 768px) and 3 columns from about 860px (was 1160px). Phones and screens 1160px and wider look the same.
* NOTE: Groups, rows, stacks, grids and column contents that don't set their own block spacing now have 30px gaps instead of 40px.
* NOTE: Removed the bottom margin on single pages and posts (`.hentry`), so they're about 50px shorter. #336 @RachelRVasquez @kimcoleman
* NOTE: Memberlite > Alerts lists pages that used the removed page settings. Code recipes to show those settings again: https://www.paidmembershipspro.com/memberlite-legacy-page-settings/

= 7.1.2 - 2026-07-02 =

* FEATURE: Added new Customizer layout settings for Other Post Types, including support for inheriting Posts & Archives settings by default. #303 #317 #318 @RachelRVasquez
* ENHANCEMENT: Wrapped the text attribute in the `memberlite_btn` shortcode with `esc_html` to prevent XSS. #321 @kimcoleman
* ENHANCEMENT: Improved custom post type layout support across archives and single views, including sidebar, column ratio, archive layout and safer fallback behavior. #303 #305 #317 #318 @RachelRVasquez
* ENHANCEMENT: Added support for exporting and importing more site identity settings, and improved help text in the import/export tool. #307 #311 #316 @RachelRVasquez @kimcoleman
* ENHANCEMENT: Added one-time copying of parent theme mods when activating a Memberlite child theme. #313 @kimcoleman
* ENHANCEMENT: Outline button styling and 16:9 image handling improvements. #309 #312 @kimcoleman
* ENHANCEMENT: Adjusted footer pattern 04 link color contrast in dark color schemes. #302 @kimcoleman
* ENHANCEMENT: Resolved accessibility issue where the `aria-labelledby="page-title"` was tied to the banner instead of the post/page title. #295 @RachelRVasquez
* ENHANCEMENT: Added admin column helper functions for header variation management. (This feature already existed for footer variations in 7.1) #297 @RachelRVasquez
* BUG FIX: Fixed bbPress search/sidebar inheritance behavior. #315 @kimcoleman
* BUG FIX: Fixed banner display and removed the hyperlink wrapping the banner. #314 @kimcoleman
* BUG FIX: Fixed footer variation handling for custom post type single views. #305 @RachelRVasquez
* BUG FIX: Fixed third-party JS-only blocks being removed from allowed blocks when we tried to restrict the Nav Menu and Member Info blocks to header and footer variation posts. #298 @dparker1005
* REFACTOR: Make `.entry-title` a global style with zero margin. This ensures the CPT archive's two-column layout is horizontally aligned under the banner/masthead. #326 @RachelRVasquez
* REFACTOR: The `memberlite_footer_add_used_by_column` function released in 7.1 has been renamed to `memberlite_variation_add_used_by_column` so that it's more generic. Used by both the header and footer variations internally. #297 @RachelRVasquez
* REFACTOR: Refactored banner/masthead functionality so we're only calling them once in the `header.php` and using helpers that determine when/if they should render. The functionality itself is unchanged. Added two new helpers: `memberlite_get_banner_post_id` and `memberlite_should_masthead_render` #295 @RachelRVasquez

= 7.1.1 - 2026-05-13 =

* BUG FIX: Fixed incorrect comment counts and comments not displaying when comments are closed. #292 (@dwanjuki)
* BUG FIX: Removed Memberlite’s `allowed_block_types_all` filter that attempted to scope the `memberlite/nav-menu` and `memberlite/member-info` blocks to the `memberlite_header/memberlite_footer` CPTs, resolving the reported compatibility issue where JS-only (client-registered) third-party blocks disappeared from the inserter. #296 (@RachelRVasquez)

= 7.1 - 2026-05-05 =
* FEATURE: Added a new block-based footer variation system. Create and manage multiple footer designs as posts in a new Footer Variations CPT (`memberlite_footer`). Assign them globally or per location via the Customizer. Optional post-meta override available on pages. #247 #253 #256 #272 (@RachelRVasquez, @kimcoleman)
* FEATURE: Added a new block-based header variation system. Create and manage multiple header designs as posts in a new Header Variations CPT (`memberlite_header`). Assign a global header via the Customizer. Optional post-meta override available on pages. Includes a sticky header option configurable per header post. #259 #271 #284 #286 (@RachelRVasquez, @kimcoleman)
* FEATURE: Added functionality to delete header/footer theme mods when a post has been permanently deleted. Customizer JS handles posts that are trashed but not deleted to prevent "blank" options in header/footer settings. #284 #285 (@kimcoleman)
* FEATURE: Added a custom Nav Menu block and Member Info block. The Nav Menu block dynamically pulls registered WordPress menus and menu locations (with support for the Paid Memberships Pro - Nav Menus Add On) for use in header and footer patterns. The Nav Menu and Member Info blocks are restricted to the block inserter for header or footer CPT posts. #258 #259 #269 #277 (@RachelRVasquez, @kimcoleman)
* ENHANCEMENT: Added a new helper `memberlite_output_edit_link()` to output edit links with SVG icons and `post_type` names in template output. #289 (@RachelRVasquez)
* ENHANCEMENT: Updated print styles and structure for this release. #288 (@kimcoleman)
* ENHANCEMENT: Re-labeled existing shortcut links to CPTs to "Edit Header/Footer Variations." Added notices to the "Colors" section in Customizer. Added a new `add_memberlite_link_control` function in `inc/customizer.php` for adding notices between settings. #281 (@RachelRVasquez)
* ENHANCEMENT: Updated bbPress styles. bbPress now inherits colors from Memberlite's color schemes and color pickers in Customizer. #278 (@RachelRVasquez)
* ENHANCEMENT: Added tooltip styling with a new SCSS mixin, Memberlite brand colors, improved color contrast, and refined icon sizing. #274 (@RachelRVasquez)
* ENHANCEMENT: Updated block build styles to use WordPress color presets instead of hardcoded CSS values. #270 (@RachelRVasquez)
* ENHANCEMENT: Added colored PMPro icons to custom Memberlite blocks and replaced the block category with a block collection for better block inserter organization. #268 (@RachelRVasquez)
* ENHANCEMENT: Added new pattern categories: "Memberlite - Header Variations" and "Memberlite - Footer Variations" #253 #259 (@RachelRVasquez, @kimcoleman)
* ENHANCEMENT: Moved "Back to Top" settings from the "Footer" section to the newly added "General" section. Added new "Floating button" style for "Back to Top" style. #253 (@RachelRVasquez)
* ENHANCEMENT: Added a new `add_memberlite_link_control` function in `inc/customizer.php` for displaying links within Customizer. #247 (@kimcoleman)
* BUG FIX: Fixed block styles not being enqueued on the front-end. #270 (@RachelRVasquez)
* BUG FIX: Removed type hinting on `memberlite_allowed_blocks` that caused fatal errors on sites with no registered menus. #269 (@RachelRVasquez)
* BUG FIX: Fixed submenu background color to correctly use the parent block's background color for the Nav Menu and Member Info blocks. #262 (@kimcoleman)
* DEPRECATED: Deprecated `memberlite_get_variation()`. It now always returns the default footer template part. #263 (@RachelRVasquez)

= 7.0.3 - 2026-04-17 =
* BUG FIX: Styling fix to prevent links that are too long in header navigations from overflowing past the sub-menu width. #255 (@RachelRVasquez)
* REFACTOR: Remove automated Github action that built the theme's Sass and block scripts. Remove the `/build` directory from the `.gitignore` file. #264 (@RachelRVasquez)
* BUG FIX: Styling fix on third-level sub-menus in the header navigation. When the second-level link was too long and tall, it made the third-level sub-menu unreachable by mouse. #265 (@RachelRVasquez)

= 7.0.2 - 2026-04-02 =
* BUG FIX: Fixed issue in v7.0.1 that incremented theme.json version and should not have.

= 7.0.1 - 2026-04-02 =
* ENHANCEMENT: Adjusted widget and secondary area styles to better balance theme presets and customizer flexibility. #238 (@RachelRVasquez)
* ENHANCEMENT: Updated Font Awesome from 6.6.0 to 7.2.0. #243 (@flintfromthebasement)
* ENHANCEMENT: Added flex wrap to navigation menus in the header to better support many menu items. #244 (@RachelRVasquez)
* ENHANCEMENT: Added new web font options with OFL licenses. #245 (@RachelRVasquez)
* ENHANCEMENT: Refactored font system so theme.json is the source of truth with a migration path for existing theme mod settings. #246 (@kimcoleman)
* ENHANCEMENT: Bumped minimum required WordPress version to 6.4. #246 (@kimcoleman)
* ENHANCEMENT: Simplified signup shortcode and block styles in preparation for the upcoming Advanced Signups Add On. #248 (@kimcoleman)
* BUG FIX: Fixed right chevron display in submenus for RTL layouts. #238 (@RachelRVasquez)
* BUG FIX: Added defensive check to prevent errors on malformed wp_block menu items. #240 (@kimcoleman)
* BUG FIX: Added defensive checks and sanitization for malformed font entries in font helper functions. #246 (@kimcoleman)
* BUG FIX: Mapped legacy "courier" font slug to "courier-new" during font migration. #246 (@kimcoleman)

= 7.0 - 2026-03-13 =
* FEATURE: Refactored theme structure into smaller component files with a redesigned mobile navigation. #215 (@kimcoleman, @RachelRVasquez)
* FEATURE: Added Gutenberg block patterns for common membership site layouts. #225 (@kimcoleman, @RachelRVasquez)
* FEATURE: Updated theme build process with automated Sass compilation and GitHub Actions deployment workflow. #212 (@RachelRVasquez)
* FEATURE: Added theme support to duplicate an existing menu, export menus as custom links with relative URLs, and import theme settings with menus. #195 (@kimcoleman)
* ENHANCEMENT: Converted all stylesheets from CSS to Sass (SCSS) for better code organization and maintainability. #220 (@RachelRVasquez)
* ENHANCEMENT: Converted jQuery to vanilla JavaScript in the main Memberlite JS file. #219 (@RachelRVasquez)
* ENHANCEMENT: Improved header navigation accessibility for both mouse and keyboard users. #223 (@RachelRVasquez)
* ENHANCEMENT: Added adaptive button hover colors for light and dark color schemes. #226 (@RachelRVasquez)
* ENHANCEMENT: Automated RTL language styles generated from existing theme styles. #221 (@RachelRVasquez)
* ENHANCEMENT: Added PMPro icon next to the Memberlite admin menu and Template Settings page. #216 (@RachelRVasquez)
* ENHANCEMENT: Modernized color schemes with upgrade script and updated `theme.json` filter. #200 (@kimcoleman, @RachelRVasquez)
* ENHANCEMENT: Streamlined colors and styles across the theme. #196 (@kimcoleman)
* ENHANCEMENT: Updated import function to properly handle legacy colors before saving to theme mods. #211 (@kimcoleman)
* ENHANCEMENT: Improved color mapping to WordPress presets and de-duplication of block editor color palette. #210 (@kimcoleman)
* ENHANCEMENT: Import and export theme settings now support child theme to parent theme and vice versa. #201 (@kimcoleman)
* ENHANCEMENT: Added version numbers to remaining component templates. #218 (@RachelRVasquez)
* ENHANCEMENT: Styling adjustments and fixes after Sass conversion. #222 (@RachelRVasquez)
* ENHANCEMENT: Turned off the enlarged excerpt display by default. #209 (@RachelRVasquez)
* REFACTOR: Customizer colors no longer stored with # symbols; added upgrade path for existing settings. #204 (@kimcoleman, @RachelRVasquez)
* BUG FIX: Fixed site title color in the Customizer. #217 (@RachelRVasquez)
* BUG FIX: Re-enabled color overrides for PMPro CSS variables. #202 (@kimcoleman, @RachelRVasquez)
* BUG FIX: Ensured `style.css` loads after the main theme stylesheet for correct cascade. #232 (@RachelRVasquez)
* BUG FIX: Fixed link and button colors, footer widget link colors, and block table consistency. #233 #234 (@RachelRVasquez)
* DEPRECATED: Renamed `memberlite_getBreadcrumbs()` to `memberlite_get_breadcrumbs()` for WordPress coding standards.
* DEPRECATED: Split `memberlite_page_title()` into `memberlite_get_page_title()` and `memberlite_get_page_description()` for more granular control over page title and description output.
* DEPRECATED: Removed the `memberlite_editor_color_palette` filter; the editor color palette is now built from the color preset map.
* DEPRECATED: Moved legacy color scheme definitions to deprecated file; sites using old schemes will be migrated automatically via the upgrade script.

= 6.1.1 - 2026-01-27 =
* ENHANCEMENT: Replacing webfonts with latin-extended versions for broader language support. #190 (@kimcoleman)
* ENHANCEMENT: Added a separate column ratio setting for posts and blog (inherits from pages setting by default). #192 (@kimcoleman)
* ENHANCEMENT: Reorganized Customizer with new sections, panels, and improved settings organization for better usability. #192 (@RachelRVasquez)
* ENHANCEMENT: Added new helper functions for Customizer settings and controls for better code management. #192 (@RachelRVasquez)
* ENHANCEMENT: Added dedicated stylesheet for Customizer preview. #192 (@RachelRVasquez)
* ENHANCEMENT: Simplified helper method to no longer require translate function when adding settings/controls. #192 (@RachelRVasquez)
* BUG FIX: Fixed a dead link in the readme that was returning a 404. #193 (@RachelRVasquez)
* REFACTOR: Separated Customizer settings and controls into individual helper functions. #192 (@RachelRVasquez)
* REFACTOR: Code cleanup and formatting improvements for WordPress coding standards.

= 6.1 - 2025-12-22 =
* FEATURE: Export and import tools for Memberlite theme settings (Customizer options, custom sidebars, CPT sidebar assignments, custom CSS, site logo, and site icon). #186 (@kimcoleman)
* FEATURE: Theme Reset tool that restores all Memberlite settings to defaults, with confirmation prompt. #186 (@kimcoleman)
* ENHANCEMENT: Reorganized Memberlite admin area to main admin menu section 'Memberlite' with subpages. #186 (@kimcoleman)
* BUG FIX: Fix display of Signup Shortcode borders when there is a nested pmpro_card. #187 (@kimcoleman)

= 6.0.1 - 2025-06-25 =
* ENHANCEMENT: Improved translation support for Memberlite and WordPress 6.7+ (@dalemugford)
* BUG FIX: Remove leftover test code from the footer. (@ideadude)

= 6.0 - 2025-04-21 =
* FEATURE: Added logic to update memberlite from the Paid Memberships Pro license server. #180 (@andrewlimaza)
* FEATURE: The Memberlite Elements and Memberlite Shortcodes plugins have been merged into the theme. #178 (@andrewlimaza)
* FEATURE: Now updating translations from translate.strangerstudios.com. #181 (@andrewlimaza)
* ENHANCEMENT: Added setting to hide the prev/next page navigation on pages. #179 (@kimcoleman)
* ENHANCEMENT: The header and body font are now 2 separate settings. #182 (@kimcoleman)
* ENHANCEMENT: Added logic to the Memberlite Guide page to support products privately hosted (not on .org). #183 (@andrewlimaza)

= 5.2.1 - 2024-08-25 =
* ENHANCEMENT: Now supporting a color setting for text color.
* ENHANCEMENT: Added body class `is-style-dark` or `is-style-light` if dark mode is active.
* BUG FIX/ENHANCEMENT: Additional fixes to support sites using a dark background / inverted scheme.
* BUG FIX: Fixed priority of color palette setup so that font and body background colors are always named.

= 5.2.0 - 2024-07-17 =
* ENHANCEMENT: Updated to fully support for PMPro v3.1+ and frontend design updates in core.
* ENHANCEMENT: Updated to Font Awesome version 6.6.0.
* BUG FIX: Fixed the LifterLMS Student Dashboard Log In and Password Reset views.

= 5.1.0 - 2024-01-25 =
* FEATURE: Now includes support for frontend styling of courses with LifterLMS.
* ENHANCEMENT: Added support for LifterLMS sidebars.
* ENHANCEMENT: Now loading the correct named font families in the Block Editor for body and header font.
* ENHANCEMENT: Updated to Font Awesome version 6.5.1.
* BUG FIX/ENHANCEMENT: Styles now updated to be compatible with PMPro Advanced Levels Page v1.0

= 5.0.0 - 2023-07-03 =
* FEATURE: Added hybrid theme features for tighter compatibility with the WordPress Block Editor.
* ENHANCEMENT: Improved default color scheme. Existing sites can choose Legacy Default scheme for previous palette.
* ENHANCEMENT: Added ability to customize masthead and footer background colors and text colors via Customizer.
* ENHANCEMENT: Added caret icon to show when primary navigation menu has children.
* ENHANCEMENT: General updates to styles across the theme.
* ENHANCEMENT: Added addition Google Fonts: DM Sans, Figtree, Poppins, and Inter
* ENHANCEMENT: Added the `memberlite_editor_color_palette` filter to adjust the editor color palette.
* ENHANCEMENT: Updated to Font Awesome version 6.4.
* ENHANCEMENT: Reducing calls made to `get_option()` from `pmpro_getOption()`.
* ENHANCEMENT: Enlarged overall max site width and grid spacing to modern standards.
* ENHANCEMENT: Updated Content Width for new larger grid.
* ENHANCEMENT/BUG FIX: Improved the format of the "Log Out" link in PMPro Login Widget
* ENHANCEMENT/BUG FIX: Fixed heading level to h2 for loop items vs. single posts (h1).
* ENHANCEMENT/BUG FIX: Updating screen reader text shown with page navigation to not use the H1 tag for SEO and page structure.
* ENHANCEMENT/BUG FIX: Accessibility improvements for the Mobile Menu toggle.
* ENHANCEMENT/BUG FIX: Checkout heading updates for accessibility improvements in PMPro v2.11.
* ENHANCEMENT/BUG FIX: Improved appearance of third level dropdown items in primary and meta menu locations.
* BUG FIX/ENHANCEMENT: Improved dark background handling for various frontend elements.
* BUG FIX: Allow `noscript` tag in the escaped output of author avatar image for Jetpack compatibility.
* BUG FIX: Fixing issue with columns layout on search results when blog grid display is enabled.
* BUG FIX: Fixed PHP 8 deprecated notices.

= 4.5.4.1 - 2022-09-27 =
* ENHANCEMENT: Improved core WP block styling for tables and quotes.
* BUG FIX: Fixed links to install and activate recommended plugins when using a WordPress multisite environment.
* BUG FIX: Updated Font Awesome icon weights for Elementor compatibility for post titles on protected content, post types.
* BUG FIX: Added code to prevent a duplicate featured image showing as banner and thumbnail on archives.
* BUG FIX: Added missing Non Sans local font file.
* BUG FIX: Fixed dropdowns in primary navigation that could be behind row two if your primary menu wraps.
* BUG FIX: Improvements to button colors on default PMPro levels page, footer skip link, and sidebars.
* BUG FIX: Replaced lost separator for sites that show the larger "excerpt" content on loop and single posts.

= 4.5.4 - 2022-09-11 =
* FEATURE: Added grid layout for blog.
* FEATURE: Added block image option for showing post thumbnails in the loop and single post.
* FEATURE: Added author block customizer setting for posts.
* ENHANCEMENT: Now loading all webfonts locally.
* ENHANCEMENT: Moved all colors to root variables to improve
* ENHANCEMENT: Added all unique colors in theme to editor color palette.
* ENHANCEMENT: Updated to Font Awesome version 6.2.
* ENHANCEMENT: Improved compatibility with WordPress Block Editor styling options and core blocks.
* ENHANCEMENT: Added filter `memberlite_show_author_avatar` to optionally disable author avatar on posts.
* ENHANCEMENT: Added filter `memberlite_logout_redirect_to` to allow filtering the logout URL redirect.
* ENHANCEMENT: Added filter `memberlite_nav_menu_submenu_pagemenuid` to set the top level page to generate the submenu on pages.
* ENHANCEMENT: Added filter `memberlite_excerpt_larger` to turn off the enlarged/enhanced excerpt text for a single post.
* BUG FIX/ENHANCEMENT: Improved dark background handling for various frontend elements.
* BUG FIX/ENHANCEMENT: Removed h1 tag from logo on all pages except `home_url`.

= 4.5.3 - 2021-03-13 =
* ENHANCEMENT: Now showing member welcome/links in mobile menu if no other widgets defined.
* BUG FIX: Fixed issues with background color and font color for button or cover blocks.
* BUG FIX: General improvements for sites using an inverted (dark) body background color.

= 4.5.2 - 2020-12-08 =
* BUG FIX: Fixed issue with the Log in and Log Out links in member header theme area.
* BUG FIX/ENHANCEMENT: Fixed localization and escaping throughout theme.
* BUG FIX/ENHANCEMENT: Improved styling of frontend elements throughout theme.
* ENHANCEMENT: Updated to Font Awesome version 5.15.1.
* ENHANCEMENT: Improved Memberlite Guide admin page formatting.
* ENHANCEMENT: Updated to Font Awesome version 5.15.1.

= 4.5.1 - 2020-10-14 =
* BUG FIX: Adjusting Nav Menus code to supress warnings and fix issue with meta menu callback not adding log in or log out links.
* BUG FIX/ENHANCEMENT: Updated stylesheets for version 2.6+ of bbPress.
* BUG FIX/ENHANCEMENT: Adding expected Memberlite hooks to forum.php template.
* ENHANCEMENT: Styles to support new Payment Request Button features planned for PMPro.

= 4.5 - 2020-09-14 =
* SECURITY: Escaped `get_template_directory_uri` in inc/admin.php that was missing.
* BUG FIX: Fixed bug where sidebar would show below content if "No Sidebar" layout was chosen in theme options.
* BUG FIX: Fixed undefined variable `show_header_right`.
* BUG FIX: Removed old CSS not used anymore by block editor for gallery block.
* BUG FIX: Now allowing span and time as allowed HTML for the sanitization of post meta before and after values from Customizer.
* BUG FIX: Updated Customizer CSS to fix potential override of header background image with specified background-color.
* BUG FIX/ENHANCEMENT: Adjusted support for Nav Menus Add On to better detect member-specific menus.
* BUG FIX/ENHANCEMENT: Added styles to avoid word wrap in specific form input fields for Column block compatibility.
* BUG FIX/ENHANCEMENT: Adjusted alignwide and alignfull as block editor styles to fix bugs with column layouts.
* BUG FIX/ENHANCEMENT: Now hiding the sidebar child pages menu if this is a membership account page or a child of it.
* BUG FIX/ENHANCEMENT: Updated all color schemes and customizer controls to include header background color for preview and save.
* BUG FIX/ENHANCEMENT: Updated search results to check post type before adding `entry-header-grid` to post_class.
* ENHANCEMENT: Added styles to highlight the current page item in the subpages sidebar display.
* ENHANCEMENT: Added styles to select type form inputs to match other form fields display.
* ENHANCEMENT: Updated to Font Awesome version 5.14.0
* ENHANCEMENT: Checking to see if menu theme_location exists before calling wp_nav_menu for certain menus.
* ENHANCEMENT: Added in backwards compatibility for wp_body_open (required to call at the top of the body tag).
* ENHANCEMENT: Adjusted stylesheet to include tested up to and PHP versions.
* ENHANCEMENT: Updated Memberlite Guide to support child themes via the `memberlite_guide_additional` action hook.
* ENHANCEMENT: Updated Memberlite Guide to allow child themes to filter recommended and integrated plugins via `memberlite_plugins_recommended` filter hook.
* ENHANCEMENT: Added `memberlite_defaults` filter for child themes or plugin to adjust theme default options.
* ENHANCEMENT: Wrapped replacement variables for the post meta before and after in a unique span for styling via CSS.
* ENHANCEMENT: Added `memberlite_show_header_right` filter to hide header right area in logo space.
* ENHANCEMENT: Added `memberlite_login_redirect_to` function and filter to get the `redirect_to` URL attribute used for "Log In" links.
* ENHANCEMENT: Adjusted appearance of headings and form elements on the new Member Profile Edit page in PMPro.
* REFACTOR: Added new function `memberlite_get_font` to return the header or body font from theme options.

= 4.4 - 2020-04-30 =
* FEATURE: Added layout for "No Sidebar" Layout for Blog, Archive, Posts.
* FEATURE: Added header background color customizer setting.
* ENHANCEMENT: Added support for new frontend login, log in widget, and profiles in PMPro v2.3+.
* BUG FIX/ENHANCEMENT: Improved CSS for sidebar menus and other widgets to only target menu-style lists, not all lists and for the Theme My Login widget.
* BUG FIX/ENHANCEMENT: Improved Customizer CSS output so that all input types to respect custom font settings.
* BUG FIX/ENHANCEMENT: Adjusted buttons and button-style links hover "brightness" instead of opacity for better appearance.
* BUG FIX/ENHANCEMENT: Added post_class `entry-header-grid` to posts formats so styling only applies in main loop.
* BUG FIX/ENHANCEMENT: Adjusted secondary (sidebar) text link to not apply to buttons.
* ENHANCEMENT: Added `memberlite_avatar_size` filter for adjusting avatar display size.
* ENHANCEMENT: Improved Accessibility and SEO by adding `alt` tags to post thumbnails and avatar.
* ENHANCEMENT: Updated to Font Awesome version 5.13.0.

= 4.3 - 2019-05-13 =
* BUG FIX: Fixed bug where {post_comments} replacement wasn't returning the correct count in masthead area.
* BUG FIX: Fixed spacing when applying a discount code and the error/success message displays.
* BUG FIX: Fixed issue with escaped CSS selectors and .site-title ‘blank’ color value.
* BUG FIX: Fixing warning on homepage when displaying latest posts and no posts are found.
* BUG FIX/ENHANCEMENT: Fixed the `memberlite_parse_tags` replacements to be more reliable for post entry meta before and after.
* BUG FIX/ENHANCEMENT: Adjusting button text color for columns layouts of Advanced Levels Page shortcode
* ENHANCEMENT: Adjusting image block for responsive screens to display block and not floated.
* ENHANCEMENT: Added option for sticky navbar.
* ENHANCEMENT: Now aligning floated images on small screens to center and block to avoid broken text wrap on mobile.
* ENHANCEMENT: Adjusted layout of the Memberlite Guide page to match WP 5.0+ admin styles.
* ENHANCEMENT: Adjusted responsive view of masthead/post byline area to display avatar above title for small screens; no hyphenation on small screens.
* ENHANCEMENT: Adjusted responsive view of site footer copyright and ‘back to top’ link area.
* ENHANCEMENT: Restructured the header for small screens to use grid layout so menu toggle button doesn't overlap logo.
* ENHANCEMENT: Adjusted margin around comment form; Adjusted tabs on comment/pingbacks area to have no outline.
* ENHANCEMENT: Updating to Font Awesome version 5.8.2.
* FEATURE: Added support for the additional HTML5 tags `details` and `summary`.
* FEATURE: Added RTL support.
* FEATURE: Began adding styles for core WP Blocks, including blockquotes, image gallery displays, captions; Support for default styles including font sizes small, medium, large, huge.
* FEATURE: Added theme’s color scheme to block editor via `editor-color-palette` theme support.
* FEATURE: Built unique array of Color Scheme values to include in Block Editor.
* FEATURE: Now using a comment query to get count so we can exclude trackbacks and pingbacks.
* FEATURE: Added word break and hyphen styles for comments content.

= 4.2 - 2018-10-26 =
* SECURITY: Properly escaping the URL for excerpt_more.
* BUG FIX/ENHANCEMENT: Localizing the 'more' link in excerpt.
* BUG FIX/ENHANCEMENT: Only applying filter to excerpt_more on the frontend.
* ENHANCEMENT: Adding new "blank" page template without a header or a footer.

= 4.1 - 2018-10-08 =
* SECURITY: Sanitizing meta section just in case.
* SECURITY: Using esc_html_e to properly escape translatable content.
* BUG FIX/ENHANCEMENT: Improving button color and font color behavior.
* BUG FIX/ENHANCEMENT: Fixing missing end break for if statement.
* BUG FIX/ENHANCEMENT: Adjusting how the_excerpt and <!--more--> tags are handled in loop.
* BUG FIX/ENHANCEMENT: Improving 'status' post format layout.
* BUG FIX/ENHANCEMENT: Improving code for WPCS.
* BUG FIX/ENHANCEMENT: Removing $more tag global.
* BUG FIX/ENHANCEMENT: Removing custom content walker for comments and pings.
* ENHANCEMENT: Adding .bypostauthor class; adding class for comments in moderation; hiding "says" from comments.
* ENHANCEMENT: Added memberlite_the_excerpt and memberlite_more_content functions used in post template parts.

= 4.0.1 - 2018-09-25 =
* SECURITY: Switching to use absint as a sanitizing function instead of intval_base10 which doesn't work.
* SECURITY: Fixed escaping in the user account link.
* BUG FIX: Fix targeting of jQuery for tabbable Content, Post Comments and Permalinks.
* BUG FIX: Font Awesome icons added via the :before selector in css require a font-weight attribute.
* BUG FIX: Fixing bug with menu placed text color in header right widget area via widgets > add new.
* BUG FIX: Fixed bug where "Custom" color scheme didn't save because it wasn't a valid value in sanitization callback.
* BUG FIX: Fixing code formatting where additional line was breaking columns layout.
* BUG FIX/ENHANCEMENT: Updating styles for BuddyPress to add to existing BuddyPress template stylesheets instead of complete override.
* BUG FIX/ENHANCEMENT: Updating primary area form styling to reference the .site-content class instead of the #primary div.
* BUG FIX/ENHANCEMENT: Updating the primary link color and hover color to use a class instead of an ID attribute.
* BUG FIX/ENHANCEMENT: Updating memberlite_page_nav function to bail if the post ID is 0.
* BUG FIX/ENHANCEMENT: Font Awesome fixes for font-weight and buttons; Theme My Login 7 formatting fixes.
* BUG FIX/ENHANCEMENT: Updating check to require both Multiple Post Thumbnails and Memberlite Elements plugins to allow the show_both option in customizer.
* BUG FIX/ENHANCEMENT: Improving appearance of front page when set to static.
* BUG FIX/ENHANCEMENT: Adjusting style for banner images in the loop.
* BUG FIX/ENHANCEMENT: Updating Recent Posts w/Thumbnails widget to use grid instead of float.
* BUG FIX/ENHANCEMENT: Fixing case where customizer preview wasn't adjusting site description when changing site title and tagline text color.
* ENHANCEMENT: Moving all Theme My Login related styles to a separate optionally loaded integration file.
* ENHANCEMENT: Fixing mobile navigation search form to be the same whether added via Widget or via the Memberlite Options > Search Form After Navigation setting.
* ENHANCEMENT: Adding pmpro_btn-cancel to the standard link color default customization.
* ENHANCEMENT: Improving button and link-type button appearance throughout theme and for use in Paid Memberships Pro.
* ENHANCEMENT: Fixing padding on bbPress search widget to match other widget spacing.
* ENHANCEMENT: Removing padding on Custom HTML widget when placed in the sidebar (#secondary) location.
* ENHANCEMENT: Cleaning up tabs on empty lines.
* ENHANCEMENT: Removing the !important declaration from button font color.
* ENHANCEMENT: Adjusting text size of post titles in recent posts with thumbnails widget.
* ENHANCEMENT: Adding rel="nofollow" to the custom excerpt more link.
* ENHANCEMENT: Updating screenshot.
* ENHANCEMENT: Updating "Tested up to" WordPress version value.
* ENHANCEMENT: Adjusting featured image size in loop to use the 'medium' size for better appearance.
* FEATURE: Added 'memberlite_google_fonts_weights' filter to adjust which font weights are enqueued when loading Google Fonts.

= 4.0 - 2018-07-31 =
* SECURITY/BUG FIX: Added esc_url to wp-admin links on theme welcome page.
* SECURITY/BUG FIX: Various other escaping and sanitization fixes. (Thanks, Justin Tadlock and Sakin Shrestha)
* BUG FIX: Hiding 'Register' link in meta menu if registration is disabled.
* BUG FIX: Wrapping strings in customizer to fix redirect issue.
* BUG FIX: Fixed styles for some BuddyPress buttons that were invisible.
* BUG FIX/ENHANCEMENT: Fixed blockquotes styling. (Thanks, Justin Tadlock and Sakin Shrestha)
* BUG FIX/ENHANCEMENT: Prefixing all hooks with theme slug. Adding deprecated file for old hook names.
* ENHANCEMENT: Some banner, widget, and sidebar features were moved into a separate plugin Memberlite Elements.
* ENHANCEMENT: Improving print styles for better output
* ENHANCEMENT: Updating to version 5.2 of Font Awesome.
* ENHANCEMENT: Adding WooCommerce page template 3.x support
* ENHANCEMENT: Adding feature to define a member-menu area for logged out visitors
* ENHANCEMENT: Added {post_type} as a variable for the Post Entry Meta settings.
* ENHANCEMENT: Added some web safe fonts (non-Google Font) options for the font settings. Also allowing translators to exclude certain fonts.

= 3.0.4 - 2017-10-27 =
* SECURITY/BUG FIX/ENHANCEMENT: Added sanitization and escaping to the banner metabox on the edit post page, fixed the cropping settings for the uploaded images, and refactored the code to make it more readable. (Thanks, Massimo Marazzi)
* ENHANCEMENT: Improved checkout template to work with the div-based layout now used in PMPro 1.9.4+.

= 3.0.3 - 2017-08-07 =
* SECURITY: Escaping login/logout URLs, account/profile URLs, landing page level URL, home_url.
* BUG FIX: Fixed float for Full Width and Narrow Width page templates when default pages layout set to left sidebar.
* BUG/ENHANCEMENT: Wrapping welcome text in header and a few other strings for translation.
* BUG FIX/ENHANCEMENT: Added comment support to pages.
* BUG FIX/ENHANCEMENT: Fixed abbr and heading tag use on PMPro checkout page.
* BUG FIX/ENHANCEMENT: Fixed text link color issue for cancel button.
* BUG/ENHANCEMENT: Setting the content width on after_setup_theme hook now.
* BUG/ENHANCEMENT: No longer enqueuing jQuery directly. It is set as a dependency for our JS files.
* NOTE: Added Copyright section to the readme.
* NOTE: The get_the_content_before_more and get_the_content_after_more functions are now prefixed, memberlite_get_the_content_before_more() and memberlite_get_the_content_after_more().
* NOTE/ENHACEMENT: Now only showing the post meta generated by memberlite_get_entry_meta() on the post CPT.
* NOTE/ENHANCEMENT: Now only showing the footer widgets primary background stripe if there are active widgets in the area.
* ENHANCEMENT: Added CSS for JetPack contact form submission/results blockquote.
* ENHANCEMENT: Improved breadcrumbs for custom post type archives and custom taxonomies
* ENHANCEMENT: Improved page title for custom post type archives and custom taxonomies
* ENHANCEMENT: Updated bbPress single forum topic title output.

= 3.0.2 - 2017-01-12 =
* BUG: Fixed issue with update code when PMPro is not installed.
* BUG/ENHANCEMENT: Now running "do_shortcode" on the "Banner Right" content.
* BUG/ENHANCEMENT: CSS tweak for input elements in iOS browsers.
* ENHANCEMENT: Added Narrow Width page template for an 8 column centered main content layout with no sidebar.

= 3.0.1 - 2016-12-06 =
* BUG: Now hiding the wrapping <p> tag for memberlite_get_entry_meta before and after when set to none via customizer.
* ENHANCEMENT: Added masthead with profile user name to bbPress single user profile view.
* BUG: Now filtering memberlite_banner_right to allow shortcodes.
* BUG: Fixing some display issues with no masthead and the blog sidebar float.
* NOTE/ENHANCEMENT: Added the code back to update from the PMPro license server until we get approval in the WordPress repository.

= 3.0 - 2016-09-20 =
* ENHANCEMENT: Page banner description and banner right column now inheriting ratio of primary columns.
* ENHANCEMENT: Adding support for toggling display of page masthead banner.
* BUG: Fixing index error on memberlite_cpt_sidebar_id.
* ENHANCEMENT: Added page setting for page icon and banner right icon display.
* BUG: Fixing error when viewing archive and no $post is set.
* BUG: Fixing error when missing pagemenuid in sidebar.
* Cleaning blank spaces in style.css
* BUG: Fixing CSS on checkout page headings (h2) for boxes added via Register Helper.
* BUG: Fixing some dark.css colors for Paid Memberships Pro and bbPress.
* ENHANCEMENT: Added customization setting for columns ratio of primary and sidebar.
* BUG: Removed add_image_size('large') declaration
* ENHANCEMENT: Added image size for 'fullwidth' (full width 12 columns - 1170px)
* ENHANCEMENT: Added fallback to author avatar for recent posts widget when featured image is not set
* BUG: Fixing content_width for full width or fluid width page template.
* ENHANCEMENT: Added single post meta settings with template variables for before and after post.
* ENHANCEMENT: Added Back to Top footer link
* ENHANCEMENT: Added customizer settings for page and post navigation
* ENHANCEMENT: Added single page navigation within parent/child page hierarchy
* ENHANCEMENT: Updating theme for compatibility with pmpro-advanced-levels-shortcode addon
* ENHANCEMENT: JS for smooth scroll to # target links in page
* BUG: Fixing nav menus when using pmpro-nav-menus addon
* BUG: Fixing errors and alerts from Theme Check plugin.
* ENHANCEMENT: Moving all shortcodes to 'memberlite-shortocdes' plugin for better compatibility for theme changes.
* ENHANCEMENT: Improved handling of CPT titles, breadcrumbs, and sidebars for single and archive view.

= 2.0.3.7 =
* ENHANCEMENT: Added JS code to swap to a tab if an anchor is in the URL.

= 2.0.3.6 =
* ENHANCEMENT: Added responsive appearance to compare_table Membership Levels layout.
* Added hooks for before and after content hooks to single page and single post.
* BUG: Fixed notices in memberlite_levels shortcode.

= 2.0.3.5 =
* FEATURE: Added memberlite_banner shortcode
* BUG: Fixed comment/ping/trackback count for 'approve' status only.
* BUG: Updated Comment Walker to respect PHP strict standards
* BUG: Fixed homepage bottom banner when page template is defined.
* BUG: Fixed highlighted level in the compare_table layout when highlighted level is first column.
* BUG: Fixed current_user level class on compare_table layout in membership levels shortcode.
* BUG: Fixed notice when bbpress is not activated for memberlite_page_title function

= 2.0.3.4 - 2015-11-07 =
* SECURITY: Now using get_search_query() and the_search_query() to prevent XSS issues in h1s and breadcrumbs on search results pages. (Thanks, retr0)
* ENHANCEMENT: Tweaks to checkout page CSS.

= 2.0.3.3 =
* BUG: Updated memberlite_defaults for banner hover background color.

= 2.0.3.2 - 2015-10-08  =
* BUG: Updated sidebar registration order so default widgets of new WP install are placed in the Posts custom sidebar.
* BUG: Fixed dropdown submenu menus at the third level/depth.
* BUG: Fixed case where the member menu wouldn’t appear for a logged in member.
* BUG: Fixed bug where the mobile menu icon would sometimes not show on mobile or ipad layouts.
* BUG: Fixed bug where the wrong banner image would sometimes show on blog and archive pages.
* BUG: Better handling of custom sidebars with quotes and other special characters in them.
* ENHANCEMENT: Now falling back to primary menu (if set) if mobile menu widgets are not defined.
* ENHANCEMENT: Now using the main navigation bar color for dropdown menus.
* ENHANCEMENT: Added support for assigning custom sidebars to detected CPTs.
* ENHANCEMENT: Added "lock" icon to membership-restricted post titles (requires PMPro v1.8.5.4 or higher)
* ENHANCEMENT: Added the ability to select a separate banner and feature image when the Multiple Post Thumbnails Plugin () is enabled.
* ENHANCEMENT: Setting the hover colors of primary, secondary, and action links to a lighter version of the color instead of using other colors from the color scheme.
* ENHANCEMENT: Moved memberlite_defaults array to a separate included file.
* ENHANCEMENT: Design improvements for galleries and image captions.

= 2.0.3.1 - 2015-08-26 =
* ENHANCEMENT: Support added for dark background via customizer setting and additional dark.css
* BUG: Fixing issue with [memberlite_subpagelist] shortcode thumbnail size setting
* BUG: Header text color fix in customizer

= 2.0.3 - 2015-08-26 =
* SECURITY: Fixed XSS issue with the h1 display of search queries.
* BUG: Removed pmpro_content_filter from banner description so it is not duplicated in post content.
* BUG: Fixing issue where archvies and index weren't showing full the_content when set in customizer.
* ENHANCEMENT: Updating Title of Contents and general stylesheet formatting improvements.
* ENHANCEMENT: Added post_parent and thumbnail_size attributes to [memberlite_subpagelist] shortcode.
* ENHANCEMENT: Improved memberlite_getLevelCost function to respect price formatting filters in Paid Memberships Pro.
* ENHANCEMENT: Added masthead banner background image support to front-page template.
* ENHANCEMENT: Added customizer settings for primary navigation bar background color and link color.
* ENHANCEMENT: Added 'scheme_SCHEMENAME' to body classes array when an included color scheme is selected in customizer.'
* ENHANCEMENT: Improved formatting for comments, nested comments, pingbacks and trackbacks

= 2.0.2 =
* ENHANCEMENT: Now respecting your choice if you set a specific page template on the "static front page".
* BUG: Updates to member menu area to only show the "member menu" selection if current user has membership level.

= 2.0.1 =
* BUG: Added hook to reset update_themes cache when pmpro license is updated.
* ENHANCEMENT: Added the "pmpro_license_check_key_timeout" filter which can be used to set the timeout of the call to the PMPro License Server to something other than 5s. This is useful if you find your website timing out or having trouble getting updates.

= 2.0 =
* Initial version.
