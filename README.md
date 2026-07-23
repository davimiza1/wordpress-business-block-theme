# Elevate Business Pro — Hybrid WordPress Theme

An original Elementor-first hybrid WordPress theme for agencies, consultants, WooCommerce stores, and modern service businesses.

Built by [Muhammad Dawood](https://github.com/davimiza1), Senior WordPress Developer at [Tvoxel Technologies](https://tvoxel.com/).

![Elevate Business homepage](screenshot.png)

## Why it is a hybrid theme

Elevate Business Pro combines the flexibility of Elementor with native WordPress features:

- Use **Elementor** for individual pages.
- Use **Elementor Pro Theme Builder** for headers, footers, single posts, and archives.
- Use **Gutenberg patterns** when a page builder is unnecessary.
- Use `theme.json` and the **Customizer** for global visual controls.
- Keep services, portfolios, and testimonials portable with the separate **Elevate Core** plugin.

This avoids page-builder lock-in while giving agencies the workflow clients expect.

## Advanced features

### Elementor

- Elementor and Elementor Pro compatibility declarations
- Registered header, footer, single, and archive Theme Builder locations
- Elementor container width synchronized with the theme setting
- **Elevate Full Width** page template
- **Elevate Canvas** blank page template
- Automatic title removal from Elementor-built pages

### Native WordPress

- Four reusable business block patterns
- `theme.json` color, typography, spacing, and layout system
- Responsive menu with keyboard escape behavior
- Custom logo and two navigation locations
- Blog grid and list layouts
- Sidebar registration
- Accessible keyboard focus and reduced-motion support

### Customizer

Open **Appearance → Customize → Elevate Theme Options**:

- Accent color
- Container width from 960–1440px
- Grid or list blog layout
- Sticky header
- Transparent front-page header
- Dark presentation
- Emoji asset optimization

### WooCommerce

- Core WooCommerce support
- Product gallery zoom, lightbox, and slider
- Shop-card, sale-badge, product-image, and button styling

### Performance

- No front-end framework
- One small navigation script
- Optional removal of WordPress emoji assets
- Dashicons removed for logged-out visitors
- Versioned assets for cache control

## Elevate Core companion plugin

The companion plugin lives in [`companion/elevate-core`](companion/elevate-core) and provides:

- Services custom post type
- Portfolio custom post type
- Testimonials custom post type
- REST and block-editor support
- `[elevate_content_grid]` shortcode
- **Elevate Content Grid** Elementor widget
- Responsive column control and accent-color styling

Content types belong in the plugin—not the theme—so switching themes does not remove business content.

### Shortcode examples

```text
[elevate_content_grid type="elevate_service" count="3"]
[elevate_content_grid type="elevate_portfolio" count="6"]
[elevate_content_grid type="elevate_testimonial" count="3"]
```

## Elementor Pro setup

1. Install and activate Elevate Business Pro.
2. Install Elementor and Elementor Pro.
3. Open **Templates → Theme Builder**.
4. Create header, footer, single-post, and archive templates.
5. Set their display conditions to the entire site or the required content.
6. Edit any page with Elementor and choose **Elevate Full Width** or **Elevate Canvas**.

If no Elementor template exists for a location, the theme automatically uses its native fallback.

## Gutenberg setup

1. Create or edit a page in the block editor.
2. Open **Patterns**.
3. Select the **Elevate Business** category.
4. Insert the hero, services, results, or call-to-action section.

## Installation

### Theme

Upload the release theme ZIP through:

**Appearance → Themes → Add New → Upload Theme**

### Companion plugin

Upload the separate Elevate Core ZIP through:

**Plugins → Add New Plugin → Upload Plugin**

The theme works without the companion plugin. Install it only when the portable content types or Elementor grid widget are needed.

## Structure

```text
wordpress-business-block-theme/
├── assets/                 Theme CSS/JS assets
├── companion/elevate-core/ Portable content plugin
├── inc/                    Customizer, Elementor, performance
├── page-templates/         Full-width and canvas templates
├── patterns/               Gutenberg business sections
├── template-parts/         Reusable PHP views
├── header.php              Native/Elementor header routing
├── footer.php              Native/Elementor footer routing
├── index.php               Blog fallback
├── theme.json              Global design system
└── style.css               Theme metadata and presentation
```

## Requirements

- WordPress 6.4+
- PHP 7.4+
- Elementor optional
- Elementor Pro required only for Theme Builder locations
- WooCommerce optional

## Demonstration content

All names, metrics, testimonials, and contact details are fictional. Replace them before using the theme for a real organization.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

