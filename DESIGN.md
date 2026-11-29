# Designing and Customizing with Memberlite

A reference for designers and AI agents building pages, patterns, and layouts with the Memberlite theme in the WordPress block editor, and customizing a Memberlite site. Use the presets and classes listed here instead of hard-coded values. Then every design follows the site's color scheme, fonts, and spacing when they change in the Customizer. For layouts, header and footer variations, hooks, and custom code, see [Customizing a Memberlite site](#customizing-a-memberlite-site).

This file ships with the theme. Developer docs (build process, architecture) live in the theme's GitHub repository.

## Rules

1. **Use presets, not raw values.** Colors, gradients, font sizes, and spacing all have presets. A hex color or a pixel value in block markup will not follow a color scheme change.
2. **Start from a pattern.** Memberlite ships patterns for heroes, CTAs, pricing, features, testimonials, teams, and more (see [Patterns](#patterns)). Adapt one before building from scratch.
3. **Pair background and text colors.** When you set a background, set the matching text color from the same pair (see [Colors](#colors)).
4. **Layer, don't stack effects.** A section can have one background (color, image, or gradient), one gradient over an image, and one texture. Don't add more. Effects should support the content and be noticed after it, not before.
5. **Keep text readable.** Text over a photo needs an overlay or a scrim gradient. Check contrast in both light and dark color schemes.

## Colors

Colors come from the active color scheme, set in Appearance > Customize > Colors. Reference them by slug: `"backgroundColor":"base"` in block attributes, or `var(--wp--preset--color--base)` in CSS.

| Slug | Role | Pairs with |
| --- | --- | --- |
| `base` | Site background | `body-text` |
| `body-text` | Body text | `base` |
| `color-primary` | Brand color: headings, accents, bold sections | `white` or `base` (check contrast) |
| `color-secondary` | Supporting accent | `white` or `base` (check contrast) |
| `color-action` | Calls to action, highlights | `base` or `body-text` |
| `buttons` | Button fill | Theme button styles handle text and hover |
| `buttons-hover` | Legacy button hover color, kept for existing content | Don't use in new designs; hover colors come from each button's own color |
| `borders` | Rules, dividers, card borders | — |
| `site-navigation-background` | Navigation bar background | `site-navigation-link` |
| `page-masthead-background` | Page title banner background | `page-masthead` |
| `footer-widgets-background` | Footer widget area background | `footer-widgets` |
| `white` | Static white | Dark backgrounds |

Color schemes can be light or dark. Never assume `base` is white.

## Gradients

Gradient presets are built from the scheme colors, so they change with the color scheme. Set them from a block's Background or Color panel.

| Slug | Use it for |
| --- | --- |
| `primary-to-secondary` | Bold brand sections and CTA bands. Pair with `white` text. |
| `primary-to-action` | High-energy CTAs and promo banners. Pair with `white` text. |
| `primary-glow` | A focused spotlight of brand color at the top of a section that fades out below. Layer it over a `base` background color. |
| `mesh` | Soft multi-color hero and feature backgrounds. Opaque; pair with `body-text`. |
| `soft-wash` | An even, barely-there tint across the whole section that sets it apart from the page. Use it for neutral sections; use Primary Glow when you want a focal point. |
| `fade-to-background` | Over a background image, blends the bottom of a section into the page. |
| `bottom-scrim` | Over a photo, darkens the bottom so light text stays readable. |

### Group with a background image and a gradient

A Group can layer a gradient over its background image. Both live in `style.background` in the block comment. WordPress adds them to the HTML when the page renders, so the saved `<div>` has no background styles or classes.

```html
<!-- wp:group {"style":{"background":{"gradient":"var:preset|gradient|bottom-scrim","backgroundImage":{"url":"https://example.com/photo.jpg","source":"file"},"backgroundSize":"cover"}},"textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-white-color has-text-color">
	<!-- inner blocks -->
</div>
<!-- /wp:group -->
```

### Cover with a gradient overlay

On a Cover block, the gradient is the overlay. Use `dimRatio` 100 so the gradient shows at full strength. Scrims and fades are already partly transparent.

```html
<!-- wp:cover {"url":"https://example.com/photo.jpg","dimRatio":100,"gradient":"bottom-scrim","layout":{"type":"constrained"}} -->
<div class="wp-block-cover"><img class="wp-block-cover__image-background" alt="" src="https://example.com/photo.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-bottom-scrim-gradient-background"></span><div class="wp-block-cover__inner-container">
	<!-- inner blocks -->
</div></div>
<!-- /wp:cover -->
```

If you're unsure of a block's saved markup, build the block in the editor and copy it from the Code Editor view.

## Textures

Textures are subtle patterns drawn over a block's background. They work on **Group, Columns, Column, and Cover** blocks. In the editor, select the block and open the Styles tab: the **Texture** panel has a swatch for each texture and an Intensity setting. In markup, add the class to the block's `className` attribute. The panel reads and writes the same classes, so both methods produce identical markup.

| Class | Look | Good for |
| --- | --- | --- |
| `memberlite-texture-grain` | Fine film grain | Adding depth to flat color and gradients. Works almost anywhere. |
| `memberlite-texture-paper` | Soft, organic paper surface | Editorial, nonprofit, education, and personal brands. Best on light backgrounds. |
| `memberlite-texture-dots` | Dot grid | Versatile. Feature and CTA sections. |
| `memberlite-texture-grid` | Fine square grid | Organized, professional, or technical sections. |
| `memberlite-texture-lines` | Diagonal lines | Accent bands and dark sections. |
| `memberlite-texture-waves` | Rows of soft waves | The most decorative option. Playful brands only. |

- Textures are drawn in the block's text color, so they work on light and dark backgrounds. Set the text color, and the texture follows.
- Each texture has its own default strength. Strength drops automatically on dark sections, and textures are quieter on Cards and Covers so content stays readable.
- Textures combine with block styles (Card, slanted Groups and Covers), background colors, gradients, and background images.
- On a Cover, the texture sits above the image and overlay and below the content. A Cover saved in older markup (`has-background-dim` on the outer `div`) draws its overlay in the same layer the texture uses, so open and save it in the editor before adding a texture class by hand.
- Use one texture per block, and texture only a few sections on a page. Repeating Lines or Waves across many sections makes a site look like a template.

### Intensity

One intensity control works the same way for every texture. Add one of these classes next to the texture class:

| Class | Strength |
| --- | --- |
| `memberlite-texture-subtle` | About half the default |
| (none) | Default |
| `memberlite-texture-bold` | About 1.75× the default |

Use subtle over photos and busy layouts, and bold only on large, plain sections. A child theme or custom CSS can set any strength with the `--memberlite-texture-intensity` custom property (`1` is the default).

```html
<!-- wp:group {"className":"memberlite-texture-dots","style":{"background":{"gradient":"var:preset|gradient|primary-glow"}},"backgroundColor":"base","textColor":"body-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group memberlite-texture-dots has-body-text-color has-base-background-color has-text-color has-background">
	<!-- inner blocks -->
</div>
<!-- /wp:group -->
```

## Block styles

Choose these in the block's Styles panel. In markup, the style is the class `is-style-{name}`. A block can have only one block style.

| Block | Styles |
| --- | --- |
| Group | `card`, `slant-bottom-right`, `slant-bottom-left` |
| Columns, Column, Query Loop post template, PMPro Single Level | `card` |
| Cover | `scroll-indicator`, `slant-bottom-right`, `slant-bottom-left` |
| Button | `arrow-fill`, `arrow-plain` |
| Heading | `heading-rule` |
| List | `plain`, `horizontal-left`, `horizontal-center` |
| Separator | `faded-edges`, `double`, `flourish-diamond` |
| Search | `filled-pill`, `filled-sharp`, `icon-round`, `icon-square` |
| Accordion | `accrdn-caret` |
| Login/out | `loginout-button` |
| Post Title | `title-podcast`, `title-video` |

The Group slant styles reserve the slant with a bottom border, so don't give a slanted Group a bottom border of its own. Its width replaces the slant depth, and the slant then cuts into the content.

## Motion

Memberlite's motion is feedback, not decoration: things move only to answer a click, hover, or focus, or to show that something opened, closed, or changed. One setting controls all of it.

- **Appearance > Customize > General > Add Subtle Motion** (theme mod `memberlite_motion`, on by default). When it's on, links and buttons fade between colors, buttons press in slightly, arrow buttons nudge their arrow, accordions and Details blocks open and close smoothly, header submenus fade in, the mobile menu slides in, and pages crossfade from one to the next. When it's off, nothing in the theme animates. The `memberlite_has_motion` filter overrides the setting.
- **Visitors' settings come first.** A visitor whose device is set to reduce motion sees no theme motion, whatever the setting.
- **Turn it off for one section** with the class `memberlite-no-motion` (for example in a block's Additional CSS class(es) field). Nothing inside that element animates.
- **Tokens** for custom CSS, so custom motion matches the theme's. A child theme can change them in its own `theme.json` under `settings.custom.motion`.

| Custom property | Default | Use for |
| --- | --- | --- |
| `--wp--custom--motion--duration--press` | 120ms | Press feedback |
| `--wp--custom--motion--duration--hover` | 180ms | Hover and focus changes |
| `--wp--custom--motion--duration--ui` | 240ms | Opening and closing menus, accordions, panels |
| `--wp--custom--motion--duration--enter` | 300ms | An element appearing |
| `--wp--custom--motion--ease--out` | `cubic-bezier(0.23, 1, 0.32, 1)` | Most motion |
| `--wp--custom--motion--ease--in-out` | `cubic-bezier(0.77, 0, 0.175, 1)` | Something moving from one place to another |

When adding motion in a child theme:

1. Scope it to `body.memberlite-has-motion` and put it inside `@media (prefers-reduced-motion: no-preference)`. Then it follows the setting and the visitor's preference.
2. Animate `transform` and `opacity`. Keep each effect at 300ms or less.
3. Don't hide content in the base CSS while waiting for it to animate in, and don't add hover lifts to cards or fade-ups to every section.

### In-view hook

For one signature moment on a page (not every section), a child theme can run an effect when an element scrolls into view. Enqueue the theme's script and mark the element with `data-memberlite-inview`:

```php
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_script( 'memberlite-motion' );
} );
```

The script adds `is-inview` to the element when 30% of it is visible, or, for an element taller than the screen, when it fills 30% of the screen. It adds the class `memberlite-motion` to `<html>` only while motion is allowed, so scope any "before" state to that class. Without JavaScript, in print, with the setting off, with reduced motion, or inside `.memberlite-no-motion`, the element is simply shown. Elements already on screen when the page loads are shown right away, with no effect.

```css
.memberlite-motion [data-memberlite-inview]:not(.is-inview) {
	opacity: 0;
	transform: translateY(12px);
}

.memberlite-motion [data-memberlite-inview] {
	transition: opacity var(--wp--custom--motion--duration--enter) var(--wp--custom--motion--ease--out), transform var(--wp--custom--motion--duration--enter) var(--wp--custom--motion--ease--out);
}
```

## Typography

- **Font families:** use `heading` and `body`. They follow the fonts chosen in the Customizer. Other bundled families are available, but only pick one on purpose for display text.
- **Font sizes** (slugs, fluid on small screens): `14`, `16`, `18`, `21`, `24`, `30`, `32`, `36`, `42`, `54`. Body text is `18`. For hero headings, use `42` or `54`.

## Spacing and layout

- **Spacing presets** (fluid): `10`, `20`, `30`, `40`, `50`, `60`, `70`. In markup, use `var:preset|spacing|50`. Section padding is usually `50` to `70`; gaps inside a section are `10` to `30`.
- **Widths:** content is 805px and wide is 1230px. Use `alignwide` and `alignfull` for wider sections.
- **Radius:** match the theme by using the card style or `var(--wp--custom--border--radius)`.

## Patterns

Pattern slugs start with `memberlite/`. Find them in the inserter under these categories: About, Accordion, Call to Action, Community, Content, Courses, Features, Footer Variations, Header Variations, Hero, Media, Pricing, Query Loops, Team, and Testimonials. Each category label starts with "Memberlite -".

## Customizing a Memberlite site

### Where settings live

- **Appearance > Customize:** colors, fonts, motion, the default layout for each kind of page, header and footer variations, breadcrumbs, and post display settings. Sections: General, Header, Footer, Pages, Posts & Archives, Other Post Types, Breadcrumbs, Typography, Colors.
- **Block editor sidebar** (per item): **Layout** (pages, posts, and custom post types), **Page Settings** (pages: masthead banner, title, breadcrumbs, page navigation; posts and custom post types get the same panel named for the type, such as Post Settings, where posts have no title or text alignment setting), **Template Settings** (pages: hide header or footer, header and footer override; header variations: sticky header), and **Banner Image**.
- **Memberlite admin menu:** Headers, Footers, Custom Menus, Custom Sidebars, Tools (import, export, or reset theme settings), and Alerts (content or settings that an update changed, with fixes).

### Layouts

Every page, post, archive, search results page, and custom post type uses one of these layouts. The slug is what's stored in settings and post meta.

| Slug | Layout |
| --- | --- |
| `sidebar-right` | Right Sidebar |
| `sidebar-left` | Left Sidebar |
| `narrow` | Narrow content column, no sidebar |
| `contained` | Content width, no sidebar |
| `full-width` | Edge to edge, no container. Pages only. |

- The Customizer sets the default for pages, single posts, the blog and archives, search results, and each custom post type and its archive. The Layout panel in the block editor overrides it per item (meta key `_memberlite_layout`).
- `full-width` is valid only for pages. Don't set it for any other context, including through `wp theme mod set`, which skips the Customizer's checks.
- Use `full-width` for pages built from full-width block sections, such as landing pages.
- Filters: `memberlite_layout` changes the resolved layout on the front end; `memberlite_layout_choices` removes layouts from the Customizer and editor choices. `memberlite_customizer_cpts` adds a custom post type to the Customizer's Other Post Types panel.

### Header and footer variations

Headers and footers can be built in the block editor. Each variation is a post of type `memberlite_header` or `memberlite_footer`, edited under Memberlite > Headers and Memberlite > Footers.

- Start from a pattern in the Header Variations or Footer Variations category.
- Choose the site-wide header and footer in the Customizer's Header and Footer sections. Pages can override them in the Template Settings panel.
- The classic PHP header and footer are still the default when no variation is chosen. Their colors are set in the Customizer.
- Settings store the variation's slug, not its ID, so they carry over between sites.

### Custom code

- **Use a child theme or a plugin.** Don't edit the parent theme; updates replace it. When a Memberlite child theme is first activated, Memberlite copies the parent's Customizer settings and Additional CSS into it.
- **Hooks:** template action hooks are named `memberlite_before_*` and `memberlite_after_*` (for example `memberlite_before_content`, `memberlite_after_masthead`, `memberlite_before_footer`). Filters all start with `memberlite_`; search `apply_filters( 'memberlite_` in `inc/` and `components/` for the current list and their docblocks. Hooks without the `memberlite_` prefix (such as `before_content`) are deprecated.
- **Templates:** theme parts are in `components/` (header, footer, page, post). A child theme can override them with a file at the same path.
- **Theme mods:** color settings are stored as hex without `#` (for example `2c3e50`). Color setting IDs have no prefix (`color_primary`). Other settings are mixed (`memberlite_body_font`, `memberlite_pmpro_color_override`, `sticky_nav`). Run `wp theme mod list` for the real IDs.
- **Shortcodes** (for existing content; prefer blocks and patterns for new pages): `[fa]` (Font Awesome icon), `[memberlite_btn]`, `[memberlite_msg]`, `[memberlite_banner]`, `[memberlite_accordion]` / `[memberlite_accordion_item]`, `[memberlite_tabs]` / `[memberlite_tab]`, `[memberlite_recent_posts]`, `[memberlite_subpagelist]`, and the `[row]` / `[col]` grid.

### Plugin integrations

Memberlite loads extra styles and settings for Paid Memberships Pro, LifterLMS, WooCommerce, bbPress, and BuddyPress, only when that plugin is active (`inc/integrations/`). With Paid Memberships Pro, checking **Override PMPro Colors** in the Customizer's Colors section makes PMPro use the Memberlite colors instead of its own color settings. PMPro's buttons, outline buttons and links then use the Button color.

### Changed in 8.0

If you learned Memberlite before version 8.0, these no longer work the way you remember:

- **Page templates are gone.** The Content/Sidebar, Sidebar/Content, Narrow Width, Full Width, Fluid Width, and Landing Page templates were replaced by [layouts](#layouts). Pages that used them were moved to a layout on update. Not every template maps to the layout with the same name: Full Width became `contained`, Fluid Width became `full-width`, and Landing Page became `sidebar-right`. Content/Sidebar, Sidebar/Content, and Narrow Width became `sidebar-right`, `sidebar-left`, and `narrow`.
- **The Memberlite Settings meta box is gone.** Banner, title, breadcrumb, and alignment settings are in the Page Settings panel. Values from removed fields (banner description, right column, bottom banner, extra padding, page icon, landing page fields) are kept as custom fields, and Memberlite > Alerts lists pages that use them.
- **Banner Image** is a block editor panel instead of a meta box.
- **Deprecated functions:** `memberlite_page_title()` (use `memberlite_get_page_title()` and `memberlite_get_page_description()`), `memberlite_getBreadcrumbs()` (use `memberlite_get_breadcrumbs()`), `memberlite_sidebar_none_get_sidebar()` (use `memberlite_layout_get_sidebar()`), and `memberlite_sidebar_location_none_columns_ratio()` (use `memberlite_get_layout()`). See `inc/deprecated.php`.
